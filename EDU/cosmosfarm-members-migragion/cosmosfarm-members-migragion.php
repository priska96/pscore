<?php
/*
Plugin Name: PSCORE User CSV Import and Export
Plugin URI: https://github.com/priska96/pscore/tree/master/EDU/cosmosfarm-members-migragion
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
	global $_wp_last_object_menu;
	
	//add_menu_page('회원 데이터 관리', '회원 데이터 관리', 'manage_options', 'pscore_members_migration_csv', 'pscore_members_migration_csv', '', $_wp_last_object_menu);
	add_submenu_page('users.php', edu_migration_label('CSV 파일 관리'), edu_migration_label('CSV 파일 관리'), 'manage_options', 'pscore_members_migration_csv', 'pscore_members_migration_csv');
}

function pscore_members_migration_csv(){
	global $wpdb;
	
	$count_users = count_users();
	$total_users = isset($count_users['total_users']) ? $count_users['total_users'] : 0;
	
	include COSMOSFARM_MEMBERS_MIGRATION_DIR_PATH . '/pages/admin-csv.php';
}

// add_filter('manage_users_columns', 'my_last_login_manage_users_columns', 10, 1);
// function my_last_login_manage_users_columns($columns) {
// 	$columns['billing_phone'] = '휴대전화';
// 	$columns['newsletter'] = '메일링 가입';
// 	$columns['member_sex'] = '성별';
// 	$columns['member_job'] = '직업';
// 	$columns['birthday1'] = '생년월일';
// 	$columns['member_student_level_chk'] = '과목';
// 	$columns['member_day'] = '희망요일';
// 	$columns['region_name1'] = '지역1';
// 	$columns['region_name2'] = '지역2';
// 	$columns['region_name3'] = '지역3';
// 	$columns['region_name4'] = '지역4';
// 	$columns['member_nation'] = '국적';
// 	$columns['member_lesson_start'] = '수업시작시간';
// 	$columns['member_lesson_end'] = '수업종료시간';
// 	$columns['member_lesson_consultation'] = '협의가능';
// 	return $columns;
// }

// add_filter('manage_users_custom_column', 'my_last_login_manage_users_custom_column', 10, 3);
// function my_last_login_manage_users_custom_column($output, $column_name, $user_id){
// 	if($column_name == 'billing_phone'){
// 		$output = get_user_meta($user_id, 'billing_phone', true);
// 	}
// 	if($column_name == 'newsletter'){
// 		$output = get_user_meta($user_id, 'newsletter', true);
// 	}
// 	if($column_name == 'member_sex'){
// 		$output = get_user_meta($user_id, 'member_sex', true);
// 	}
// 	if($column_name == 'member_job'){
// 		$output = get_user_meta($user_id, 'member_job', true);
// 	}
// 	if($column_name == 'birthday1'){
// 		$output = get_user_meta($user_id, 'birthday1', true);
// 	}
// 	if($column_name == 'member_student_level_chk'){
// 		$output = get_user_meta($user_id, 'member_student_level_chk', true);
// 		if(is_array($output)){
// 			$output = implode(', ', $output);
// 		}
// 	}
// 	if($column_name == 'member_day'){
// 		$output = get_user_meta($user_id, 'member_day', true);
// 		if(is_array($output)){
// 			$output = implode(', ', $output);
// 		}
// 	}
// 	if($column_name == 'region_name1'){
// 		$output = get_user_meta($user_id, 'region_name1', true);
// 	}
// 	if($column_name == 'region_name2'){
// 		$output = get_user_meta($user_id, 'region_name2', true);
// 	}
// 	if($column_name == 'region_name3'){
// 		$output = get_user_meta($user_id, 'region_name3', true);
// 	}
// 	if($column_name == 'region_name4'){
// 		$output = get_user_meta($user_id, 'region_name4', true);
// 	}
// 	if($column_name == 'member_nation'){
// 		$output = get_user_meta($user_id, 'member_nation', true);
// 	}
// 	if($column_name == 'member_lesson_start'){
// 		$output = get_user_meta($user_id, 'member_lesson_start', true);
// 	}
// 	if($column_name == 'member_lesson_end'){
// 		$output = get_user_meta($user_id, 'member_lesson_end', true);
// 	}
// 	if($column_name == 'member_lesson_consultation'){
// 		$output = get_user_meta($user_id, 'member_lesson_consultation', true);
// 	}
// 	return $output;
// }
