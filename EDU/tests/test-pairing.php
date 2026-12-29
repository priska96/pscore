<?php
use PSCORE\Pairing as P;
if (PHP_SAPI!=='cli') exit;
define('WP_ADMIN',true);
$_SERVER['HTTP_HOST']='localhost:8081';
$_SERVER['REQUEST_URI']='/wp-admin/edit.php';
$_SERVER['PHP_SELF']='/wp-admin/edit.php';
$_SERVER['REQUEST_METHOD']='GET';
require '/var/www/html/wp-load.php';
if(home_url()!=='http://localhost:8081') exit(1);
require_once ABSPATH.'wp-admin/includes/admin.php';
function verify($pass,$name){if (!$pass) throw new RuntimeException($name);}
wp_set_current_user(get_users(['role'=>'administrator','fields'=>'ID','number'=>1])[0]);
set_current_screen('edit-pscore_matching');
verify(current_user_can('manage_options'),'admin');
require __DIR__.'/test-profile-fixtures.php';
$fixtures=fixture_pair();
$plan=PSCORE\plan(20);
verify(count($plan['pairs'])>0,'no suggestions');
verify(count(array_unique($plan['pairs']))===count($plan['pairs']),'duplicate');
$s=array_key_first($plan['pairs']);
$t=$plan['pairs'][$s];
$a=$plan['students'][$s];
$b=$plan['teachers'][$t];
$a['subjects']=['수학'];$b['subjects']=['영어'];
verify(!P::compare($a,$b,20),'math');
$b['subjects']=['수학'];
$a['levels']=['수학'=>'상'];$b['preferred_level']='중';
verify(in_array('level',P::compare($a,$b,20)['review']),'skill level');
$b['preferred_level']='상';
verify(!in_array('level',P::compare($a,$b,20)['review']),'skill match');
$teacher=array_replace($b,['days'=>['월','화'],'hours'=>P::hours('09','18'),'occupied'=>[9,12,13],'flex'=>false]);
$student=array_replace($a,['days'=>['월'],'hours'=>[9],'flex'=>false]);
verify(!P::compare($student,$teacher,20),'Monday collision');
$student['hours']=[10,13,14];
verify(P::compare($student,$teacher,20)['slots']===[10,14],'adjacent and separate hours');
$student['days']=['화'];
verify(P::compare($student,$teacher,20)['slots']===[34,37,38],'Tuesday free');
$student['occupied']=[34,37,38];
verify(!P::compare($student,$teacher,20),'student collision');
$teacher['occupied']=[9];
$student['occupied']=[];$student['days']=['월'];$student['hours']=[13];
verify(P::compare($student,$teacher,20)['slots']===[13],'same teacher Monday 13 after 9');
verify(P::slots(['days'=>['일'],'hours'=>P::hours('23','02')])===[167,0,1],'Sunday overnight');
verify(P::subjects(['영어(회화)','Math','기타'])===['회화','수학'],'specialty');
$remote = array_replace($b, ['areas'=>[['lat'=>-37, 'lng'=>145]]]);
verify(!P::compare($a,$remote,20),'radius');
$remote['areas'][]=$a['areas'][0];
verify(P::compare($a,$remote,20)['km'] === 0.0,'nearest preferred area');
$a['preferred_age']='20대초반';$b['age']=32;
$b['preferred_gender']='여';$a['gender']='남';
$edge=P::compare($a,$b,20);
verify(in_array('age',$edge['review']) && in_array('gender',$edge['review']),'preferences');
verify(P::ageFits('본인보다 많은나이',23,30) && !P::ageFits('20대중반',20,29),'age');
verify(P::age('20001231','2026-01-01')===25,'birthday');
$b['hours']=[19];$a['hours']=[10];$a['flex']=$b['flex']=false;
verify(!P::compare($a,$b,20),'hours');
$a['hours']=[19];$a['days']=['월'];$b['days']=['화'];
verify(!P::compare($a,$b,20),'days');
$b['days']=['월'];$b['areas']=[];
verify(!P::compare($a,$b,20),'missing GPS');
verify(abs(P::distance(['lat'=>0,'lng'=>1],['lat'=>0,'lng'=>2])-111.195)<.01,'distance');
verify(P::assign([1=>[3=>['cost'=>1],4=>['cost'=>2]],2=>[3=>['cost'=>5]]])===[1=>4,2=>3],'allocation');
foreach(['en_US','ko_KR'] as $locale){
 add_filter('pre_determine_locale',$filter=fn()=>$locale);
 ob_start();
 require WP_PLUGIN_DIR.'/cosmosfarm-pscore/admin/planner.php';
 $html=ob_get_clean();
 verify(str_contains($html,$locale==='en_US'?'Create all suggested drafts':'추천 매칭 전체 임시 저장'),'render');
 remove_filter('pre_determine_locale',$filter);
}
verify(P::sharedSubjects(['수학'],['영어'])===[],'different subjects');
verify(P::sharedSubjects(['영어'],['토익'])===['토익'],'general English request');
verify(P::sharedSubjects(['토익'],['영어'])===[],'specialty required');
$options=PSCORE\match_options(0);
foreach (PSCORE\MATCH_FIELDS as $key=>$name) {
    $f=acf_prepare_field(acf_get_field($key));
    verify($f['type']==='select' && $f['choices'],'dropdown '.$name);
}
verify(isset($options['options']['student_login'][$a['login']],$options['options']['teacher_login'][$b['login']]),'free users');
echo "Rules and views OK\n";

