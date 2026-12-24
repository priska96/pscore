<?php
/**
 * Pscore_Matching_Admin_Controller
 * @link www.cosmosfarm.com
 * @copyright Copyright 2020 Cosmosfarm. All rights reserved.
 * @license http://www.gnu.org/licenses/gpl.html
 */
class Pscore_Matching_Admin_Controller {
	
	public function __construct(){
		//add_action('admin_post_pscore_matching_test', array($this, 'pscore_matching_test'));
		//add_action('admin_post_nopriv_pscore_matching_test', array($this, 'pscore_matching_test'));
		add_action('admin_post_pscore_matching_csv_download', array($this, 'csv_download'));
		add_action('wp_ajax_pscore_matching_csv_upload', array($this, 'csv_upload'));
	}
	
	public function pscore_matching_test(){
		global $wpdb;
		//if(!current_user_can('manage_options')) wp_die('권한이 없습니다.');
		
		set_time_limit(3600);
		ini_set('memory_limit', '-1');
		
		/*
		$users = get_users('role=teacher');
		
		foreach($users as $index=>$user){
			//$user = get_userdata('260');
			pscore_matching_kboard_insert($user);
			
			unset($users[$index]);
		}
		*/
		
		$board_id = '1';
		$results = $wpdb->get_results("SELECT * FROM `wp_kboard_board_content` WHERE `board_id`='{$board_id}'");
		
		foreach($results as $row){
			if($row->member_uid){
				$user = get_userdata($row->member_uid);
				
				$wpdb->query("UPDATE `wp_kboard_board_option` SET `option_value`='{$user->member_sex}' WHERE `content_uid`='{$row->uid}' AND `option_key`='member_teacher_student_sex'");
			}
		}
		
		/*
		foreach($results as $row){
			$row2 = $wpdb->get_row("SELECT * FROM `wp_kboard_board_option` WHERE `content_uid`='{$row->uid}' AND `option_key`='user_login'");
			
			if($row2->option_value){
				$wpdb->query("UPDATE `wp_kboard_board_content` SET `title`='PSCORE 교육 학생 찾기 {$row2->option_value}' WHERE `uid`='{$row->uid}'");
			}
		}
		*/
		
		exit;
	}
	
	/**
	 * CSV 파일 다운로드
	 */
	public function csv_download(){
		global $wpdb;
		
		if(!current_user_can('manage_options')) wp_die('권한이 없습니다.');
		if(isset($_GET['nonce']) && wp_verify_nonce($_GET['nonce'], 'pscore_matching_csv_download')){
			set_time_limit(3600);
			ini_set('memory_limit', '-1');
			
			header('Content-Type: text/html; charset=UTF-8');
			
			$date = date('YmdHis', current_time('timestamp'));
			$filename = "pscore_matching_csv_{$date}.csv";
			
			$columns = array();
			
			$columns[] = '순번';
			$columns[] = '매칭날짜';
			$columns[] = '학생아이디';
			$columns[] = '학생이름';
			$columns[] = '성별';
			$columns[] = '출생년도';
			$columns[] = '소속';
			$columns[] = '연락처';
			$columns[] = '선생님아이디';
			$columns[] = '선생님이름';
			$columns[] = '성별';
			$columns[] = '출생년도';
			$columns[] = '소속';
			$columns[] = '연락처';
			$columns[] = '이메일';
			$columns[] = '과외과목';
			$columns[] = '수업시작일';
			$columns[] = '수업종료일';
			$columns[] = '진행장소';
			$columns[] = '매칭상태';
			
			header('Content-type: application/csv');
			header('Content-Disposition: attachment; filename="'.$filename.'"');
			header('Pragma: no-cache');
			header('Expires: 0');
			
			@ob_clean();
			@flush();
			
			$csv = fopen('php://output', 'w');
			
			fprintf($csv, chr(0xEF).chr(0xBB).chr(0xBF));
			fputcsv($csv, $columns);
			
			$args = array(
				'numberposts' => -1,
				'post_type'   => 'pscore_matching'
			);
			$restuls = get_posts($args);
			
			foreach($restuls as $post){
				$student = get_user_by('login', $post->student_login);
				$teacher = get_user_by('login', $post->teacher_login);
				
				if(isset($student->ID)&&$student->ID&&isset($teacher->ID)&&$teacher->ID){
					$row_data = array();
					$row_data[] = $post->ID; // 순번
					$row_data[] = $post->match_date ? date('Y-m-d', strtotime($post->match_date)) : ''; // 매칭날짜
					$row_data[] = $post->student_login; // 학생아이디
					$row_data[] = $student->first_name; // 학생이름
					$row_data[] = $student->member_sex; // 성별
					$row_data[] = $teacher->birthday1 ? substr($teacher->birthday1, 0, 4) : ''; // 출생년도
					$row_data[] = $student->member_school; // 소속
					$row_data[] = $student->billing_phone; // 연락처
					$row_data[] = $post->teacher_login; // 교사아이디
					$row_data[] = $teacher->first_name; // 교사이름
					$row_data[] = $teacher->member_sex; // 성별
					$row_data[] = substr($teacher->birthday1, 0, 4); // 출생년도
					$row_data[] = $teacher->member_school; // 소속
					$row_data[] = $teacher->billing_phone; // 연락처
					$row_data[] = $teacher->user_email; // 이메일
					$row_data[] = $post->subject; // 과외과목
					$row_data[] = $post->class_start_date ? date('Y-m-d', strtotime($post->class_start_date)) : ''; // 수업시작일
					$row_data[] = $post->class_end_date ? date('Y-m-d', strtotime($post->class_end_date)) : ''; // 수업종료일
					$row_data[] = $post->location; // 진행장소
					$row_data[] = $post->status; // 매칭상태

					fputcsv($csv, $row_data);
				}
				
			}
			
			@ob_flush();
			@flush();
			
			fclose($csv);
			exit;
		}
	}

