<?php
use PSCORE\Pairing;
use function PSCORE\Directory\{age_matches,schedule_matches,filters,matches};
if (PHP_SAPI!=='cli') exit;
require 'wp-load.php';
require_once WP_PLUGIN_DIR.'/kboard/skin/first-real-estate/directory-filters.php';
function check_result($test) {
    global $count;
    if (!$test) throw new RuntimeException("Failed check ".($count+1));
    $count++;
}
$count=0;
foreach(range(0,115) as $age){
    $band=$age<20?'under20':($age>=50?'50plus':(intdiv($age,10)*10).'대'.($age%10<=3?'초반':($age%10<=6?'중반':'후반')));
    check_result(age_matches([$band],$age,null));
}
check_result(Pairing::age('2000-12-26','2026-12-25')===25);
check_result(Pairing::age('20001226','2026-12-26')===26);
check_result(!age_matches(['20대초반'],null,30));
check_result(!age_matches(['본인보다 많은나이'],21,null));
check_result(age_matches(['본인보다 많은나이'],31,30));
check_result(age_matches(['본인보다 적은나이'],29,30));
check_result(!age_matches(['본인보다 적은나이'],30,30));
$p=['days'=>['월','화'],'unknown_days'=>false,'hours'=>Pairing::hours('09','18')];
$f=['member_week'=>['월요일'],'member_lesson_start'=>['13'],'member_lesson_end'=>['14']];
check_result(schedule_matches($f,$p,[]));
check_result(!schedule_matches($f,$p,['slots'=>[13=>true]]));
$f['member_week'][]='화요일';
check_result(schedule_matches($f,$p,['slots'=>[13=>true]]));
$f['member_lesson_end']=['19'];
check_result(!schedule_matches($f,$p,[]));
$p['hours']=Pairing::hours('22','02');
check_result(schedule_matches(['member_week'=>['화요일'],'member_lesson_start'=>['00'],'member_lesson_end'=>['02']],$p,[]));
check_result(!schedule_matches(['member_week'=>['월요일'],'member_lesson_start'=>['00'],'member_lesson_end'=>['02']],$p,[]));
check_result(!filters(['member_age'=>[['value'=>'20대중반'],['value'=>'무관']]]));
check_result(matches(['member_nation'=>['United States of America']],[],['member_nation'=>['United States']],[],[],null));
check_result(!matches(['subject_name'=>['수학']],[],[],['영어'],[],null));
check_result(matches(['subject_name'=>['영어']],[],[],['회화'],[],null));
echo "$count checks passed\n";
