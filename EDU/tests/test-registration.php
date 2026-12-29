<?php
if(PHP_SAPI!=='cli') exit;
$_SERVER['HTTP_HOST']='localhost:8081';
$_SERVER['REQUEST_URI']='/en/register/';
$_SERVER['REQUEST_METHOD']='POST';
$_SERVER['REMOTE_ADDR']='127.0.0.1';
require '/var/www/html/wp-load.php';
require __DIR__.'/test-profile-fixtures.php';
$login='eduCheck'.bin2hex(random_bytes(4));
$password=wp_generate_password(20);
$_REQUEST=$_POST=[
    'username'=>$login,'first_name'=>'Example','display_name'=>$login,
    'password'=>$password,'confirm_password'=>$password,'billing_phone'=>'010-0000-0000',
    'user_type'=>'student','user_email'=>$login.'@example.invalid','a'=>'register',
    '_wpnonce'=>wp_create_nonce('wpmem_reg_nonce'),'_wpmem_register_nonce'=>wp_create_nonce('wpmem_longform_nonce'),
    'edu_state'=>'available','region_name1'=>'서울 강남구','edu_public'=>'1','edu_preferences'=>wp_create_nonce('edu_preferences_0'),
    'member_student_level_chk'=>['수학'],'member_day'=>['월'],'member_lesson_start'=>'09','member_lesson_end'=>'18',
    'member_sex'=>'여','birthday1'=>'19990102','tos'=>'agree','wpmem_reg_page'=>home_url('/en/register/')
];
$mail=[];
add_filter('pre_wp_mail',static function($pre,$args)use(&$mail){$mail[]=$args['to'];return true;},1,2);
remove_all_actions('wpmem_register_redirect');
$result=wpmem_user_register();
$u=get_user_by('login',$login);
if(!$u)throw new Exception(strip_tags((string)$result));
if(!in_array('student',$u->roles,true)||$u->_edu_listing||$u->active||$u->_edu_participation!=='available') throw new Exception('pending account');
echo 'Registration mail events '.count($mail).PHP_EOL;
wpmem_activate_user($u->ID);
echo 'After approval '.count($mail).PHP_EOL;
if(!isset(PSCORE\directory_profiles()['students'][$u->ID]))throw new Exception('listing missing '.PSCORE\listing_data($u)[1]);
echo "Student registration to Board 6 OK\n";
wp_set_current_user($u->ID);
$_REQUEST=$_POST=array_merge($_POST,['_wpmem_update_nonce'=>wp_create_nonce('wpmem_longform_nonce'),'a'=>'update','edu_preferences'=>wp_create_nonce('edu_preferences_'.$u->ID),'member_lesson_end'=>'15','member_day'=>['화']]);
unset($_POST['password'],$_POST['confirm_password']);
$result=wpmem_user_register('update');
if($result!=='editsuccess')throw new Exception(strip_tags((string)$result));
$d=PSCORE\directory_profiles()['students'][$u->ID];
if(array_values($d['days'])!==['화']||max($d['hours'])!==14)throw new Exception('schedule update');
echo "WP-Members weekly availability update OK\n";
