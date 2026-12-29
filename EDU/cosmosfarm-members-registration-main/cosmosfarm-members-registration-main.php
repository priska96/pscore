<?php
/*
Plugin Name: PSCORE Member Registration
Plugin URI: https://github.com/priska96/pscore/tree/master/EDU/cosmosfarm-members-registration-main
Description: PSCORE-maintained fork of the registration plugin 1.1.0.
Version: 2.0.0
Author: Priska by PSCORE (orig. Cosmosfarm)
Author URI: https://github.com/priska96
*/

require_once __DIR__.'/registration-emails.php';
if (is_admin()) require_once __DIR__.'/admin-new-user.php';

define('COSMOSFARM_PSCORE_DIR_PATH', dirname(__FILE__));
define('COSMOSFARM_PSCORE_URL', plugins_url('', __FILE__));

add_action('plugins_loaded', 'cosmosfarm_members_registration_main_plugins_loaded');
function cosmosfarm_members_registration_main_plugins_loaded(){
	// 언어 파일 추가
	load_plugin_textdomain('cosmosfarm-members-registration-main', false, dirname(plugin_basename(__FILE__)) . '/languages');
}

/**
 * Resolve the Cosmosfarm login menu URL through the current Polylang language.
 * Cosmosfarm stores one global login page ID and does not translate that ID
 * before it builds its dynamic navigation item.
 */
add_filter('login_url', 'pscore_cosmosfarm_polylang_login_url', 99, 3);
function pscore_cosmosfarm_polylang_login_url($login_url, $redirect = '', $force_reauth = false){
	if(is_admin() || !function_exists('get_cosmosfarm_members_option')){
		return $login_url;
	}

	$resolved_url = pscore_cosmosfarm_get_current_login_url();
	if(!$resolved_url){
		return $login_url;
	}

	if($redirect){
		$resolved_url = add_query_arg('redirect_to', $redirect, $resolved_url);
	}
	if($force_reauth){
		$resolved_url = add_query_arg('reauth', '1', $resolved_url);
	}

	return $resolved_url;
}

function pscore_cosmosfarm_get_current_login_url(){
	$option = get_cosmosfarm_members_option();
	$configured_id = isset($option->login_page_id) ? intval($option->login_page_id) : 0;
	$language = function_exists('pll_current_language') ? pll_current_language('slug') : '';
	$candidate_ids = array_filter(array($configured_id, 374, 4649));

	foreach(array_unique($candidate_ids) as $candidate_id){
		$page_id = $candidate_id;
		if($language && function_exists('pll_get_post')){
			$translated_id = intval(pll_get_post($candidate_id, $language));
			if($translated_id){
				$page_id = $translated_id;
			}
		}

		if(get_post_status($page_id) === 'publish'){
			$url = get_permalink($page_id);
			if($url && $url !== '#'){
				return $url;
			}
		}
	}

	return '';
}

add_filter('cosmosfarm_members_menu_items', 'pscore_cosmosfarm_multilingual_menu_items', PHP_INT_MAX, 3);
function pscore_cosmosfarm_multilingual_menu_items($menu_items, $menu = null, $args = null){
	if(is_user_logged_in() || empty($menu_items['login']) || !function_exists('get_cosmosfarm_members_option')){
		return $menu_items;
	}

	$login_url = pscore_cosmosfarm_get_current_login_url();
	if($login_url){
		$menu_items['login']['url'] = $login_url;
	}

	return $menu_items;
}

add_shortcode('cosmosfarm_members_registration_main', 'cosmosfarm_members_registration_main');
function cosmosfarm_members_registration_main($atts){
	$option = get_cosmosfarm_members_option();
	$html = '';

	ob_start();
	include COSMOSFARM_PSCORE_DIR_PATH . "/template/layout.php";
	$html = ob_get_clean();
	
	return $html;
}

