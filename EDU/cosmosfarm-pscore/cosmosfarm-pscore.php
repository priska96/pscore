<?php
/*
Plugin Name: PSCORE Teacher–Student Matching
Plugin URI: https://github.com/priska96/pscore/tree/master/EDU/cosmosfarm-pscore
Description: Plan and manage tutoring matches by subject, distance and weekly availability. Includes matching CSV tools and custom member menus, registration and login redirects.
Version: 2.0.0
Author: Priska by PSCORE (orig. Cosmosfarm)
Author URI: https://github.com/priska96
*/

require_once __DIR__ . '/class/Countries.php';
require_once __DIR__ . '/admin-labels.php';

include_once 'class/Pscore_Matching_Admin_Controller.class.php';
require_once __DIR__.'/20200214.php';
require_once __DIR__.'/matching.php';
require_once __DIR__.'/profiles.php';
require_once __DIR__.'/admin/match-fields.php';
include_once 'admin-menu.php';

add_action('admin_init', 'pscore_matching_admin_init');
function pscore_matching_admin_init(){
	new Pscore_Matching_Admin_Controller();
}

add_filter('wp_get_nav_menu_items', 'pscore_nav_menu_items', 20, 3);
function pscore_nav_menu_items($items, $menu, $args){
	if(!is_admin()){
		if($menu->slug == 'membership-logged-in'){ // || $menu->slug == 'top-menu-en'
			foreach($items as $index=>$item){

				if(is_user_logged_in()){
					if($item->ID == '337'){ // 회원가입
						unset($items[$index]);
					}
					if($item->ID == '534'){ // 아이디 찾기
						unset($items[$index]);
					}
					if($item->ID == '536'){ // 비번찾기
						unset($items[$index]);
					}

					if($item->ID == '376'){ // 회원정보수정
						$items[$index]->url = '/?page_id=376&a=edit';
					}
					if($item->ID == '342'){ // 회원탈퇴
						$items[$index]->url = wp_nonce_url(add_query_arg(array('action'=>'cosmosfarm_members_delete_account'), $_SERVER['REQUEST_URI']), 'cosmosfarm_members_delete_account', 'cosmosfarm_members_delete_account_nonce');
					}
				}
				else{
					if($item->ID == '337'){ // 회원가입
						//$items[$index]['url'] = '';
					}
					if($item->ID == '534'){ // 아이디 찾기
						//$items[$index]->url = '/?page_id=521';
					}
					if($item->ID == '536'){ // 비번찾기
						//$items[$index]->url = '/?page_id=523';
					}

					if($item->ID == '376'){ // 회원정보수정
						unset($items[$index]);
					}
					if($item->ID == '342'){ // 회원탈퇴
						unset($items[$index]);
					}

					/*
					if($item->ID == '4739'){ // 회원정보수정
						unset($items[$index]);
					}
					if($item->ID == '4718'){ // 회원탈퇴
						unset($items[$index]);
					}
					*/
				}
			}
		}
		else if($menu->slug == 'top-menu-en'){
			foreach($items as $index=>$item){
				//print_r($item);
			}
		}
		else if($menu->slug == 'membership-logged-in-en'){
			foreach($items as $index=>$item){
				if($item->ID == '4749'){ // 회원탈퇴
					$items[$index]->url = wp_nonce_url(add_query_arg(array('action'=>'cosmosfarm_members_delete_account'), $_SERVER['REQUEST_URI']), 'cosmosfarm_members_delete_account', 'cosmosfarm_members_delete_account_nonce');
				}
			}
		}
	}
	return $items;
}

add_filter('wp_get_nav_menu_items', 'pscore__wp_get_nav_menu_items', 20, 3);
function pscore__wp_get_nav_menu_items($items, $menu, $args){
	if(!is_admin() && isset($menu->term_id) && ($menu->term_id == '3' || $menu->term_id == '26')){
		$language = (int)$menu->term_id === 26 ? 'en' : 'ko';
        $profile_id = function_exists('pll_get_post') ? pll_get_post(376, $language) : 0;
        $profile_url = get_permalink($profile_id ?: ($language === 'en' ? 4631 : 376));
		$menu_items = array();

		if($menu->term_id == '3'){
			$menu_items['login'] = array('title'=>'로그인', 'url'=>get_permalink(374), 'order'=>1, 'classes'=>'cosmosfarm-members-login');
			$menu_items['register'] = array('title'=>'회원가입', 'url'=>get_permalink(337), 'order'=>2, 'classes'=>'cosmosfarm-members-register');
			$menu_items['account'] = array('title'=>'마이페이지', 'url'=>add_query_arg(array('a'=>'edit'), $profile_url), 'order'=>1, 'classes'=>'cosmosfarm-members-account');
		}
		else{
			$menu_items['login'] = array('title'=>__('Log In', 'cosmosfarm-members'), 'url'=>site_url('/en/login'), 'order'=>1, 'classes'=>'cosmosfarm-members-login');
			$menu_items['register'] = array('title'=>__('Register', 'cosmosfarm-members'), 'url'=>site_url('/en/register'), 'order'=>2, 'classes'=>'cosmosfarm-members-register');
			$menu_items['account'] = array('title'=>__('My Page', 'cosmosfarm-members'), 'url'=>add_query_arg(array('a'=>'edit'), $profile_url), 'order'=>1, 'classes'=>'cosmosfarm-members-account');
		}

		$menu_items['logout'] = array('title'=>__('Log Out', 'cosmosfarm-members'), 'url'=>get_cosmosfarm_members_logout_url(), 'order'=>2, 'classes'=>'cosmosfarm-members-logout');

		if(is_user_logged_in()){
			array_unshift($items, cosmosfarm_members_menu_item($menu_items['logout']));
			array_unshift($items,cosmosfarm_members_menu_item($menu_items['account']));
		}
		else{
			array_unshift($items, cosmosfarm_members_menu_item($menu_items['login']));
			array_unshift($items,cosmosfarm_members_menu_item($menu_items['register']));
		}
	}
	return $items;
}

