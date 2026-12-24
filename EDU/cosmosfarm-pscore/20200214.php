<?php

include_once dirname(__FILE__) . '/class/Pscore_Matching.class.php';

add_action('init', 'pscore_init');
function pscore_init(){
	pscore_register_post_type();
}

register_activation_hook(__FILE__, 'pscore_activation');
function pscore_activation($networkwide){
	pscore_register_post_type();
	flush_rewrite_rules();
}

function pscore_register_post_type(){
	register_post_type('pscore_matching', array(
		'labels'  => array('name'=>edu_matching_label('매칭 관리'), 'singular_name'=>edu_matching_label('매칭 관리')),
		'supports' => array('title', 'thumbnail', 'excerpt', 'custom-fields'),
		'public'  => false,
		'show_ui' => true,
	));
}

//add_action('admin_menu', 'pscore_settings_menu');
function pscore_settings_menu(){
	global $wpdb, $_wp_last_object_menu;

	$_wp_last_object_menu++;
	add_menu_page(edu_matching_label('매칭 관리'), edu_matching_label('매칭 관리'), 'manage_options', 'pscore_menu_matching', 'pscore_menu_matching', plugins_url('kboard/images/icon.png'), $_wp_last_object_menu);
	add_submenu_page('pscore_menu_matching', edu_matching_label('매칭 관리'), edu_matching_label('매칭 관리'), 'manage_options', 'pscore_menu_matching');
}

add_filter('manage_pscore_matching_posts_columns', 'pscore_matching_columns');
function pscore_matching_columns($columns){
	$name_name = $columns['date'];
	unset($columns['date']);

	$columns['match_date'] = edu_matching_label('매칭날짜');
	$columns['student_login'] = edu_matching_label('학생아이디');
	$columns['student_name'] = edu_matching_label('학생명');
	$columns['teacher_login'] = edu_matching_label('선생님아이디');
	$columns['teacher_name'] = edu_matching_label('선생님이름');
	$columns['class_start_date'] = edu_matching_label('수업시작일');
	$columns['class_end_date'] = edu_matching_label('수업종료일');
	$columns['subject'] = edu_matching_label('과외과목');
	$columns['status'] = edu_matching_label('상태');

	//$columns['date'] = $name_name;

	return $columns;
}

add_action('manage_pscore_matching_posts_custom_column' , 'pscore_matching_column', 10, 2);
function pscore_matching_column($column, $post_id){
	$post = get_post($post_id);

	if($column == 'match_date'){
		if(isset($post->match_date) && $post->match_date){
			echo date('Y-m-d', strtotime($post->match_date));
		}
	}
	else if($column == 'student_login'){
		echo $post->student_login;
	}
	else if($column == 'student_name'){
		$student = get_user_by('login', $post->student_login);
		if($student && isset($student->first_name)){
			echo $student->first_name;
		}
	}
	else if($column == 'teacher_login'){
		echo $post->teacher_login;
	}
	else if($column == 'teacher_name'){
		$teacher = get_user_by('login', $post->teacher_login);
		if($teacher && isset($teacher->first_name)){
			echo $teacher->first_name;
		}
	}
	else if($column == 'class_start_date'){
		if(isset($post->class_start_date) && $post->class_start_date){
			echo date('Y-m-d', strtotime($post->class_start_date));
		}
	}
	else if($column == 'class_end_date'){
		if(isset($post->class_end_date) && $post->class_end_date){
			echo date('Y-m-d', strtotime($post->class_end_date));
		}
	}
	else if($column == 'subject'){
		echo $post->subject;
	}
	else if($column == 'status'){
		echo $post->status;
	}
}

function pscore_matching_get_address_sido($sido){
	$list = array('서울', '부산', '대구', '인천', '광주', '대전', '울산', '세종', '경기', '강원', '충북', '충남', '전북', '전남', '경북', '경남', '제주');
	foreach($list as $value){
		if(strpos($sido, $value) !== false){
			$sido = $value;
		}
	}
	return $sido;
}

