<?php
add_action('init', 'pscore_register_post_type');
function pscore_register_post_type(){
	register_post_type('pscore_matching', array(
		'labels' => array(
            'name' => \PSCORE\tr('Student–Teacher Matches','학생·선생님 매칭 목록'),
            'all_items' => \PSCORE\tr('Student–Teacher Matches','학생·선생님 매칭 목록'),
            'search_items' => \PSCORE\tr('Search Matches','매칭 검색'),
            'not_found' => \PSCORE\tr('No matches found.','매칭 결과가 없습니다.'),
            'not_found_in_trash' => \PSCORE\tr('No matches found in Trash.','휴지통에 매칭이 없습니다.'),
            'menu_name' => edu_matching_label('매칭 관리'),
            'singular_name' => \PSCORE\tr('Match','매칭'),
            'add_new' => \PSCORE\tr('Add Match','매칭 추가'),
            'add_new_item' => \PSCORE\tr('Add Match','매칭 추가'),
            'edit_item' => \PSCORE\tr('Edit Match','매칭 수정'),
            'new_item' => \PSCORE\tr('New Match','새 매칭'),
        ),
        'supports' => array('title', 'thumbnail', 'excerpt', 'custom-fields'),
		'public'  => false,
		'show_ui' => true,
        'capabilities' => array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts','create_posts','delete_posts','edit_published_posts','edit_private_posts','delete_private_posts','delete_published_posts','delete_others_posts'], 'manage_options'),
	));
}

// Keep the existing excerpt storage and WordPress save handling.
add_action('add_meta_boxes_pscore_matching', static function () {
    remove_meta_box('postexcerpt', 'pscore_matching', 'normal');
    add_meta_box('postexcerpt', \PSCORE\tr('Internal Notes', '내부 메모'), static function ($post) {
        $hint = \PSCORE\tr('For staff follow-up, such as a call to confirm lesson times. These notes do not appear on the tutoring boards.',
            '수업 시간 확인 전화 등 담당자의 후속 조치를 기록하세요. 이 메모는 과외 게시판에 표시되지 않습니다.');
        echo '<label for="excerpt">' . esc_html($hint) . '</label>';
        echo '<textarea class="widefat" rows="4" name="excerpt" id="excerpt">' . esc_textarea($post->post_excerpt) . '</textarea>';
    }, 'pscore_matching', 'normal', 'low');
}, 20);

add_filter('manage_pscore_matching_posts_columns', 'pscore_matching_columns');
function pscore_matching_columns($columns){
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
		echo esc_html($post->student_login);
	}
	else if($column == 'student_name'){
		$student = get_user_by('login', $post->student_login);
		if($student && isset($student->first_name)){
			echo esc_html($student->first_name);
		}
	}
	else if($column == 'teacher_login'){
		echo esc_html($post->teacher_login);
	}
	else if($column == 'teacher_name'){
		$teacher = get_user_by('login', $post->teacher_login);
		if($teacher && isset($teacher->first_name)){
			echo esc_html($teacher->first_name);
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
		$labels=\PSCORE\subject_labels();
        foreach (\PSCORE\subject_values($post->subject) as $key) {
            echo '<span style="display:inline-block;background:#e5effa;border-radius:4px;padding:2px 6px;margin:2px">'.esc_html($labels[$key]??$key).'</span> ';
        }
	}
	else if($column == 'status'){
		echo esc_html(edu_matching_label($post->status));
	}
}
