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
set_current_screen('dashboard');
$tests=['communication_setting','subscription_settting','setting','security_setting','certification','verify_email_setting','exists_check_setting','mailchimp_setting','policy_service','policy_privacy','change_role_setting','sms_setting','notification_setting','message_setting','subscription_product_setting','subscription_coupon_setting','subscription_order_new','activity_history','subscription_order','subscription_product','subscription_coupon','notification','message','kboard_content_list','kboard_comments_list','kboard_list','kboard_latestview','kboard_setting','kboard_dashboard','kboard_category_update','kboard_backup','kboard_latestview_new','pscore_matching_csv','pscore_members_migration_csv'];
if (($argv[2]??'')==='new') $tests=['kboard_new'];
$failed=false;
foreach($tests as $method){
 if ($method==='kboard_setting') $_GET['board_id']=1; else unset($_GET['board_id']);
 $_GET['page']=$method;
 ob_start();
 try{
  if(function_exists($method)) $method();else $cosmosfarm_members->$method();
 }catch(Throwable $e){$failed=true;fwrite(STDERR,$method.' '.substr($e->getMessage(),0,95)."\n");}
 $s=ob_get_clean();
 $s=preg_replace('~<(script|textarea|style)\b[^>]*>.*?</\1>~is','',$s);
 $s=preg_replace('~<option[^>]*value="\d+"[^>]*>[^<]*</option>~i','',$s);
 if (in_array($method,['kboard_content_list','kboard_comments_list','kboard_list','kboard_latestview'],true)) {
  // Board titles, posts and comments are user content.
  $s=preg_replace('~<tbody\b[^>]*>.*?</tbody>~is','',$s);
 }
 preg_match_all('~>([^<>]*[가-힣][^<>]*)<~u',$s,$m);
 $vals=array_unique(array_map('trim',$m[1]));
 if (!$s || ($locale==="en_US" && $vals)) $failed=true;
 echo "$method ".strlen($s).' '.count($vals)."\n";
}
exit($failed ? 1 : 0);