function pscore_matching_get_nation_ko($name){
	$list = array(
		'무관'=>array('label'=>'무관'),
		'United States'=>array('label'=>'미국'),
		'United Kingdom'=>array('label'=>'영국'),
		'Canada'=>array('label'=>'캐나다'),
		'Australia'=>array('label'=>'호주'),
		'New zealand'=>array('label'=>'뉴질랜드'),
		'Ireland'=>array('label'=>'아일랜드'),
		'South Africa'=>array('label'=>'남아프리카 공화국'),
		'Korea'=>array('label'=>'대한민국'),
		'Aruba'=>array('label'=>'아루바섬'),
		'Austria'=>array('label'=>'오스트리아'),
		'Bahamas'=>array('label'=>'바하마'),
		'Barbados'=>array('label'=>'바베이도스'),
		'Belgium'=>array('label'=>'벨기에'),
		'Bermuda'=>array('label'=>'버뮤다'),
		'Brazil'=>array('label'=>'브라질'),
		'Cayman Islands'=>array('label'=>'케이맨 제도'),
		'Chile'=>array('label'=>'칠레'),
		'China'=>array('label'=>'중국'),
		'Costa Rica'=>array('label'=>'코스타리카'),
		'Cyprus'=>array('label'=>'키프로스'),
		'Denmark'=>array('label'=>'덴마크'),
		'Egypt'=>array('label'=>'이집트'),
		'Fiji'=>array('label'=>'피지'),
		'Finland'=>array('label'=>'핀란드'),
		'France'=>array('label'=>'프랑스'),
		'Germany'=>array('label'=>'독일'),
		'Greece'=>array('label'=>'그리스'),
		'Greenland'=>array('label'=>'그린란드'),
		'Guam'=>array('label'=>'괌'),
		'Guatmale'=>array('label'=>'과테말라'),
		'Hong Kong'=>array('label'=>'홍콩'),
		'Iceland'=>array('label'=>'아이슬란드'),
		'Isreal'=>array('label'=>'이스라엘'),
		'Italy'=>array('label'=>'이탈리아'),
		'Japan'=>array('label'=>'일본'),
		'Kuwait'=>array('label'=>'쿠웨이트'),
		'Luxumbourg'=>array('label'=>'룩셈부르크'),
		'Macau'=>array('label'=>'마카오'),
		'Malawi'=>array('label'=>'말라위'),
		'Monaco'=>array('label'=>'모나코'),
		'netherlands'=>array('label'=>'네덜란드'),
		'Netherlands Antilles'=>array('label'=>'네덜란드령 안틸 제도'),
		'New Caledonia'=>array('label'=>'뉴칼레도니아'),
		'Nor folk Island'=>array('label'=>'노퍽 섬'),
		'Nor way'=>array('label'=>'노르웨이'),
		'Panama'=>array('label'=>'파나마'),
		'Papua New Guinea'=>array('label'=>'파푸아뉴기니'),
		'Peru'=>array('label'=>'페루'),
		'Philippines'=>array('label'=>'필리핀'),
		'Poland'=>array('label'=>'폴란드'),
		'Portugal'=>array('label'=>'포르투갈'),
		'Puerto Rico'=>array('label'=>'푸에르토리코'),
		'Saudi Arabia'=>array('label'=>'사우디 아라비아'),
		'Singapare'=>array('label'=>'싱가포르'),
		'Spain'=>array('label'=>'스페인'),
		'Sweden'=>array('label'=>'스웨덴'),
		'Switzerland'=>array('label'=>'스위스'),
		'Taiwan'=>array('label'=>'대만'),
		'Thailand'=>array('label'=>'태국'),
		'Trinidad and Tobago'=>array('label'=>'트리니다드토바고'),
		'Turkey'=>array('label'=>'터키'),
		'US Minor Outlying Islands'=>array('label'=>'미국령 제도'),
		'United Arab Emirates'=>array('label'=>'아랍 에미리트 연합국'),
		'Venezuela'=>array('label'=>'베네수엘라'),
		'Virgin Islands(U.S.)'=>array('label'=>'미국령 버진 제도'),
		'Other Not Shown'=>array('label'=>'기타'),
	);

	return $list[$name]['label'];
}

