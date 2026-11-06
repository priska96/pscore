<?php
/**
 * Cosmosfarm Migration Admin Controller
 * @link www.cosmosfarm.com
 * @copyright Copyright 2019 Cosmosfarm. All rights reserved.
 * @license http://www.gnu.org/licenses/gpl.html
 */
class Cosmosfarm_Members_Migration_Admin_Controller {
	
	public function __construct(){
		add_action('admin_post_cosmosfarm_members_migration_download', array($this, 'cosmosfarm_members_migration_download'));
// 		add_action('admin_post_cosmosfarm_members_migration_upload', array($this, 'cosmosfarm_members_migration_upload'));
		add_action('wp_ajax_cosmosfarm_members_migration_upload', array($this, 'cosmosfarm_members_migration_upload'));
	}
	
	/**
	 * CSV 파일 다운로드
	 */
	public function cosmosfarm_members_migration_download(){
		if(!current_user_can('manage_options')) wp_die('권한이 없습니다.');
		if(isset($_GET['cosmosfarm-members-migration-execute-nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['cosmosfarm-members-migration-execute-nonce'])), 'cosmosfarm-members-migration-execute')){
			set_time_limit(3600);
			ini_set('memory_limit', '-1');
			
			$date = wp_date('YmdHis', null, wp_timezone());
			$filename = "PSCORE-Members-{$date}.csv";
			
			$columns = array();
			
			$columns[] = '구분'; // 역할
			$columns[] = '아이디';
			$columns[] = '이름';
			$columns[] = '별명';
			$columns[] = '이메일';
			$columns[] = '메일링 가입';
			$columns[] = '휴대전화';
// 			$columns[] = '전화번호';
// 			$columns[] = '일반/교사/학생유무';
			$columns[] = '성별';
			$columns[] = '직업';
			$columns[] = '생년월일';
			$columns[] = '과목';
			$columns[] = '희망요일';
			$columns[] = '시간';
			$columns[] = '과외지역';
			$columns[] = '국적';
			
			header('Content-Type: text/csv; charset=UTF-8');
			header('Content-Disposition: attachment; filename="'.$filename.'"');
			header('Pragma: no-cache');
			header('Expires: 0');
			
			@ob_clean();
			@flush();
			
			$csv = fopen('php://output', 'w');
			
			fprintf($csv, chr(0xEF).chr(0xBB).chr(0xBF));
			fputcsv($csv, $columns, ',', '"', '');
			
			$users = get_users();
			
			foreach($users as $user){
				$row_data = array();
				$user_role = isset($user->roles[0]) ? $user->roles[0] : '';
				if($user_role == 'normal'){
					$user_role = '일반';
				}
				else if($user_role == 'teacher'){
					$user_role = '선생님';
				}
				else if($user_role == 'student'){
					$user_role = '학생';
				}
				$row_data['user_role'] = $user_role;
				$row_data['user_login'] = "\t$user->user_login";
				$row_data['first_name'] = "\t{$user->first_name}";
				$row_data['display_name'] = "\t{$user->display_name}";
				$row_data['user_email'] = "\t{$user->user_email}";
				$row_data['newsletter'] = get_user_meta($user->ID, 'newsletter', true) ? 'Y' : 'N';
				$row_data['billing_phone'] = "\t" . (string) get_user_meta($user->ID, 'billing_phone', true);
				$row_data['member_sex'] = (string) get_user_meta($user->ID, 'member_sex', true);
				$row_data['member_job'] = (string) get_user_meta($user->ID, 'member_job', true);
				$row_data['birthday1'] = "\t" . (string) get_user_meta($user->ID, 'birthday1', true);
				$row_data['member_student_level_chk'] = str_replace('|', ', ', (string) get_user_meta($user->ID, 'member_student_level_chk', true));
				$row_data['member_day'] = str_replace('|', ', ', (string) get_user_meta($user->ID, 'member_day', true));
				
				$member_lesson_start = (string) get_user_meta($user->ID, 'member_lesson_start', true);
				$member_lesson_end = (string) get_user_meta($user->ID, 'member_lesson_end', true);
				$member_lesson_consultation = (string) get_user_meta($user->ID, 'member_lesson_consultation', true);
				
				// 10부터 20시 까지협의가능: Y
				$row_data['member_lesson_date'] = '';
				if($member_lesson_start){
					$row_data['member_lesson_date'] = "\t{$member_lesson_start}" . '부터 ';
				}
				if($member_lesson_end){
					$row_data['member_lesson_date'] .= "\t{$member_lesson_end}" . '까지';
				}
				if($member_lesson_consultation){
					$row_data['member_lesson_date'] .= ' 협의가능:Y';
				}
								
				$region_name = array();
				for($region_index=1; $region_index<=4; $region_index++){
					$region_value = trim((string) get_user_meta($user->ID, "region_name{$region_index}", true));
					if($region_value !== '') $region_name[] = $region_value;
				}
				
				$row_data['region_name'] = implode(', ', $region_name);
				$row_data['member_nation'] = (string) get_user_meta($user->ID, 'member_nation', true);
				
				fputcsv($csv, $row_data, ',', '"', '');
			}
			
			
			@ob_flush();
			@flush();
			
			fclose($csv);
			exit;
		}
	}

	public function cosmosfarm_members_migration_upload(){
		if(!current_user_can('manage_options')) wp_die('권한이 없습니다.');
		$insert_count = 0;
		$total_count = 0;
		$key = isset($_POST['key']) ? absint($_POST['key']) : 0;
		$file = '';
		
		if(isset($_POST['cosmosfarm-members-migration-execute-nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['cosmosfarm-members-migration-execute-nonce'])), 'cosmosfarm-members-migration-execute')){
			set_time_limit(3600);
			ini_set('memory_limit', '-1');
			
			$execute = isset($_POST['cosmosfarm_members_migration_csv_upload_execute']) ? sanitize_key(wp_unslash($_POST['cosmosfarm_members_migration_csv_upload_execute'])) : '';
			
			$file = isset($_FILES['cosmosfarm_members_migration_csv_upload_file']['tmp_name']) ? (string) $_FILES['cosmosfarm_members_migration_csv_upload_file']['tmp_name'] : '';
			$file_name = isset($_FILES['cosmosfarm_members_migration_csv_upload_file']['name']) ? sanitize_file_name(wp_unslash($_FILES['cosmosfarm_members_migration_csv_upload_file']['name'])) : '';
			
			if(is_uploaded_file($file)){
				$file_extension = strtolower((string) pathinfo($file_name, PATHINFO_EXTENSION));
				if($file_extension === 'csv'){
					if(($handle = fopen($file, 'r')) !== false){
						$length = 0;
						$columns = array();
						$rows = array();
						
						while(($data = fgetcsv($handle, 0, ',', '"', '')) !== false){
							$row_data = array();
							$total = count($data);
							
							for($index=0; $index<$total; $index++){
								$value = $data[$index];
								// 인코딩 변환
								if(function_exists('mb_detect_encoding')){
									$encoding = mb_detect_encoding($value, mb_detect_order(), true);
									if($encoding && $encoding !== 'UTF-8'){
										$value = @iconv($encoding, 'UTF-8//TRANSLIT', $value);
									}
								}
								
								if($length){
									// Every imported field is scalar. Keeping JSON-looking text as
									// text avoids PHP 8 array-to-string warnings later in the import.
									$row_data[] = $value;
								}
								else{
									// 컬럼
									$columns[] = $value;
								}
							}
							
							if($length) $rows[] = $row_data;
							$length++;
						}
						
						$total_count = count($rows);
						
						if($length >= 2){
							$key_list = array();
							for($i=0; $i<10; $i++){ // 한 번에 10명씩 등록
								if(isset($rows[$key])){
									$row = $rows[$key++];
									$row = array_pad(array_map(static function($value){ return trim((string) $value); }, $row), 15, '');
									
									$user_login = is_numeric($row[1]) ? sprintf('%.0f', $row[1]) : $row[1];
									
									if(!$user_login){
										continue;
									}
									
									$user = get_user_by('login', $user_login);
									if($user && $execute === 'insert'){
										continue;
									}
									if($user){
										$userdata = array(
											'user_login' 	  => $user_login,
											'nickname'		  => $row[3],
											'display_name'    => $row[3],
											'first_name'	  => $row[2],
										);
										
										$user_id = $user->ID;
										$userdata['ID'] = $user_id;
										
										wp_update_user($userdata);
									}
									else{
										$userdata = array(
											'user_login' 	  => $user_login,
											'user_pass' 	  => wp_generate_password(),
											'nickname'		  => $row[3],
											'display_name'    => $row[3],
											'first_name'	  => $row[2],
											'user_registered' => current_time('mysql'),
										);
										
										$user_id = wp_insert_user($userdata);
									}
									
									// 									$error = array();
									if($user_id && !is_wp_error($user_id)){
										$args = array('ID'=>$user_id, 'user_email'=>$row[4]);
										wp_update_user($args);
										
										$insert_count++;
										if(isset($row[5])&&$row[5] == 'Y'){
											update_user_meta($user_id, 'newsletter', 'agree');
										}
										update_user_meta($user_id, 'billing_phone', $row[6]);
										update_user_meta($user_id, 'member_sex', $row[7]);
										update_user_meta($user_id, 'member_job', $row[8]);
										update_user_meta($user_id, 'birthday1', $row[9]);
										if(isset($row[10])){
											$member_student_level_chk = explode(', ', $row[10]);
											$new_level_chk = array();
											foreach($member_student_level_chk as $level_chk){
												if(in_array($level_chk, array('회화', '문법', '읽기', '쓰기', '토익', '토플'))){
													$new_level_chk[] = "영어({$level_chk})";
												}
												else{
													$new_level_chk[] = $level_chk;
												}
											}
											$new_level_chk = implode('|', $new_level_chk);
											update_user_meta($user_id, 'member_student_level_chk', $new_level_chk);
										}
										if(isset($row[11])){
											$member_day = str_replace(', ', '|', $row[11]);
											update_user_meta($user_id, 'member_day', $member_day);
										}
										
										$region_name = explode(',', $row[13]);
										if(isset($region_name[0])&&$region_name[0]){
											update_user_meta($user_id, 'region_name1', $region_name[0]);
										}
										if(isset($region_name[1])&&$region_name[1]){
											update_user_meta($user_id, 'region_name2', $region_name[1]);
										}
										if(isset($region_name[2])&&$region_name[2]){
											update_user_meta($user_id, 'region_name3', $region_name[2]);
										}
										if(isset($region_name[3])&&$region_name[3]){
											update_user_meta($user_id, 'region_name4', $region_name[3]);
										}
										update_user_meta($user_id, 'member_nation', $row[14]);
										
										if(isset($row[0])&&$row[0]){
											// 일반 normal, 학생 student, 선생님 teacher
											$new_user = new WP_User($user_id);
											
											if($row[0] == '일반'){
												if(isset($new_user->roles[0])){
													$new_user->remove_role($new_user->roles[0]);
												}
												$new_user->add_role('normal');
											}
											else if($row[0] == '학생'){
												if(isset($new_user->roles[0])){
													$new_user->remove_role($new_user->roles[0]);
												}
												$new_user->add_role('student');
											}
											else if($row[0] == '선생님'){
												if(isset($new_user->roles[0])){
													$new_user->remove_role($new_user->roles[0]);
												}
												$new_user->add_role('teacher');
											}
										}
										
										$date = preg_split('/\s+/', trim($row[12]));
										$date1 = preg_replace('/[^0-9]/', '', isset($date[0]) ? $date[0] : '');
										$date2 = preg_replace('/[^0-9]/', '', isset($date[1]) ? $date[1] : '');
										$nego = explode(':', $row[12]);
										$nego = (isset($nego[1])&&$nego[1]) ? $nego[1] : '';
										
										if($date1){
											// member_lesson_start
											update_user_meta($user_id, 'member_lesson_start', $date1);
										}
										if($date2){
											// member_lesson_end
											update_user_meta($user_id, 'member_lesson_end', $date2);
										}
										if($nego == 'Y'){
											// member_lesson_consultation
											update_user_meta($user_id, 'member_lesson_consultation', 'agree');
										}
									}
									// 									else{
									// 										$error[] = $user_id;
									// 									}
									// 									$key_list[] = $user_login;
								}
							}
						}
						
						fclose($handle);
					}
					// 					echo '<script>alert("CSV 파일을 업로드했습니다.");</script>';
				}
				else{
					// 					echo '<script>alert("CSV 파일만 업로드 가능합니다.");</script>';
				}
			}
			else{
				// 				echo '<script>alert("파일 업로드에 실패했습니다");</script>';
			}
			
			if($file && is_file($file)) unlink($file);
		}
		
		wp_send_json(array('insert_count'=>intval($insert_count), 'total_count'=>intval($total_count), 'key'=>$key));
		// 		wp_send_json(array('insert_count'=>intval($insert_count), 'total_count'=>intval($total_count), 'key'=>$key, 'error'=>$error, 'key_list'=>$key_list));
		exit;
	}
}