try{
 $plan=PSCORE\plan(20);
 $s=array_key_first($plan['pairs']);
 $t=$plan['pairs'][$s];
 $a=$plan['students'][$s];
 $b=$plan['teachers'][$t];
 $course=$plan['choices'][$s][$t]['subjects'];
 $id=PSCORE\create_draft($a,$b,$course);
 verify(!is_wp_error($id) && get_post_status($id)==='draft','draft');
 verify(get_field('student_login',$id)===$a['login'] && get_field('teacher_login',$id)===$b['login'],'acf');
 verify(PSCORE\subject_values(get_post_meta($id,'subject',true))===$course,'all compatible subjects prefilled');
 $editing=PSCORE\match_options($id)['options'];
 verify(isset($editing['student_login'][$a['login']],$editing['teacher_login'][$b['login']]),'own draft choices');
 verify(!isset(PSCORE\plan(20)['choices'][$s][$t]),'duplicate pair');
 update_field('field_5e553dbf0e589',['영어','수학'],$id);
 verify(get_post_meta($id,'subject',true)==='영어|수학','multi save');
 verify(!PSCORE\pair_error($a['login'],'other',['영어'],PSCORE\busy()),'draft stays private');
 foreach (['영어','수학'] as $key) {
    verify(PSCORE\pair_error($a['login'],'other',[$key],PSCORE\busy(0,true))!=='','draft subject conflict');
 }
 $_POST['acf']=['field_5e4a2e1091131'=>$a['login'],'field_5e4a2daf91130'=>$b['login'],'field_5e55cc0710278'=>'수업중','field_5e553dbf0e589'=>['영어']];
 wp_update_post(['ID'=>$id,'post_status'=>'publish']);
 acf_save_post($id,$_POST['acf']);
 verify(get_post_meta($id,'subject',true)==='영어','remove maths');
 $busy=PSCORE\busy();
 foreach ([$a,$b] as $person) {
    $reserved=$busy[strtolower($person['login'])];
    verify(PSCORE\free_subjects(['수학','영어'],$reserved)===['수학'],'math stays available');
    verify(PSCORE\pair_error($person['login'],'other',['수학'],$busy)==='','other teacher for math');
    verify(PSCORE\pair_error($person['login'],'other',['영어'],$busy)!=='','same subject blocked');
 }
 verify(PSCORE\invalid_pair($a['login'],$b['login'],'매칭중',0,['수학'])!=='','edit existing pair');
 verify(PSCORE\invalid_pair($a['login'],$b['login'],'매칭중',$id,['영어'])==='','own edit');
 $slot=$plan['choices'][$s][$t]['slots'][0];
 update_post_meta($id,'_pscore_slots',[$slot]);
 $busy=PSCORE\busy();
 foreach ([$a,$b] as $person) {
    verify(isset($busy[strtolower($person['login'])]['slots'][$slot]),'occupied');
 }
 verify(!PSCORE\pair_error('other',$b['login'],['영어'],$busy),'teacher can repeat subject');
 verify(PSCORE\pair_error($a['login'],'other',['영어'],$busy)!=='','student already matched');
 verify(in_array($slot,PSCORE\weekly_choices($id,$a['login'],$b['login'])[0],true),'editing own hour');
 verify(!in_array($slot,PSCORE\weekly_choices(0,$a['login'],$b['login'])[0],true),'occupied hour excluded');
 $_POST['pscore_week']=wp_create_nonce('pscore_week_'.$id);
 $_POST['pscore_slots']=[$slot];
 verify(PSCORE\weekly_error($id,$a['login'],$b['login'])==='','existing hour is editable');
 $second=PSCORE\create_draft(['login'=>'test-other','uid'=>0],$b,'수학',[$slot]);
 verify(PSCORE\weekly_error($id,$a['login'],$b['login'])!=='','stale form teacher conflict');
 update_post_meta($second,'teacher_login','test-teacher');
 update_post_meta($second,'student_login',$a['login']);
 verify(PSCORE\weekly_error($id,$a['login'],$b['login'])!=='','stale form student conflict');
 update_post_meta($second,'status','수업종료');
 unset($_POST['pscore_week'],$_POST['pscore_slots']);
 verify(PSCORE\weekly_slots(['0','167','0'])===[0,167] && !PSCORE\weekly_slots(['168']),'slot range');
 update_field('field_5e55cc0710278','수업종료',$id);
 verify(!isset(PSCORE\busy()[strtolower($b['login'])]['slots'][$slot]),'time release');
 echo "Weekly reservations OK\n";
 verify(PSCORE\invalid_pair($a['login'],$b['login'],'매칭중',0,['영어'])==='','release');
 echo "Draft, multi-select, partial availability, duplicate protection and release OK\n";
} finally {
 $wpdb->query('ROLLBACK');
}