function pscore_matching_kboard_insert($user){
	global $wpdb;

	$role = '';
	if(in_array('student', $user->roles, true)){
		$role = 'student';
		$board_id = '6';
	}
	else if(in_array('teacher', $user->roles, true)){
		$role = 'teacher';
		$board_id = '1';
	}

	$region_name1 = '';
	$region_name2 = '';
	$region_name3 = '';

	$location_lat = '';
	$location_lng = '';

	if($user->region_name1){
		$args = array();
		$args['method'] = 'POST';
		$response = wp_remote_request("https://maps.googleapis.com/maps/api/geocode/json?language=ko&address={$user->region_name1}&key=YOUR_GOOGLE_MAPS_API_KEY", $args);

		if(!is_wp_error($response) && ($response['response']['code'] == 200 || $response['response']['code'] == 201)){
			$body = wp_remote_retrieve_body($response);

			if($body){
				$body = json_decode($body);

				$region_name = array();
				foreach($body->results[0]->address_components as $index=>$com){

					if($index == 2){
						$region_name[] = pscore_matching_get_address_sido($com->long_name);
					}
					else{
						$region_name[] = $com->long_name;
					}

					if($index >= 2){
						break;
					}
				}

				$region_name1 = isset($region_name[2]) ? $region_name[2] : '';
				$region_name2 = isset($region_name[1]) ? $region_name[1] : '';
				$region_name3 = isset($region_name[0]) ? $region_name[0] : '';

				$location_lat = $body->results[0]->geometry->location->lat;
				$location_lng = $body->results[0]->geometry->location->lng;
			}
		}
	}

	$target_option = array();
	$target_option['kboard_option_user_login'] = $user->user_login;
	$target_option['kboard_option_user_tel'] = $user->billing_phone;
	$target_option['kboard_option_subject_name'] = explode('|', $user->member_student_level_chk);
	$target_option['kboard_option_member_week'] = explode('|', $user->member_day);
	$target_option['kboard_option_region_name1'] = $region_name1;
	$target_option['kboard_option_region_name2'] = $region_name2;
	$target_option['kboard_option_region_name3'] = $region_name3;
	$target_option['kboard_option_member_lesson_start'] = $user->member_lesson_start ? $user->member_lesson_start : '무관';
	$target_option['kboard_option_member_lesson_end'] = $user->member_lesson_end ? $user->member_lesson_end : '무관';
	$target_option['kboard_option_member_lesson_nego'] = $user->member_lesson_consultation ? '1' : '';

	if($role == 'student'){
		$target_option['kboard_option_member_student_teacher_age'] = $user->member_student_teacher_age ? $user->member_student_teacher_age : '무관';
		$target_option['kboard_option_member_teacher_student_sex'] = $user->member_sex ? $user->member_sex : '무관'; // 본인 성별
		$target_option['kboard_option_member_nation'] = $user->member_student_teacher_nation ? $user->member_student_teacher_nation : '무관';
		$target_option['kboard_option_member_nation_ko'] = $user->member_student_teacher_nation ? pscore_matching_get_nation_ko($user->member_student_teacher_nation) : '무관';
	}
	else if($role == 'teacher'){
		$target_option['kboard_option_member_student_teacher_age'] = $user->member_teacher_student_age ? $user->member_teacher_student_age : '무관';
		$target_option['kboard_option_member_teacher_student_sex'] = $user->member_teacher_student_sex ? $user->member_teacher_student_sex : '무관';
		$target_option['kboard_option_member_nation'] = $user->member_nation ? $user->member_nation : '무관';
		$target_option['kboard_option_member_nation_ko'] = $user->member_nation ? pscore_matching_get_nation_ko($user->member_nation) : '무관';
	}

	$target_option['kboard_option_address'] = $user->region_name1;
	$target_option['kboard_option_map_location_lat'] = $location_lat;
	$target_option['kboard_option_map_location_lng'] = $location_lng;

	$row = $wpdb->get_row("SELECT * FROM `wp_kboard_board_content` WHERE `board_id`='{$board_id}' AND `member_uid`='{$user->ID}'");

	$item_content = new KBContent($board_id);

	if($row && $row->uid){
		$item_uid = $row->uid;
		$item_content->initWithUID($row->uid);
	}
	else{
		$item_uid = $item_content->insertContent(array(
			'board_id' => $board_id,
			'member_uid' => $user->ID,
			'member_display' => $user->first_name,
			'title' => 'PSCORE 교육',
			'content' => 'PSCORE 교육',
		));
	}

	$item_content->updateOptions($target_option);

	return $item_uid;
}

