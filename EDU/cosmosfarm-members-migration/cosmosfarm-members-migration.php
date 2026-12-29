<?php
/*
Plugin Name: PSCORE User CSV Import and Export
Plugin URI: https://github.com/priska96/pscore/tree/master/EDU/cosmosfarm-members-migration
Description: Import WordPress user accounts in bulk or export user records as CSV under Users → CSV management.
Version: 2.0.0
Requires PHP: 7.4
Author: Priska by PSCORE (orig. Cosmosfarm)
Author URI: https://github.com/priska96
*/

defined('ABSPATH') || exit;
require_once __DIR__ . '/admin-labels.php';


define('COSMOSFARM_MEMBERS_MIGRATION_VERSION', '2.0.0');
define('COSMOSFARM_MEMBERS_MIGRATION_DIR_PATH', __DIR__);
define('COSMOSFARM_MEMBERS_MIGRATION_URL_PATH', plugins_url('', __FILE__));

include_once COSMOSFARM_MEMBERS_MIGRATION_DIR_PATH . '/class/Cosmosfarm_Members_Migration_Admin_Controller.class.php';

/*
 * 관리자 페이지 기능 실행
 */
add_action('admin_init', 'pscore_members_migration_admin_init');
function pscore_members_migration_admin_init(){
	// 관리자 컨트롤러 시작
	new Cosmosfarm_Members_Migration_Admin_Controller();
}

/*
 * 관리자메뉴에 추가
 */
add_action('admin_menu', 'pscore_members_migration_admin_menu');
function pscore_members_migration_admin_menu(){
	add_submenu_page('users.php', edu_migration_label('CSV 파일 관리'), edu_migration_label('CSV 파일 관리'), 'manage_options', 'pscore_members_migration_csv', 'pscore_members_migration_csv');
}

function pscore_members_migration_csv(){
	global $wpdb;
	
	$count_users = count_users();
	$total_users = isset($count_users['total_users']) ? $count_users['total_users'] : 0;
	
	include COSMOSFARM_MEMBERS_MIGRATION_DIR_PATH . '/pages/admin-csv.php';
}
