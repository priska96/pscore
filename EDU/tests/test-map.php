<?php
if(PHP_SAPI!=='cli')exit;
define('DOING_AJAX',true);
$_SERVER['HTTP_HOST']='localhost:8081';
$_SERVER['REQUEST_URI']='/wp-admin/admin-ajax.php';
$_SERVER['REQUEST_METHOD']='POST';
require '/var/www/html/wp-load.php';
if(home_url()!=='http://localhost:8081') exit(1);
require __DIR__.'/test-profile-fixtures.php';
$fixtures=fixture_pair();
update_user_meta($fixtures['teacher'],'member_student_level_chk','수학|과학');
PSCORE\sync_member($fixtures['teacher']);
PSCORE\sync_member($fixtures['student']);
$id=(int)($argv[1]??0);
if(!in_array($id,[1,6],true)) exit(1);
$fn='kboard_first_real_estate_get_gps_list';
$_REQUEST=$_POST=['action'=>$fn,'security'=>wp_create_nonce($fn),'board_id'=>$id,'lat'=>37.53,'lng'=>126.98,'south_east_lat'=>36,'south_east_lng'=>125,'pageid'=>1,'rpp'=>10];
if ($id<=6 && in_array($argv[2]??'', ['ko','en'],true)) {
    $lang=$argv[2];
    $role=$id===1?'student':'teacher';
    wp_set_current_user($fixtures[$role]);
    $_POST['lang']=$_REQUEST['lang']=$lang;
    $_POST['security']=$_REQUEST['security']=wp_create_nonce($fn);
    $page=$lang==='en'?4726:134;
    $form=$lang==='en'?4730:136;
    $target=get_permalink($page);
    if (!str_contains(get_post_field('post_content',$page),'contact-form-7 id="'.$form.'"')) exit(1);
    $uid=(int)get_user_meta($fixtures[$id===1?'teacher':'student'],'_edu_listing',true);
    ob_start(static function($text) use ($target,$id,$lang,$form,$uid) {
        $data=json_decode($text,true);
        $expected=add_query_arg('content_uid',$uid,$target);
        $found=$uid && str_contains(html_entity_decode($data['template']??''),'data-apply-url="'.$expected.'"');
        return ($found?'OK':'FAIL')." board $id $lang -> CF7 $form\n";
    });
    $fn();
    exit;
}
// Exercise real AJAX search with a temporary partial match. No listing is modified.
if (isset($argv[2]) && $id===1) {
    $profile=PSCORE\directory_profiles()['teachers'][$fixtures['teacher']];
    if (count($profile['subjects'])<2 || empty($profile['areas'])) throw new RuntimeException('Missing multi-subject test listing');
    $subject=$profile['subjects'][0];
    $post=wp_insert_post(['post_type'=>'pscore_matching','post_title'=>'Temporary directory test','post_status'=>'publish',
        'meta_input'=>['teacher_login'=>$profile['login'],'subject'=>$subject,'status'=>'매칭중']],true);
    if (is_wp_error($post)) throw new RuntimeException('Test match failed');
    $open=$argv[2]==='open';
    $_POST['search_option']['subject_name'][]=['name'=>'subject_name','compare'=>'equal','type'=>'','value'=>$profile['subjects'][$open?1:0]];
    ob_start(static function($text) use ($open,$profile){
        $data=json_decode($text,true);
        $ids=[];
        foreach ($data['list']??[] as $group) foreach ($group as $entry) if(is_array($entry)) $ids[]=$entry['uid'];
        return is_array($data) && in_array($profile['uid'],$ids)===$open ? "OK subject availability\n" : "FAIL subject availability\n";
    });
    $fn();
    exit;
}
ob_start(function($s){
 $data=json_decode($s,true);
 return $data && !empty($data['list']) ? 'OK groups '.count($data['list'])."\n" : 'FAIL '.strlen($s)."\n";
});
$fn();