add_action('pre_post_update', 'pscore_save_meta_boxes', 10, 2);
function pscore_save_meta_boxes($post_id, $data){
	global $wpdb;

	if(defined('DOING_AJAX') && DOING_AJAX){

	}
	else{
		$post = get_post($post_id);
		$post_type = get_post_type_object($post->post_type);

		if(!current_user_can($post_type->cap->edit_post, $post_id)){
			return $post_id;
		}

		$post_type = get_post_type($post_id);

		if(!in_array($post_type, array('pscore_matching'))){
			return $post_id;
		}

		$data_status = isset($data['post_status']) ? $data['post_status'] : '';

		if(!in_array($data_status, array('trash', 'auto-draft', 'draft'))){
			$student_id = isset($_POST['acf']['field_5e4a2e1091131']) ? $_POST['acf']['field_5e4a2e1091131'] : '';
			$teacher_id = isset($_POST['acf']['field_5e4a2daf91130']) ? $_POST['acf']['field_5e4a2daf91130'] : '';

			if($student_id && $teacher_id){
				$student = get_user_by('login', $student_id);
				$teacher = get_user_by('login', $teacher_id);

				if(!$student || !isset($student->roles) || !in_array('student', $student->roles)){
					echo '<script>alert("'.$student_id.'으로 등록된 학생이 없습니다. 학생아이디를 확인해주세요.");window.history.go(-1);</script>';
					exit;
				}
				if(!$teacher || !isset($teacher->roles) || !in_array('teacher', $teacher->roles)){
					echo '<script>alert("'.$teacher_id.'으로 등록된 선생님이 없습니다. 선생님아이디를 확인해주세요.");window.history.go(-1);</script>';
					exit;
				}
			}
			else{
				echo '<script>alert("학생아이디 또는 선생님아이디를 모두 입력해주세요.");window.history.go(-1);</script>';
				exit;
			}
		}
	}
	/*
	$student = get_user_by('login', $post->student_login);
	if($student){
		$board_id = '6';
		$row = $wpdb->get_row("SELECT * FROM `wp_kboard_board_option` WHERE `option_key`='user_login' AND `option_value`='{$student->user_login}'");

		if($row && $row->content_uid){
			$item_content = new KBContent($board_id);
			$item_content->initWithUID($row->content_uid);

			if($item_content->option->status){
				echo '<script>';
				echo "alert('이미 매칭된 학생입니다.');";
				echo "window.history.go(-1);";
				echo '</script>';
				exit;
			}
		}
	}

	$teacher = get_user_by('login', $post->teacher_login);
	if($teacher){
		$board_id = '1';
		$row = $wpdb->get_row("SELECT * FROM `wp_kboard_board_option` WHERE `option_key`='user_login' AND `option_value`='{$teacher->user_login}'");

		if($row && $row->content_uid){
			$item_content = new KBContent($board_id);
			$item_content->initWithUID($row->content_uid);

			if($item_content->option->status){
				echo '<script>';
				echo "alert('이미 매칭된 선생님입니다.');";
				echo "window.history.go(-1);";
				echo '</script>';
				exit;
			}
		}
	}
	*/
}

function pscore_menu_matching(){
	include dirname(__FILE__) . '/admin/matching_setting.php';
}

add_shortcode('pscore_matching_form', 'pscore_matching_form');
function pscore_matching_form($atts=array()){
	ob_start();
	?>
	<div class="contactPara">
		<div class="smTit">
			<h2 class="smIco03">매칭 정보 입력</h2>
			<p>
				<em><span class="mark">*</span> 표시는 필수 입력 사항입니다. </em>
			</p>
		</div>
		<ul class="globalFormList type1">
			<li class="input-text essential">
				<label>선생님 아이디</label><br>
				<span class="wpcf7-form-control-wrap user"><input type="text" name="user" value="" size="40" class="wpcf7-form-control wpcf7-text" aria-invalid="false" placeholder="영문만 입력해주세요."></span>
			</li>
			<li class="input-text essential">
				<label>학생 아이디</label><br>
				<span class="wpcf7-form-control-wrap sex"><input type="text" name="sex" value="" size="40" class="wpcf7-form-control wpcf7-text" aria-invalid="false" placeholder="영문만 입력해주세요."></span>
			</li>
		</ul>
	</div>
	<div class="btnWrap oneBtn">
		<input type="submit" value="매칭 정보 입력" class="wpcf7-form-control wpcf7-submit">
	</div>
	<?php
	return ob_get_clean();
}

add_action('admin_post_pscore_matching_setting_save', 'pscore_matching_setting_save');
function pscore_matching_setting_save(){
	if(current_user_can('activate_plugins') && isset($_POST['nonce']) && wp_verify_nonce($_POST['nonce'], 'pscore_matching_setting_save')){

		print_r($_POST);

		//wp_redirect(wp_get_referer());
		exit;
	}
	else{
		wp_die(__('You will not be able to perform this task.', 'cosmosfarm-members'));
	}
}