add_filter('wpmem_register_form_rows', 'pscore_register_form_rows_filter', 10, 2);
function pscore_register_form_rows_filter($rows, $toggle){
// 	 $rows['meta_key'] = array (
// 	 'order'        => 1,
// 	 'type'         => 'text',
// 	 'value'        => '',
// 	 'row_before'   => '',
// 	 'label'        => '<label for="option_name" class="text">Field Label</label>',
// 	 'field_before' => '<div class="div_text">',
// 	 'field'        => '<input name="option_name" type="text" id="option_name" value="" class="textbox" />',
// 	 'field_after'  => '</div>',
// 	 'row_after'    => '',
// 	 );

// 	$user_type = '';
// 	if($toggle == 'new'){
// 		$user_type = isset($_GET['user_type']) ? sanitize_text_field($_GET['user_type']) : '';
// 	}
// 	else if(isset($rows['member_teacher_student_sex']['value']) && $rows['member_teacher_student_sex']['value']){
// 		$user_type = 'teacher';
// 	}
// 	else if(isset($rows['member_student_level_english']['value']) && $rows['member_student_level_english']['value']){
// 		$user_type = 'student';
// 	}

// 	if($user_type == 'teacher'){
// 		unset($rows['member_student_level_english']);
// 		unset($rows['member_student_place']);
// 		unset($rows['member_student_period']);
// 		unset($rows['member_student_teacher_nation']);
// 		unset($rows['member_reg2_motive']);
// 	}
// 	else if($user_type == 'student'){
// 		unset($rows['member_teacher_student_sex']);
// 		unset($rows['member_teacher_period']);
// 		unset($rows['member_nation']);
// 		unset($rows['member_teacher_motive']);
// 	}
// 	else{
// 		unset($rows['member_sex']);
// 		unset($rows['member_job']);
// 		unset($rows['member_school']);
// 		unset($rows['member_major']);
// 		unset($rows['birthday1']);
// 		unset($rows['member_student_level_chk']);
// 		unset($rows['member_day']);
// 		unset($rows['member_lesson_start']);
// 		unset($rows['member_lesson_end']);
// 		unset($rows['member_lesson_consultation']);
// 		unset($rows['region_name1']);
// 		unset($rows['region_name2']);
// 		unset($rows['region_name3']);
// 		unset($rows['region_name4']);
// 		unset($rows['region_name5']);
// 		unset($rows['region_outer']);

// 		unset($rows['member_student_level_english']);
// 		unset($rows['member_student_place']);
// 		unset($rows['member_student_period']);
// 		unset($rows['member_student_teacher_nation']);
// 		unset($rows['member_reg2_motive']);

// 		unset($rows['member_teacher_student_sex']);
// 		unset($rows['member_teacher_period']);
// 		unset($rows['member_nation']);
// 		unset($rows['member_teacher_motive']);
// 	}

	return $rows;
}