	public function csv_upload(){
		global $wpdb;
				
		if(!current_user_can('manage_options')) wp_die('권한이 없습니다.');
		if(isset($_POST['nonce']) && wp_verify_nonce($_POST['nonce'], 'pscore_matching_csv_upload')){
			set_time_limit(3600);
			ini_set('memory_limit', '-1');
			
			header('Content-Type: text/html; charset=UTF-8');
			
			$key = isset($_POST['key']) ? intval($_POST['key']) : 0;
			
			$file = $_FILES['csv_upload_file']['tmp_name'];
			$file_name = basename($_FILES['csv_upload_file']['name']);
			
			if(is_uploaded_file($file)){
				$file_extension = explode('.', $file_name);
				if(end($file_extension) == 'csv' || end($file_extension) == 'CSV'){
					if(($handle = fopen($file, 'r')) !== false){
						$length = 0;
						
						while(($data = fgetcsv($handle, 0, ',')) !== false){
							$total = count($data);
							
							for($index=0; $index<$total; $index++){
								$value = $data[$index];
								
								// 인코딩 변환
								if(function_exists('mb_detect_encoding')){
									$encoding = mb_detect_encoding($value, 'auto');
									if($encoding != 'UTF-8'){
										$value = @iconv($encoding, 'UTF-8//TRANSLIT', $value);
									}
								}
								
								if($length){
									$decode_value = json_decode($value);
									if(is_array($decode_value)){
										$row_data[$columns[$index]] = $decode_value;
									}
									else{
										$row_data[$columns[$index]] = $value;
									}
								}
								else{
									// 컬럼
									$columns[] = $value;
								}
							}

							if(isset($row_data)) $rows[] = $row_data;
							$length++;
						}
						
						$insert_count = 0;
						$total_count = count($rows);

						if($length >= 2){
							$key_list = array();
							for($i=0; $i<10; $i++){ // 한 번에 10명씩 등록
								if(isset($rows[$key])){
									$row = $rows[$key++];
									$row = array_map('trim', $row);
									
									$post_id = intval($row['﻿순번']);
									if(!$post_id){
										$post_id = intval($row['순번']);
									}
									
									if($post_id){
										$match_date = sanitize_text_field($row['매칭날짜']);
										update_post_meta($post_id, 'match_date', $match_date);
										
										$student_login = sanitize_text_field($row['학생아이디']);
										update_post_meta($post_id, 'student_login', $student_login);
										
										$teacher_login = sanitize_text_field($row['선생님아이디']);
										update_post_meta($post_id, 'teacher_login', $teacher_login);
										
										$class_start_date = sanitize_text_field($row['수업시작일']);
										update_post_meta($post_id, 'class_start_date', $class_start_date);
										
										$class_end_date = sanitize_text_field($row['수업종료일']);
										update_post_meta($post_id, 'class_end_date', $class_end_date);
										
										$subject = sanitize_text_field($row['과외과목']);
										update_post_meta($post_id, 'subject', $subject);
										
										$location = sanitize_text_field($row['진행장소']);
										update_post_meta($post_id, 'location', $location);
										
										$status = sanitize_text_field($row['매칭상태']);
										update_post_meta($post_id, 'status', $status);
									}
								}
							}
						}
						fclose($handle);
					}
				}
			}

			if($file) unlink($file);
		}
		
		wp_send_json(array('insert_count'=>intval($insert_count), 'total_count'=>intval($total_count), 'key'=>$key));
		exit;
	}
}