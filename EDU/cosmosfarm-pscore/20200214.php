<?php
add_action('init', 'pscore_register_post_type');
function pscore_register_post_type(){
	register_post_type('pscore_matching', array(
		'labels'  => array('name'=>edu_matching_label('매칭 관리'), 'singular_name'=>edu_matching_label('매칭 관리')),
		'supports' => array('title', 'thumbnail', 'excerpt', 'custom-fields'),
		'public'  => false,
		'show_ui' => true,
        'capabilities' => array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts','create_posts','delete_posts','edit_published_posts','edit_private_posts','delete_private_posts','delete_published_posts','delete_others_posts'], 'manage_options'),
	));
}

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
