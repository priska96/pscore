<?php
$_SERVER["REMOTE_ADDR"]="127.0.0.1";
if(PHP_SAPI!=='cli'|| home_url()!=='http://localhost:8081'||wp_get_environment_type()!=='local') exit(1);
// Fixture tests must never send real messages or fill the development inbox.
add_filter('pre_wp_mail', '__return_true', PHP_INT_MAX);
global $wpdb;
$wpdb->query('START TRANSACTION');
register_shutdown_function(static fn()=>$GLOBALS['wpdb']->query('ROLLBACK'));
function new_tutor_fixture($role,$courses='수학|영어'){
    $login='eduTest'.bin2hex(random_bytes(5));
    $id=wp_insert_user(['user_login'=>$login,'role'=>$role,'user_pass'=>wp_generate_password(32),'user_email'=>$login.'@example.invalid','meta_input'=>[
        'member_day'=>'월|화','member_lesson_start'=>'09','member_lesson_end'=>'18','member_student_level_chk'=>$courses,
        'region_name1'=>'서울 강남구','billing_phone'=>'private','region_name3'=>'private'
    ]]);
    if(is_wp_error($id)) throw new Exception($id->get_error_code());
    return $id;
}
function fixture_pair(){
    $ids=[];
    foreach(['student','teacher'] as $role){
        $id=new_tutor_fixture($role);
        foreach(['_edu_participation'=>'available','_edu_public'=>1,'active'=>1] as $k=>$v)update_user_meta($id,$k,$v);
        $ids[$role]=$id;
    }
    return $ids;
}
