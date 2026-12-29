<?php
if (PHP_SAPI !== 'cli') exit;
define('WP_ADMIN',true);
$_SERVER['SERVER_ADDR']='127.0.0.1';
$_SERVER['HTTP_HOST']='localhost:8081';
$_SERVER['REQUEST_URI']='/wp-admin/admin.php';
$_SERVER['REQUEST_METHOD']='GET';
$_SERVER['PHP_SELF']='/wp-admin/admin.php';
$locale=$argv[1]??'en_US';
// Load plugin catalogs in the requested language during WordPress startup.
$GLOBALS['wp_filter']['pre_determine_locale'][10][]=['function'=>fn()=>$locale,'accepted_args'=>1];
$GLOBALS['wp_filter']['locale'][10][]=['function'=>fn()=>$locale,'accepted_args'=>1];
require '/var/www/html/wp-load.php';
require_once ABSPATH.'wp-admin/includes/admin.php';
require_once ABSPATH.'wp-admin/includes/plugin.php';
set_current_screen('pscore_matching');
$en=$locale==='en_US';
function check_label($condition,$name){
 if (!$condition) throw new RuntimeException($name);
}
add_filter('user_has_cap',static function($caps){$caps['manage_kboard']=true;return $caps;});
kboard_settings_menu();
$links=array_filter($submenu['kboard_dashboard'],fn($row)=>str_starts_with($row[2],'kboard_admin_view_'));
check_label(count($links)===0,'retired admin boards must stay hidden');
$group=acf_get_field_group('group_5e4a2ae12e336');
check_label(acf_get_field_group_title($group)===($en?'Matching Management':'매칭 관리'),'title');
$fields=acf_get_fields($group);
check_label(count($fields)===8,'fields');
foreach($fields as $f){
 $field=acf_prepare_field($f);
 check_label((bool)preg_match('/[가-힣]/u',$field['label'])!==$en,$f['name']);
 if($en)check_label(!preg_match('/[가-힣]/u',($field['placeholder']??'').($field['instructions']??'')),'hint '.$f['name']);
 if($f['name']==='status'){
  check_label(array_keys($f['choices'])===array_keys($field['choices']),'values');
  check_label((bool)preg_match('/[가-힣]/u',implode($field['choices']))!==$en,'options');
 }
}
require_once WP_PLUGIN_DIR.'/cosmosfarm-members/class/Cosmosfarm_Members_Meta_Box.class.php';
ob_start();
(new Cosmosfarm_Members_Meta_Box())->render_page_restriction(get_post(2484),[]);
$html=ob_get_clean();
check_label(str_contains($html,$en?'Select roles':'사용자 선택'),'visibility');
check_label((bool)preg_match('/[가-힣]/u',strip_tags($html))!==$en,'roles');
echo "$locale passed\n";
