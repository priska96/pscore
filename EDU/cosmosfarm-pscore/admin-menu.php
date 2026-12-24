<?php
add_action('admin_menu', 'pscore_admin_menu');
function pscore_admin_menu(){
	global $_wp_last_object_menu;
	
	//add_menu_page('CSV 파일 관리', 'CSV 파일 관리', 'manage_options', 'pscore_matching_csv', 'pscore_matching_csv', '', $_wp_last_object_menu);
	add_submenu_page('edit.php?post_type=pscore_matching', edu_matching_label('CSV 파일 관리'), edu_matching_label('CSV 파일 관리'), 'manage_options', 'pscore_matching_csv', 'pscore_matching_csv');
}

function pscore_matching_csv(){
	global $wpdb;
	
	$total = wp_count_posts('pscore_matching');
	if($total){
		$total = $total->publish;
	}
	else{
		$total = 0;
	}
	
	include 'admin/admin_csv.php';
}