// 회원가입 레이아웃을 편집한다.
add_filter('wpmem_register_form', 'pscode_register_form_filter', 10, 4);
function pscode_register_form_filter($form, $toggle, $rows, $hidden){
	global $post;
	
	if($toggle == 'new'){
		$username = isset($_POST['username']) ? sanitize_text_field($_POST['username']) : '';
		$first_name = isset($_POST['first_name']) ? sanitize_text_field($_POST['first_name']) : '';
		$display_name = isset($_POST['display_name']) ? sanitize_text_field($_POST['display_name']) : '';
		$user_email = isset($_POST['user_email']) ? sanitize_text_field($_POST['user_email']) : '';
		$newsletter = isset($_POST['newsletter']) ? sanitize_text_field($_POST['newsletter']) : '';
		$billing_phone = isset($_POST['billing_phone']) ? sanitize_text_field($_POST['billing_phone']) : '';

		$member_sex = isset($_POST['member_sex']) ? sanitize_text_field($_POST['member_sex']) : '';
		$member_job = isset($_POST['member_job']) ? sanitize_text_field($_POST['member_job']) : '';
		$member_school = isset($_POST['member_school']) ? sanitize_text_field($_POST['member_school']) : '';
		$birthday1 = isset($_POST['birthday1']) ? sanitize_text_field($_POST['birthday1']) : '';
		$member_student_level_chk = isset($_POST['member_student_level_chk']) ? $_POST['member_student_level_chk'] : array();
		$member_day = isset($_POST['member_day']) ? $_POST['member_day'] : array();
		$member_lesson_start = isset($_POST['member_lesson_start']) ? sanitize_text_field($_POST['member_lesson_start']) : '';
		$member_lesson_end = isset($_POST['member_lesson_end']) ? sanitize_text_field($_POST['member_lesson_end']) : '';
		$member_lesson_consultation = isset($_POST['member_lesson_consultation']) ? sanitize_text_field($_POST['member_lesson_consultation']) : '';
		$region_name1 = isset($_POST['region_name1']) ? sanitize_text_field($_POST['region_name1']) : '';
		$region_name2 = isset($_POST['region_name2']) ? sanitize_text_field($_POST['region_name2']) : '';
		$region_name3 = isset($_POST['region_name3']) ? sanitize_text_field($_POST['region_name3']) : '';
		$region_name4 = isset($_POST['region_name4']) ? sanitize_text_field($_POST['region_name4']) : '';
		
		$member_teacher_student_sex = isset($_POST['member_teacher_student_sex']) ? sanitize_text_field($_POST['member_teacher_student_sex']) : '';
		$member_teacher_student_level = isset($_POST['member_teacher_student_level']) ? sanitize_text_field($_POST['member_teacher_student_level']) : '';
		$member_teacher_student_age = isset($_POST['member_teacher_student_age']) ? sanitize_text_field($_POST['member_teacher_student_age']) : '';
		$member_teacher_period = isset($_POST['member_teacher_period']) ? ($_POST['member_teacher_period']) : array();
		$member_nation = isset($_POST['member_nation']) ? sanitize_text_field($_POST['member_nation']) : '';
		$member_teacher_motive = isset($_POST['member_teacher_motive']) ? sanitize_text_field($_POST['member_teacher_motive']) : '';
		
		$member_student_level_english = isset($_POST['member_student_level_english']) ? sanitize_text_field($_POST['member_student_level_english']) : '';
		$member_student_level_conversation = isset($_POST['member_student_level_conversation']) ? sanitize_text_field($_POST['member_student_level_conversation']) : '';
		$member_student_level_grammar = isset($_POST['member_student_level_grammar']) ? sanitize_text_field($_POST['member_student_level_grammar']) : '';
		$member_student_level_reading = isset($_POST['member_student_level_reading']) ? sanitize_text_field($_POST['member_student_level_reading']) : '';
		$member_student_level_writing = isset($_POST['member_student_level_writing']) ? sanitize_text_field($_POST['member_student_level_writing']) : '';
		$member_student_level_toeic = isset($_POST['member_student_level_toeic']) ? sanitize_text_field($_POST['member_student_level_toeic']) : '';
		$member_student_level_toefl = isset($_POST['member_student_level_toefl']) ? sanitize_text_field($_POST['member_student_level_toefl']) : '';
		$member_student_level_science = isset($_POST['member_student_level_science']) ? sanitize_text_field($_POST['member_student_level_science']) : '';
		$member_student_level_discuss = isset($_POST['member_student_level_discuss']) ? sanitize_text_field($_POST['member_student_level_discuss']) : '';
		$member_student_level_computer = isset($_POST['member_student_level_computer']) ? sanitize_text_field($_POST['member_student_level_computer']) : '';
		$member_student_level_math = isset($_POST['member_student_level_math']) ? sanitize_text_field($_POST['member_student_level_math']) : '';
		$member_student_level_korean = isset($_POST['member_student_level_korean']) ? sanitize_text_field($_POST['member_student_level_korean']) : '';
		$member_student_level_chinese = isset($_POST['member_student_level_chinese']) ? sanitize_text_field($_POST['member_student_level_chinese']) : '';
		$member_student_level_etc = isset($_POST['member_student_level_etc']) ? sanitize_text_field($_POST['member_student_level_etc']) : '';
		
		$member_student_place = isset($_POST['member_student_place']) ? sanitize_text_field($_POST['member_student_place']) : '';
		$member_student_period = isset($_POST['member_student_period']) ? ($_POST['member_student_period']) : array();
		$member_student_teacher_nation = isset($_POST['member_student_teacher_nation']) ? sanitize_text_field($_POST['member_student_teacher_nation']) : '';
		$member_student_teacher_age = isset($_POST['member_student_teacher_age']) ? sanitize_text_field($_POST['member_student_teacher_age']) : '';
		$member_student_teacher_sex = isset($_POST['member_student_teacher_sex']) ? sanitize_text_field($_POST['member_student_teacher_sex']) : '';
		
		$user_type = isset($_POST['user_type']) ? sanitize_text_field($_POST['user_type']) : 'teacher';

		$form = '';
		
		$option = get_cosmosfarm_members_option();
		$redirect_to = isset($_REQUEST['redirect_to']) ? $_REQUEST['redirect_to'] : '';
		
		if(!$redirect_to && $post->ID == $option->login_page_id){
			$redirect_to = home_url();
		}
		else if(!$redirect_to){
			$redirect_to = get_permalink();
		}
		
		$redirect_to = apply_filters('cosmosfarm_members_login_redirect_to', $redirect_to);
		
		ob_start();
		include COSMOSFARM_PSCORE_DIR_PATH . "/template/layout.php";
		$form = ob_get_clean();
	}
	else if($toggle == 'edit'){
		$user = wp_get_current_user();
		
		$member_student_level_chk = explode('|', $user->member_student_level_chk);
		$member_day = explode('|', $user->member_day);
		$member_teacher_period = explode('|', $user->member_teacher_period);
		$member_student_period = explode('|', $user->member_student_period);
		
		ob_start();
		include COSMOSFARM_PSCORE_DIR_PATH . "/template/user-edit-layout.php";
		$form = ob_get_clean();
	}
	
	return $form;
}

