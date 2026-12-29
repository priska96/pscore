<?php
if (PHP_SAPI!=='cli') exit;
define('WP_ADMIN',true);
$_SERVER['REMOTE_ADDR']='127.0.0.1';
$_SERVER['HTTP_HOST']='localhost:8081';
$_SERVER['REQUEST_URI']='/wp-admin/edit.php?post_type=pscore_matching&page=edu-profiles';
$_SERVER['REQUEST_METHOD']='POST';
require '/var/www/html/wp-load.php';
require_once ABSPATH.'wp-admin/includes/admin.php';
require __DIR__.'/test-profile-fixtures.php';
function check_profile($ok,$what){if(!$ok)throw new Exception($what);echo "OK $what\n";}
$admin=get_users(['role'=>'administrator','fields'=>'ID','number'=>1])[0];
wp_set_current_user(0);
$_POST=['edu_state'=>'available','region_name1'=>'서울 강남구','edu_public'=>'1','edu_preferences'=>wp_create_nonce('edu_preferences_0')];
$id=new_tutor_fixture('teacher');
$u=get_userdata($id);
check_profile($u->_edu_participation==='available' && !$u->_edu_listing,'pending');
$_POST=[];
wpmem_activate_user($id,false);
$uid=(int)get_user_meta($id,'_edu_listing',true);
check_profile($uid && in_array($uid,PSCORE\public_ids(1)),'approval');
check_profile(isset(PSCORE\directory_profiles()['teachers'][$id]),'planner');
$c=new KBContent();$c->initWithUID($uid);
check_profile($c->option->user_login===$u->user_login && !$c->option->user_tel && $c->option->region_name3!=='private','private fields excluded');
wp_set_current_user($id);
$_POST=['edu_state'=>'available','region_name1'=>'서울 강남구','edu_public'=>'1','edu_preferences'=>wp_create_nonce('edu_preferences_'.$id)];
update_user_meta($id,'member_student_level_chk','수학');
do_action('wpmem_post_update_data',[], $id,[]);
check_profile(PSCORE\directory_profiles()['teachers'][$id]['subjects']===['수학'] && count(PSCORE\member_rows($u))===1,'update');
$_POST['edu_state']='paused';
PSCORE\save_participation($id);
check_profile(!in_array($uid,PSCORE\public_ids(1))&&!isset(PSCORE\directory_profiles()['teachers'][$id]),'pause');
$_POST['edu_state']='available';unset($_POST['edu_public']);
PSCORE\save_participation($id);
check_profile(PSCORE\available_member($id)&&!in_array($uid,PSCORE\public_ids(1)),'private');
$_POST['edu_public']='1';PSCORE\save_participation($id);
wpmem_deactivate_user($id);
check_profile(!in_array($uid,PSCORE\public_ids(1)),'deactivation');
wpmem_activate_user($id,false);
check_profile(in_array($uid,PSCORE\public_ids(1)),'reuse');
wp_set_current_user($admin);
$_POST=[];
foreach([0,$id] as $target){
 $_GET=['member'=>$target];
 ob_start();PSCORE\profiles_page();$html=ob_get_clean();
 check_profile(strlen($html)>1000 && str_contains($html,'edu-profiles'),'admin screen');
}
$post=PSCORE\create_draft(['uid'=>1,'login'=>'sample'],$teacher=['login'=>$u->user_login],['수학'],[9]);
wp_delete_user($id);
check_profile(get_post_meta($post,'_edu_review',true)==='deleted' && !in_array($uid,PSCORE\public_ids(1)),'deletion');
$legacy=new_tutor_fixture('student');
$u=get_userdata($legacy);
foreach([1,2] as $n){
    $wpdb->insert($wpdb->prefix.'kboard_board_content',['board_id'=>6,'member_uid'=>$admin,'title'=>'legacy','content'=>'','category3'=>'','category4'=>'','category5'=>'','status'=>'']);
    $wpdb->insert($wpdb->prefix.'kboard_board_option',['content_uid'=>$wpdb->insert_id,'option_key'=>'user_login','option_value'=>$u->user_login]);
}
update_user_meta($legacy,'active','1');
check_profile(count(PSCORE\member_rows($u))===2&&!isset(PSCORE\directory_profiles()['students'][$legacy]),'no implicit consent');
$_POST=['edu_state'=>'available','region_name1'=>'서울 강남구','edu_public'=>'1'];
PSCORE\save_participation($legacy,true);
PSCORE\save_participation($legacy,true);
$rows=PSCORE\member_rows($u);
check_profile(count($rows)===3&&count(array_filter($rows,fn($row)=>$row->status==='edu_archive'))===2,'two archived one current');
$_POST['edu_state']='left';
PSCORE\save_participation($legacy,true);
check_profile(!PSCORE\available_member($legacy)&&!isset(PSCORE\directory_profiles()['students'][$legacy]),'withdrawal');
