<?php
namespace PSCORE;
defined('ABSPATH') || exit;

function preferred_names($user): array {
    $names=[];
    for ($i=1; $i<=4; $i++) {
        $name=trim((string)($user->{'region_name'.$i}??''));
        if ($name!=='') $names[]=preg_replace('/\s+/u',' ',$name);
    }
    return array_values(array_unique($names));
}

function preferred_points($user): array {
    static $index;
    $names=preferred_names($user);
    if (!$names) return [];
    if ($index===null) {
        $file=__DIR__.'/data/korea-areas.json';
        if (!is_readable($file)) return [];
        $index=json_decode(file_get_contents($file),true);
        if (!is_array($index)) { $index=[]; return []; }
    }
    $aliases=['서울'=>'서울특별시','경기'=>'경기도','인천'=>'인천광역시','대전'=>'대전광역시','부산'=>'부산광역시',
        '충북'=>'충청북도','충남'=>'충청남도','강원'=>'강원특별자치도','전북'=>'전북특별자치도','전남'=>'전라남도',
        '경북'=>'경상북도','경남'=>'경상남도','제주'=>'제주특별자치도','광주'=>'광주광역시','대구'=>'대구광역시',
        '세종'=>'세종특별자치시','울산'=>'울산광역시'];
    $points=[];
    $translations=['seoul'=>'서울','incheon'=>'인천','busan'=>'부산','daegu'=>'대구','gwangju'=>'광주',
        'daejeon'=>'대전','ulsan'=>'울산','jeju'=>'제주','sejong'=>'세종','gangnam'=>'서울 강남구','gangnam-gu'=>'서울 강남구'];
    foreach ($names as $name) {
        $name=$translations[strtolower($name)]??$name;
        $parts=explode(' ',$name);
        $short=['서울시'=>'서울','강원도'=>'강원','전라북도'=>'전북','제주도'=>'제주'][$parts[0]]??$parts[0];
        $parts[0]=$aliases[$short]??$short;
        $key=implode(' ',$parts);
        $approx=false;
        // Daum also returns administrative neighbourhoods absent from the legal district list.
        while (!isset($index[$key]) && count($parts)>2) {
            array_pop($parts);
            $key=implode(' ',$parts);
            $approx=true;
        }
        if (!isset($index[$key])) continue;
        if (isset($points[$key]) && $approx) continue;
        [$lat,$lng]=$index[$key];
        $parts[0]=array_flip($aliases)[$parts[0]]??$parts[0];
        $points[$key]=['lat'=>$lat,'lng'=>$lng,'name'=>($approx?'≈ '.$key:$name),'parts'=>$parts];
    }
    return array_values($points);
}

function current_board_options($user): array {
    global $wpdb;
    if (!$user->_edu_listing) return [];
    $rows=$wpdb->get_results($wpdb->prepare("SELECT o.option_key,o.option_value
        FROM {$wpdb->prefix}kboard_board_option o JOIN {$wpdb->prefix}kboard_board_content c ON o.content_uid=c.uid
        WHERE c.uid=%d AND c.member_uid=%d AND c.board_id=%d ORDER BY o.uid",
        $user->_edu_listing,$user->ID,tutoring_role($user)==='teacher'?1:6));
    $out=[];
    foreach ($rows as $row) $out[$row->option_key][]=$row->option_value;
    return $out;
}

function area_options($point): array {
    $parts=$point['parts'];
    $province=array_shift($parts);
    $district=array_shift($parts)??'';
    if (count($parts)>1 && str_ends_with($parts[0],'구')) $district.=' '.array_shift($parts);
    return ['region_name1'=>$province,'region_name2'=>$district,'region_name3'=>implode(' ',$parts),
        'map_location_lat'=>$point['lat'],'map_location_lng'=>$point['lng']];
}