/**
 * 회원가입 후 페이지 이동
 */
add_action('wpmem_register_redirect', 'my_reg_redirect', 5, 1);
function my_reg_redirect($fields){
	$en=function_exists('pll_current_language') && pll_current_language()==='en';
    wp_safe_redirect(get_permalink($en?4666:437));
	exit;
}

// Keep the page's Gutenberg banner, membership navigation and confirmation image.
function pscore_pending_registration_block($html, $block) {
    if (!is_page([437, 4666]) || !is_main_query() || !in_the_loop() || is_user_logged_in()
        || !function_exists('wpmem_is_enabled') || !wpmem_is_enabled('mod_reg')) {
        return $html;
    }
    $en = is_page(4666);
    $classes = explode(' ', $block['attrs']['className'] ?? '');
    if ($block['blockName'] === 'core/heading' && str_contains($html, 'class="sub-txt"')) {
        $title = $en ? 'Registration received' : '회원가입 신청 완료';
        $thanks = $en ? 'Thank you for registering with PSCORE.' : '성통만사에 가입 신청해 주셔서 감사합니다.';
        return preg_replace('~(<h2\\b[^>]*>).*?(</h2>)~s', '$1'.$title.' <span class="sub-txt">'.$thanks.'</span>$2', $html);
    }
    if (in_array('reg-title', $classes, true)) {
        return preg_replace('~(<h3\\b[^>]*>).*?(</h3>)~s', '$1'.($en ? 'Your account is awaiting approval.' : '관리자 승인 대기 중입니다.').'$2', $html);
    }
    if (in_array('big-txt', $classes, true)) {
        return '<p class="big-txt">'.($en ? 'We will email you when you can sign in.' : '승인 후 로그인할 수 있습니다. 승인 시 이메일로 알려드립니다.').'</p>';
    }
    if (in_array('edu-row', $classes, true) && str_contains($html, 'href="#edu-login"')) {
        return '<div class="wp-block-buttons" style="max-width:260px;margin-inline:auto"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="'.
            esc_url(home_url($en ? '/en/' : '/')).'">'.($en ? 'Go to home' : '홈으로 가기').'</a></div></div>';
    }
    return $html;
}
foreach (['heading', 'paragraph', 'group'] as $block_type) {
    add_filter('render_block_core/'.$block_type, 'pscore_pending_registration_block', 10, 2);
}

