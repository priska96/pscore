<?php
namespace PSCORE\Directory;
use PSCORE\Pairing;
use PSCORE\Countries;
defined('ABSPATH') || exit;

function available(): bool {
    return function_exists('PSCORE\\public_ids') && function_exists('PSCORE\\tr')
        && class_exists(Pairing::class) && class_exists(Countries::class);
}

function compact_labels(array $labels, string $description): void {
    echo esc_html($labels[0] ?? '—');
    if (count($labels)<2) return;
    $remaining=array_slice($labels,1);
    ?>
    <button type="button" class="item-value-count" aria-expanded="false"
        aria-label="<?php echo esc_attr($description.' (+'.count($remaining).')'); ?>">+<?php echo count($remaining); ?></button>
    <span class="item-value-tooltip"><?php echo implode('<br>',array_map('esc_html',$remaining)); ?></span>
    <?php
}

function filters($input) {
    $result=[];
    foreach (['subject_name','member_week','member_lesson_start','member_lesson_end','member_age','member_sex',
              'edu_profile','member_nation','user_login','region_name1','region_name2','region_name3'] as $name) {
        foreach ((array)($input[$name]??[]) as $item) {
            if (!is_string($item['value']??null)) continue;
            $value=trim($item['value']);
            if ($value==='무관' && $name!=='user_login') {
                unset($result[$name]);
                break;
            }
            if ($value!=='') $result[$name][]=$value;
        }
    }
    return $result;
}

function age_matches($choices,$age,$viewer) {
    if ($age===null) return false;
    foreach ($choices as $choice) {
        if ($choice==='under20' && $age<20) return true;
        if ($choice==='50plus' && $age>=50) return true;
        if (preg_match('/^(?:[234]0대(?:초반|중반|후반)|본인보다 (?:적은|많은)나이)$/uD',$choice)
            && Pairing::ageFits($choice,$viewer,$age)) return true;
    }
    return false;
}

function schedule_matches($filters,$person,$reserved) {
    if ($person['unknown_days']) return false;
    $days=isset($filters['member_week'])
        ? array_intersect(Pairing::DAYS,str_replace('요일','',$filters['member_week'])) : Pairing::DAYS;
    $start=$filters['member_lesson_start'][0]??null;
    $end=$filters['member_lesson_end'][0]??null;
    if ($start===null && $end===null && !$person['hours']) return (bool)array_intersect($days,$person['days']);
    $person['occupied']=array_keys($reserved['slots']??[]);
    $open=Pairing::slots($person);
    // Both endpoints require the entire interval on one day. A single endpoint is a bound.
    $hours=Pairing::hours($start??'0',$end??'24');
    if (!$hours) return false;
    foreach ($days as $day) {
        $wanted=Pairing::slots(['days'=>[$day],'hours'=>$hours]);
        if ($start!==null && $end!==null ? !array_diff($wanted,$open) : array_intersect($wanted,$open)) return true;
    }
    return false;
}

function matches($filters,$person,$options,$open,$reserved,$viewer) {
    if (isset($filters['edu_profile']) && (int)$person['uid']!==(int)$filters['edu_profile'][0]) return false;
    if (isset($filters['member_age']) && !age_matches($filters['member_age'],$person['age'],$viewer)) return false;
    if (isset($filters['member_sex']) && !in_array($person['gender'],$filters['member_sex'],true)) return false;
    if (isset($filters['subject_name']) && !Pairing::sharedSubjects($filters['subject_name'],$open)) return false;
    if (isset($filters['user_login']) && stripos($options['user_login'][0]??'',$filters['user_login'][0])===false) return false;
    if (isset($filters['member_nation'])) {
        $actual=Countries::canonical($options['member_nation'][0]??'');
        if (!in_array($actual,array_map([Countries::class,'canonical'],$filters['member_nation']),true)) return false;
    }
    return !(isset($filters['member_week']) || isset($filters['member_lesson_start']) || isset($filters['member_lesson_end']))
        || schedule_matches($filters,$person,$reserved);
}

// Only return recognized area names and coordinates, never free-form profile text.
function listing_areas($user, array $options): array {
    $points=function_exists('PSCORE\\preferred_points') ? \PSCORE\preferred_points($user) : [];
    if ($points) return array_map('PSCORE\\area_options',$points);

    // Keep a previously published KBoard location if no preferred area resolves.
    $area=[];
    foreach (['region_name1','region_name2','region_name3','map_location_lat','map_location_lng'] as $key)
        $area[$key]=$options[$key][0]??'';
    return is_numeric($area['map_location_lat']) && is_numeric($area['map_location_lng']) ? [$area] : [];
}

