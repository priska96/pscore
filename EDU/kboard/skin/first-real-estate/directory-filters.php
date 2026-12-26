<?php
namespace PSCORE\Directory;
use PSCORE\Pairing;
use PSCORE\Countries;
defined('ABSPATH') || exit;

function filters($input) {
    $result=[];
    foreach (['subject_name','member_week','member_lesson_start','member_lesson_end','member_age','member_sex',
              'member_nation','user_login','region_name1','region_name2','region_name3'] as $name) {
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
    if (isset($filters['member_age']) && !age_matches($filters['member_age'],$person['age'],$viewer)) return false;
    if (isset($filters['member_sex']) && !in_array($person['gender'],$filters['member_sex'],true)) return false;
    if (isset($filters['subject_name']) && !Pairing::sharedSubjects($filters['subject_name'],$open)) return false;
    if (isset($filters['user_login']) && stripos($options['user_login'][0]??'',$filters['user_login'][0])===false) return false;
    if (isset($filters['member_nation'])) {
        $actual=Countries::canonical($options['member_nation'][0]??'');
        if (!in_array($actual,array_map([Countries::class,'canonical'],$filters['member_nation']),true)) return false;
    }
    foreach (['region_name1','region_name2','region_name3'] as $key) {
        if (isset($filters[$key]) && !array_intersect($filters[$key],$options[$key]??[])) return false;
    }
    return !(isset($filters['member_week']) || isset($filters['member_lesson_start']) || isset($filters['member_lesson_end']))
        || schedule_matches($filters,$person,$reserved);
}

function regions($board) {
    global $wpdb;
    if (!function_exists('PSCORE\public_ids')) return [];
    $ids=implode(',',array_map('intval',\PSCORE\public_ids($board)));
    $tree=[];
    foreach ($wpdb->get_results("SELECT content_uid,option_key,option_value FROM {$wpdb->prefix}kboard_board_option
        WHERE content_uid IN ($ids) AND option_key IN ('region_name1','region_name2','region_name3') ORDER BY option_value") as $row) {
        $places[$row->content_uid][$row->option_key]=$row->option_value;
    }
    foreach ($places??[] as $place) {
        if (empty($place['region_name1'])) continue;
        $a=$place['region_name1'];
        $tree[$a]??=[];
        if (empty($place['region_name2'])) continue;
        $b=$place['region_name2'];
        $tree[$a][$b]??=[];
        if (!empty($place['region_name3'])) $tree[$a][$b][$place['region_name3']]=true;
    }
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