// The login dialog is only rendered for guests.
add_filter('the_content', 'pscore_added_page_content');
function pscore_added_page_content($content){
    if (is_page([437,4666]) && is_main_query() && in_the_loop()) {
        $en = is_page(4666);
        if (is_user_logged_in()) {
            $profile = function_exists('pll_get_post') ? pll_get_post(376, $en ? 'en' : 'ko') : 0;
            $url = add_query_arg('a', 'edit', get_permalink($profile ?: ($en ? 4631 : 376)));
            return preg_replace_callback('~(<a\b[^>]*\bhref=)"#edu-login"([^>]*>).*?</a>~is',
                static function ($match) use ($url, $en) {
                    return $match[1].'"'.esc_url($url).'"'.$match[2].($en ? 'My Page' : '마이페이지').'</a>';
                }, $content);
        }
        return $content;
    }
	global $post;
	if($post instanceof WP_Post && ($post->ID == '337' || $post->ID == '374')){ // 회원가입 완료, 회원가입 화면
		// Do not redirect Avada's authenticated live-builder preview. The
		// preview uses the current page inside an iframe and must be allowed to
		// render the login page even though the editor is logged in.
		$is_fusion_builder = isset($_GET['fb-edit']) || isset($_GET['builder']) || isset($_GET['builder_id']);

		if(is_user_logged_in() && !$is_fusion_builder){
			?>
			<script>
			window.location.href = '<?php echo esc_url(home_url('/'))?>';
			</script>
			<?php
			return '';
		}
	}
	return $content;
}

/**
 * 회원가입시 사용자 역할 지정
 */
add_filter('pre_option_default_role', 'pscore_default_registration_role');
function pscore_default_registration_role($default_role){
	
	if(isset($_POST['user_type']) &&  in_array($_POST['user_type'], array('teacher', 'student', 'normal'))){
		$default_role = $_POST['user_type'];
	}
	
	return $default_role;
}

/**
 * 탈퇴 버튼(메뉴)를 누르면 동작
 */
add_action('wp_footer', 'pscore_footer');
function pscore_footer(){
	?>
	<script>
	jQuery(document).ready(function(){
		jQuery('.menu-item-342 a').click(function(){
			if(confirm('모든 정보가 삭제됩니다. 계속할까요?')){
				return true;
			}
			return false;
		});
	});
	</script>
	<?php
}