function matching_areas(array $areas, array $filters, array $center, ?float $radius): array {
    $matches=[];
    foreach ($areas as $area) {
        foreach (['region_name1','region_name2','region_name3'] as $key) {
            if (isset($filters[$key]) && !in_array($area[$key],$filters[$key],true)) continue 2;
        }
        $km=Pairing::distance($center,['lat'=>$area['map_location_lat'],'lng'=>$area['map_location_lng']]);
        if ($km===null || ($radius!==null && $km>$radius)) continue;
        $matches[]=$area+['distance'=>$km];
    }
    usort($matches,static fn($a,$b)=>$a['distance']<=>$b['distance']);
    return $matches;
}

// Build the dropdown and the search from the same set of available listings.
function listings(int $board): iterable {
    global $wpdb;
    if (!in_array($board,[1,6],true) || !function_exists('PSCORE\\public_ids')) return;
    $ids=implode(',',array_map('intval',\PSCORE\public_ids($board)));
    $busy=\PSCORE\busy();
    $profiles=[];
    foreach ($wpdb->get_results("SELECT c.uid,c.member_uid,o.option_key,o.option_value
        FROM {$wpdb->prefix}kboard_board_content c JOIN {$wpdb->prefix}kboard_board_option o ON c.uid=o.content_uid
        WHERE c.board_id=$board AND c.uid IN ($ids) AND o.option_key IN
        ('region_name1','region_name2','region_name3','map_location_lat','map_location_lng','member_nation','user_login',
        'status','subject_name','member_week','member_lesson_start','member_lesson_end')") as $row) {
        $profiles[$row->uid][$row->option_key][]=$row->option_value;
        $profiles[$row->uid]['author']=$row->member_uid;
    }
    foreach ($profiles as $uid=>$profile) {
        $user=get_userdata($profile['author']);
        if (!$user || array_filter($profile['status']??[])) continue;
        $reservation=$busy[strtolower($user->user_login)]??[];
        $open=\PSCORE\free_subjects(Pairing::subjects($profile['subject_name']??[]),$reservation);
        if ($reservation && (!$open || \PSCORE\fully_booked($user->user_login,$profile,$reservation))) continue;
        if ($user->member_nation) $profile['member_nation']=[$user->member_nation];
        yield $uid=>[$user,$profile,$open,$reservation,listing_areas($user,$profile)];
    }
}

function regions($board) {
    $tree=[];
    foreach (listings($board) as [,,,,$areas]) {
        foreach ($areas as $place) {
            $a=$place['region_name1'];
            $b=$place['region_name2'];
            $c=$place['region_name3'];
            if (!$a) continue;
            $tree[$a]??=[];
            if (!$b) continue;
            $tree[$a][$b]??=[];
            if ($c) $tree[$a][$b][$c]=true;
        }
    }
    ksort($tree);
    return $tree;
}

// Preserve the original KBoard values for Korean filters and existing records.
function place_labels() {
    return [
        '서울'=>'Seoul','경기'=>'Gyeonggi-do','인천'=>'Incheon','대전'=>'Daejeon','부산'=>'Busan',
        '충북'=>'Chungcheongbuk-do','충남'=>'Chungcheongnam-do','강원'=>'Gangwon-do','전북'=>'Jeollabuk-do',
        '전남'=>'Jeollanam-do','경북'=>'Gyeongsangbuk-do','경남'=>'Gyeongsangnam-do','제주'=>'Jeju',
        '광주'=>'Gwangju','대구'=>'Daegu','세종'=>'Sejong','울산'=>'Ulsan',
        '강서구'=>'Gangseo-gu','강남구'=>'Gangnam-gu','종로구'=>'Jongno-gu','노원구'=>'Nowon-gu',
        '동작구'=>'Dongjak-gu','중구'=>'Jung-gu','송파구'=>'Songpa-gu','서대문구'=>'Seodaemun-gu',
        '양천구'=>'Yangcheon-gu','영등포구'=>'Yeongdeungpo-gu','서구'=>'Seo-gu','유성구'=>'Yuseong-gu',
        '해운대구'=>'Haeundae-gu','관악구'=>'Gwanak-gu','구로구'=>'Guro-gu','성동구'=>'Seongdong-gu',
        '동대문구'=>'Dongdaemun-gu','마포구'=>'Mapo-gu','수원시'=>'Suwon-si','김포시'=>'Gimpo-si',
        '고양시 일산서구'=>'Goyang-si Ilsanseo-gu','용인시 수지구'=>'Yongin-si Suji-gu',
        '안양시 만안구'=>'Anyang-si Manan-gu','음성군'=>'Eumseong-gun',
        '가양동'=>'Gayang-dong','화곡동'=>'Hwagok-dong','개포동'=>'Gaepo-dong','논현동'=>'Nonhyeon-dong',
        '삼성동'=>'Samseong-dong','도곡동'=>'Dogok-dong','경운동'=>'Gyeongun-dong','공릉동'=>'Gongneung-dong',
        '상도동'=>'Sangdo-dong','만리동2가'=>'Mallidong 2-ga','태평로2가'=>'Taepyeongno 2-ga',
        '방이동'=>'Bangi-dong','연희동'=>'Yeonhui-dong','신정동'=>'Sinjeong-dong','양평동3가'=>'Yangpyeongdong 3-ga',
        '영등포동'=>'Yeongdeungpo-dong','가좌동'=>'Gajwa-dong','주엽동'=>'Juyeop-dong','죽전동'=>'Jukjeon-dong',
        '궁동'=>'Gung-dong','반송동'=>'Bansong-dong','월계동'=>'Wolgye-dong','중계동'=>'Junggye-dong',
        '신림동'=>'Sillim-dong','구로동'=>'Guro-dong','금호동1가'=>'Geumhodong 1-ga','답십리동'=>'Dapsimni-dong',
        '청량리동'=>'Cheongnyangni-dong','돈의동'=>'Donui-dong','충무로3가'=>'Chungmuro 3-ga',
        '구래동'=>'Gurae-dong','석수동'=>'Seoksu-dong','음성읍'=>'Eumseong-eup',
        '부평구'=>'Bupyeong-gu','합정동'=>'Hapjeong-dong','용인시 기흥구'=>'Yongin-si Giheung-gu',
        '보정동'=>'Bojeong-dong','성남시 분당구'=>'Seongnam-si Bundang-gu','구미동'=>'Gumi-dong',
        '정자동'=>'Jeongja-dong','용인시'=>'Yongin-si','수지구'=>'Suji-gu','용산구'=>'Yongsan-gu',
        '서계동'=>'Seogye-dong','시흥시'=>'Siheung-si','장현동'=>'Janghyeon-dong','연수구'=>'Yeonsu-gu',
        '연수동'=>'Yeonsu-dong','제주시'=>'Jeju-si','노형동'=>'Nohyeong-dong','공덕동'=>'Gongdeok-dong',
        '신촌동'=>'Sinchon-dong','노량진동'=>'Noryangjin-dong','대신동'=>'Daesin-dong','동교동'=>'Donggyo-dong',
        '은평구'=>'Eunpyeong-gu','증산동'=>'Jeungsan-dong','신사동'=>'Sinsa-dong','강북구'=>'Gangbuk-gu',
        '염창동'=>'Yeomchang-dong','고양시 일산동구'=>'Goyang-si Ilsandong-gu','마두동'=>'Madu-dong',
        '서초구'=>'Seocho-gu','방배동'=>'Bangbae-dong','역삼동'=>'Yeoksam-dong','강동구'=>'Gangdong-gu',
        '상일동'=>'Sangil-dong','종로3가'=>'Jongno 3-ga',
        '서울역'=>'Seoul Station','강남역'=>'Gangnam Station','신촌역'=>'Sinchon Station',
        '잠실역'=>'Jamsil Station','홍대입구역'=>'Hongik University Station','수원역'=>'Suwon Station',
        '부산역'=>'Busan Station','인천역'=>'Incheon Station',
    ];
}

function place($name,$lang) {
    return $lang==='en' ? (place_labels()[$name]??$name) : $name;
}

function subject_labels($values,$lang) {
    $labels=['영어'=>'English','회화'=>'English (Speaking)','문법'=>'English (Grammar)',
        '읽기'=>'English (Reading)','쓰기'=>'English (Writing)','토익'=>'English (TOEIC)',
        '토플'=>'English (TOEFL)','논술'=>'Essay Writing','과학'=>'Science','수학'=>'Mathematics',
        '국어'=>'Korean','중국어'=>'Chinese','컴퓨터'=>'Computer','기타'=>'Other','무관'=>'Any'];
    $result=[];
    foreach ((array)$values as $value) {
        $key=preg_replace('/^영어\((.+)\)$/u','$1',$value);
        $result[]=$lang==='en' ? ($labels[$key]??$value) : kboard_first_real_estate_get_subject_name($value);
    }
    return $result;
}