add_filter('wpmem_register_form_rows', 'pscore_register_form_rows_filter2', 10, 2);
function pscore_register_form_rows_filter2($rows, $toggle){
	if(isset($rows['username'])){
		$rows['username']['row_before'] .= '<h2 class="top">기본정보</h2>';
	}
	if(isset($rows['newsletter'])){
		$rows['newsletter']['field'] .= '<label for="newsletter">메일링 가입이 체크되지 않으면 단체메일 발송시 메일을 받지 않습니다.</label>';
	}
	if(isset($rows['member_sex'])){
		$rows['member_sex']['row_before'] .= '<h2>공통입력</h2>';
	}
	if(isset($rows['member_lesson_start'])){
		$rows['member_lesson_start']['field_before'] = '<div class="div_select member_lesson">';
		$rows['member_lesson_start']['field'] .= '부터';
		$rows['member_lesson_start']['field'] .= $rows['member_lesson_end']['field'] . '시 까지';
		$rows['member_lesson_start']['field'] .= $rows['member_lesson_consultation']['field'] . $rows['member_lesson_consultation']['label'];
		$rows['member_lesson_start']['field'] .= "<div>과외 희망요일과 수업가능시간에 대해 추가로 언급하실 내용이 있으시면 제일 하단에 있는 '신청동기 및 각오' 에 적어 주세요</div>";

		unset($rows['member_lesson_end']);
		unset($rows['member_lesson_consultation']);
	}
	if(isset($rows['region_name1'])){
		$rows['region_name1']['field_before'] = '<div class="div_text region_name">';
	}
	if(isset($rows['region_name2'])){
		$rows['region_name2']['field_before'] = '<div class="div_text region_name">';
	}
	if(isset($rows['region_name3'])){
		$rows['region_name3']['field_before'] = '<div class="div_text region_name">';
	}
	if(isset($rows['region_name4'])){
		$rows['region_name4']['field_before'] = '<div class="div_text region_name">';
	}
	if(isset($rows['region_name5'])){
		$rows['region_name5']['field_before'] = '<div class="div_text region_name">';
	}
	if(isset($rows['member_teacher_student_sex'])){
		$rows['member_teacher_student_sex']['row_before'] .= '<h2>교사입력</h2>';
	}
	if(isset($rows['member_student_level_english'])){
		$rows['member_student_level_english']['row_before'] .= '<h2>학생입력</h2>';
	}
	return $rows;
}

add_action('wp_footer', 'pscore_wp_footer');
function pscore_wp_footer(){
	if(is_page([390,376,4631])){
		?>
		<script>
		jQuery(document).ready(function(){
			jQuery('.div_text.region_name input[type="text"]', '.cosmosfarm-members-form').on('click', function(){
				pscore_postcode_address_search(this);
			});
		});

		function pscore_postcode_address_search(obj){
			var width = 500;
			var height = 600;
			new daum.Postcode({
				width: width,
				height: height,
				oncomplete: function(data){
					jQuery(obj).val(data.roadAddress);

					setTimeout(function(){
						jQuery(obj).focus();
					});
				}
			}).open({
				left: (screen.availWidth-width)*0.5,
				top: (screen.availHeight-height)*0.5
			});
		}
		</script>
		<?php
	}

	?>
	<script>
	jQuery(document).ready(function(){
		jQuery('#menu-item-4749 a').click(function(){
			if(confirm('Cannot be reversed. Should I delete it?')){
				return true;
			}
			else{
				return false;
			}
		});
	});
	</script>
	<?php
}

// 상태와 매칭날짜 정렬 추가
add_filter('manage_edit-pscore_matching_sortable_columns', 'pscore_cosmosfarm_sortable_columns', 10, 1);
function pscore_cosmosfarm_sortable_columns($columns){
	$columns['match_date'] = 'match_date';
	$columns['status'] = 'status';

	return $columns;
}

// 상태와 매칭날짜 정렬 기능 동작을 위해 추가
add_action('pre_get_posts', 'pscore_cosmosfarm_pre_get_posts');
function pscore_cosmosfarm_pre_get_posts($query){
	$post_type = isset($_GET['post_type']) ? sanitize_text_field($_GET['post_type']) : '';
	$orderby = $query->get('orderby');

	if($post_type == 'pscore_matching' && in_array($orderby, array('status', 'match_date'))){
		$query->set('orderby', 'meta_value');
		$query->set('meta_key', $orderby);
	}
}

// 매칭관리 작성 후 저장 및 등록 후에 리스트로 넘어가도록 설정
add_filter('redirect_post_location', 'pscore_cosmosfarm_redirect_post_location');
function pscore_cosmosfarm_redirect_post_location($location) {
	global $post;

	if($post->post_type == 'pscore_matching'){
		$location = admin_url('edit.php?post_type=pscore_matching');
	}

	return $location;
}

add_filter('wpmem_member_links_args', 'pscore_member_links_args', 10, 1);
function pscore_member_links_args($args){
	if(!isset($_GET['a'])){
		?>
		<script>
		window.location.href = '<?php echo esc_url_raw(add_query_arg(array('a'=>'edit')))?>';
		</script>
		<?php
	}
	return $args;
}

add_filter('cosmosfarm_members_login_redirect_to', 'pscore_cosmosfarm_members_login_redirect_to', 10, 1);
function pscore_cosmosfarm_members_login_redirect_to($redirect_to){
	global $post;

	if($post && $post->ID == '4649'){
		$redirect_to = wp_get_referer();
	}

	return $redirect_to;
}

// Keep WordPress profile edits and CSV imports consistent with registration.
foreach (['member_nation', 'member_student_teacher_nation'] as $nation_key) {
    add_filter('sanitize_user_meta_' . $nation_key, [\PSCORE\Countries::class, 'canonical']);
}
