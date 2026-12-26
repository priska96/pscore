<?php
if(!defined('ABSPATH')) exit;

if(!defined('kboard_first_real_estate_admin_VERSION')){
	define('kboard_first_real_estate_admin_VERSION', '2.0.0');
}

load_plugin_textdomain('kboard-first-real-estate-admin', false, dirname(plugin_basename(__FILE__)) . '/languages');

$first_real_estate_skin_dir_name = basename(dirname(__FILE__));

wp_enqueue_style('font-awesome', 'https://use.fontawesome.com/releases/v5.5.0/css/all.css', array(), '5.5.0');

if(!function_exists('kboard_first_real_estate_admin_geocode')){
	add_action('init', 'kboard_first_real_estate_admin_geocode');
	function kboard_first_real_estate_admin_geocode(){
		$board_id = isset($_REQUEST['board_id']) ? intval($_REQUEST['board_id']) : '';
		$action = isset($_REQUEST['action']) ? sanitize_text_field($_REQUEST['action']) : '';
		$address = isset($_REQUEST['address']) ? sanitize_text_field($_REQUEST['address']) : '';

		if($board_id && $action == 'kboard_first_real_estate_admin_geocode' && $address){

			check_ajax_referer('kboard_first_real_estate_admin_geocode', 'security');

			$cache_key = 'kboard_frea_geo_' . md5(strtolower(trim($address)) . '|' . get_locale());
			$cached = get_transient($cache_key);
			if(is_array($cached)){
				wp_send_json(array('result'=>'success', 'data'=>$cached));
			}
			if(get_transient('kboard_fre_geocode_lock')){
				wp_send_json(array('result'=>'error', 'message'=>'잠시 후 다시 검색해주세요.'), 429);
			}
			set_transient('kboard_fre_geocode_lock', '1', 1);
			$endpoint = apply_filters('kboard_first_real_estate_nominatim_endpoint', 'https://nominatim.openstreetmap.org/search');
			$query = add_query_arg(array('q'=>$address, 'format'=>'jsonv2', 'limit'=>1, 'countrycodes'=>'kr', 'addressdetails'=>1), $endpoint);
			$response = wp_safe_remote_get($query, array(
				'timeout'=>10,
				'redirection'=>2,
				'headers'=>array(
					'Accept-Language'=>str_replace('_', '-', get_locale()),
					'User-Agent'=>'PSCORE-Education-Map/2.0 (+'.home_url('/').'; contact: '.get_option('admin_email').')',
				),
			));
			if(!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200){
				$data = json_decode(wp_remote_retrieve_body($response), true);
				if(is_array($data) && isset($data[0]['lat'], $data[0]['lon'])){
					$result = array(array(
						'lat'=>(float) $data[0]['lat'],
						'lng'=>(float) $data[0]['lon'],
						'display_name'=>isset($data[0]['display_name']) ? sanitize_text_field($data[0]['display_name']) : $address,
					));
					set_transient($cache_key, $result, MONTH_IN_SECONDS);
					wp_send_json(array('result'=>'success', 'data'=>$result));
				}
			}
			wp_send_json(array('result'=>'error', 'message'=>'주소를 찾을 수 없습니다.'), 404);
		}
	}
}

if(!function_exists('kboard_first_real_estate_admin_enqueue_leaflet')){
	function kboard_first_real_estate_admin_enqueue_leaflet($skin_path){
		wp_enqueue_style('kboard-first-real-estate-admin-leaflet', "{$skin_path}/vendor/leaflet/leaflet.css", array(), '1.9.4');
		wp_enqueue_style('kboard-first-real-estate-admin-leaflet-cluster', "{$skin_path}/vendor/leaflet-markercluster/MarkerCluster.css", array('kboard-first-real-estate-admin-leaflet'), '1.5.3');
		wp_enqueue_style('kboard-first-real-estate-admin-leaflet-cluster-default', "{$skin_path}/vendor/leaflet-markercluster/MarkerCluster.Default.css", array('kboard-first-real-estate-admin-leaflet-cluster'), '1.5.3');
		wp_enqueue_script('kboard-first-real-estate-admin-leaflet', "{$skin_path}/vendor/leaflet/leaflet.js", array(), '1.9.4', true);
		wp_enqueue_script('kboard-first-real-estate-admin-leaflet-cluster', "{$skin_path}/vendor/leaflet-markercluster/leaflet.markercluster.js", array('kboard-first-real-estate-admin-leaflet'), '1.5.3', true);
	}
}

if(!function_exists('kboard_first_real_estate_admin_get_gps_list')){
	add_action('init', 'kboard_first_real_estate_admin_get_gps_list');
	function kboard_first_real_estate_admin_get_gps_list(){
		global $wpdb;

		$_POST = stripslashes_deep($_POST);

		$board_id = isset($_POST['board_id']) ? intval($_POST['board_id']) : '';
		$lat = isset($_POST['lat']) ? floatval($_POST['lat']) : '';
		$lng = isset($_POST['lng']) ? floatval($_POST['lng']) : '';
		$action = isset($_POST['action'])?sanitize_text_field($_POST['action']):'';

		if($board_id && $lat && $lng && $action == 'kboard_first_real_estate_admin_get_gps_list'){
			check_ajax_referer('kboard_first_real_estate_admin_get_gps_list', 'security');
            if (!current_user_can('manage_kboard') || !in_array($board_id,[10,11],true)) wp_die('Forbidden','',403);
            $source_id = $board_id===10 ? 1 : 6;
            $busy = function_exists('PSCORE\\busy') ? \PSCORE\busy() : [];


			$additional_list = array();
			$south_east_lat = isset($_POST['south_east_lat']) ? floatval($_POST['south_east_lat']) : '';
			$south_east_lng = isset($_POST['south_east_lng']) ? floatval($_POST['south_east_lng']) : '';
			$rpp = isset($_POST['rpp']) ? intval($_POST['rpp']) : '';
			$pageid = isset($_POST['pageid']) ? intval($_POST['pageid']) : '';

			$board = new KBoard($board_id);
			$builder = new KBoardBuilder($board_id);
			$builder->setSkin($board->skin);

			$skin_path = $builder->skin->url($builder->skin_name);

			$lat = esc_sql($lat);
			$lng = esc_sql($lng);

			$distance = kboard_first_real_estate_admin_get_distance($lat, $lng, $south_east_lat, $south_east_lng);
			$distance = apply_filters('kboard_first_real_estate_admin_distance', $distance, $board_id, $board); // 킬로미터

			$select[] = "`content`.`uid`, `content`.`title`, `lat`.`option_value`, `lng`.`option_value`, (6371*acos(cos(radians({$lat}))*cos(radians(`lat`.`option_value`))*cos(radians(`lng`.`option_value`)-radians({$lng}))+sin(radians({$lat}))*sin(radians(`lat`.`option_value`)))) AS `distance`";

			$from[] = "`{$wpdb->prefix}kboard_board_content` AS `content`";
			$from[] = "INNER JOIN `{$wpdb->prefix}kboard_board_option` AS `lat` ON `content`.`uid`=`lat`.`content_uid`";
			$from[] = "INNER JOIN `{$wpdb->prefix}kboard_board_option` AS `lng` ON `content`.`uid`=`lng`.`content_uid`";

			$where[] = "board_id IN ($board_id,$source_id)";
			$where[] = "`lat`.`option_key`='map_location_lat'";
			$where[] = "`lng`.`option_key`='map_location_lng'";
			$where[] = "(6371*acos(cos(radians({$lat}))*cos(radians(`lat`.`option_value`))*cos(radians(`lng`.`option_value`)-radians({$lng}))+sin(radians({$lat}))*sin(radians(`lat`.`option_value`)))) < '{$distance}'";
			$where[] = "(`content`.`status`='' OR `content`.`status` IS NULL OR `content`.`status`='pending_approval')";

			if(isset($_POST['search_option']) && isset($_POST['search_option'])){
				$data = $_POST['search_option'];

				$target_where = array();
				foreach($data as $key=>$value){
					$key = esc_sql($key);

					$select[] = "`{$key}`.`option_value` AS `{$key}`";
					$from[] = "LEFT JOIN `{$wpdb->prefix}kboard_board_option` AS `{$key}` ON `content`.`uid`=`{$key}`.`content_uid`";

					$sub_where = array();
					foreach($value as $item_key=>$item){
						$item_value = esc_sql($item['value']);
						$item_compare = esc_sql($item['compare']);
						$item_type = esc_sql($item['type']);
						$item_name = esc_sql($item['name']);

						$search_compare = '';

						switch($item_compare){
							case 'equal': $search_compare = '='; break;
							case 'greater': $search_compare = '>='; break;
							case 'less': $search_compare = '<='; break;
							case 'between': $search_compare = 'BETWEEN'; break;
							case 'is_not_null': $search_compare = 'IS NOT NULL'; break;
							default: $search_compare = '='; break;
						}

						if($item_type == 'number'){
							$search_value = $item_value;
						}
						else{
							$search_value = "'{$item_value}'";
						}

						$sub_where[] = "(`{$key}`.`option_key`='{$item_name}' AND `{$key}`.`option_value` {$search_compare} {$search_value})";
					}
					$target_where[] = sprintf('(%s)', implode(' OR ', $sub_where));
				}
				if($target_where){
					$where[] = implode(' AND ', $target_where);
				}
			}
			
			$select = implode(', ', $select);
			$from = implode(' ', $from);
			$where = implode(' AND ', $where);
			$orderby = "`distance` ASC";
			$offset = ($pageid-1)*$rpp;
			
			$results = $wpdb->get_results("SELECT {$select} FROM {$from} WHERE {$where} GROUP BY content.uid ORDER BY {$orderby} LIMIT 100"); // {$offset},{$rpp}
			$total = $wpdb->get_var("SELECT COUNT(*) AS `total` FROM `{$wpdb->prefix}kboard_board_content` WHERE board_id IN ($board_id,$source_id)");
			
			$index = 0;

			foreach($results as $count=>$row){
				$url = new KBUrl(wp_get_referer());

				$content = new KBContent();
				$content->initWithUID($row->uid);

				$sigungu = $content->option->region_name2 ? $content->option->region_name2 : 'sigungu';
				$sigungu_code = $content->option->region_code2 ? $content->option->region_code2 : 'sigungu_code';

				$login=trim((string)$content->option->user_login);
                if (!$login) $login=get_userdata($content->member_uid)->user_login??'';
                $reservation=$busy[strtolower($login)]??[];
                $full=$reservation && !\PSCORE\free_subjects(\PSCORE\Pairing::subjects((array)$content->option->subject_name),$reservation);
                if (!$full && !empty($reservation['slots'])) {
                    $weekly=[];
                    foreach (['member_week','member_lesson_start','member_lesson_end'] as $key) {
                        if ($content->option->$key!=='' && $content->option->$key!==null) $weekly[$key]=array_values((array)$content->option->$key);
                    }
                    $full=\PSCORE\fully_booked($login,$weekly,$reservation);
                }
                $status = ($content->option->status || $full) ? 'success' : 'wait';

				$additional_list['list']["{$sigungu_code}_{$status}"][$count]['uid'] = $content->uid;
				$additional_list['list']["{$sigungu_code}_{$status}"][$count]['title'] = $content->title;
				$additional_list['list']["{$sigungu_code}_{$status}"][$count]['lat'] = $content->option->map_location_lat;
				$additional_list['list']["{$sigungu_code}_{$status}"][$count]['lng'] = $content->option->map_location_lng;
				$additional_list['list']["{$sigungu_code}_{$status}"][$count]['status'] = $status;
				$additional_list['list']["{$sigungu_code}_{$status}"][$count]['option'] = ['region_name2'=>$content->option->region_name2];
				$additional_list['list']["{$sigungu_code}_{$status}"]['color'] = $status==='success' ? '#5a7cdd' : 'white';

				if($board->meta->view_iframe){
					$additional_list['list']["{$sigungu_code}_{$status}"][$count]['urls'] = $url->set('uid', $content->uid)->set('mod', 'document')->set('kboard_id', $content->board_id)->set('view_iframe', '1')->toString();
				}
				else{
					$additional_list['list']["{$sigungu_code}_{$status}"][$count]['urls'] = $url->getDocumentURLWithUID($content->uid);
				}

				ob_start();
				include 'list1.php';
				$template = ob_get_clean();
				$template = preg_replace('/(\>)\s*(\<)/m', '$1$2', $template);

				if($status == 'wait'){
					$index++;
					$additional_list['list']["{$sigungu_code}_{$status}"][$count]['template'] = $template;
				}
			}

			$additional_list['total_all'] = $total;
			$additional_list['total'] = $index;
			$additional_list['paging'] = kboard_first_real_estate_admin_pagination($pageid, $additional_list['total'], $rpp);

			if($additional_list['total'] > $rpp){
				$additional_list['page'] = ceil($additional_list['total'] / $rpp);
			}
			else{
				$additional_list['page'] = 1;
			}
			$additional_list['pageid'] = $pageid;
			
			wp_send_json($additional_list);
		}
	}
}

if(!function_exists('kboard_first_real_estate_admin_get_distance')){
	function kboard_first_real_estate_admin_get_distance($map_center_lat, $map_center_lng, $south_east_lat, $south_east_lng){
		$theta = $map_center_lng - $south_east_lng;
		$distance = sin(deg2rad($map_center_lat)) * sin(deg2rad($south_east_lat)) +  cos(deg2rad($map_center_lat)) * cos(deg2rad($south_east_lat)) * cos(deg2rad($theta));
		$distance = acos($distance);
		$distance = rad2deg($distance);
		$killometer = $distance * 60 * 1.1515 * 1.609344 * 0.7;
		
		return $killometer;
	}
}

if(!function_exists('kboard_first_real_estate_admin_pagination')){
	function kboard_first_real_estate_admin_pagination($current_page, $total, $limit){
		$sliding_size = 10;
		$total_page = ceil($total/$limit);
		$paging = '';
		$i = 0;

		if($current_page > $sliding_size){
			$i = ($current_page-1) - (($current_page-1) % $sliding_size);
		}

		$offset = $i + $sliding_size;

		for($i; $i<$offset && $i<$total_page; $i++){
			$page_name = $i + 1;
			if($current_page != $page_name){
				$paging .= "<li><a data-pageid=\"{$page_name}\">{$page_name}</a></li>";
			}
			else{
				$paging .= "<li class=\"active\"><a data-pageid=\"{$page_name}\">{$page_name}</a></li>";
			}
		}

		$next_page = $current_page + 1;
		$prev_page = $current_page - 1;

		if($current_page == '1'){
			$prev_page = '1';
		}

		if($current_page == $total_page){
			$next_page = $total_page;
		}

		$paging = "<li><a data-pageid=\"{$prev_page}\"><i class=\"fas fa-chevron-left\"></i></a></li>{$paging}";
		$paging .= "<li><a data-pageid=\"{$next_page}\"><i class=\"fas fa-chevron-right\"></i></a></li>";
		return $total?$paging:'<li class="active"><a>1</a></li>';
	}
}

if(!function_exists('kboard_first_real_estate_admin_default_location')){
	function kboard_first_real_estate_admin_default_location($board=''){
		$default_location = '37.530391533467366, 126.98207408191591';
		return apply_filters('kboard_first_real_estate_admin_default_location', $default_location, $board);
	}
}

if(!function_exists('kboard_first_real_estate_admin_default_zoom')){
	function kboard_first_real_estate_admin_default_zoom($board='', $kboard_mod=''){
		if($kboard_mod == 'list'){
			$default_zoom = '10';
		}
		else{
			$default_zoom = '19';
		}

		return apply_filters('kboard_first_real_estate_admin_default_zoom', $default_zoom, $board);
	}
}

if(!function_exists('kboard_first_real_estate_admin_extends_setting')){
	add_filter('kboard_'.$first_real_estate_skin_dir_name.'_extends_setting', 'kboard_first_real_estate_admin_extends_setting', 10, 3);
	function kboard_first_real_estate_admin_extends_setting($html, $meta, $board_id){
		echo '<table class="form-table"><tbody>';
		echo '<tr valign="top">';
		echo '<th scope="row">' . esc_html(edu_kboard_label('지도 및 주소 검색')) . '</th><td>';
		echo '<p>' . esc_html(edu_kboard_label('Leaflet, OpenStreetMap 및 Nominatim을 사용하며 Google API 키는 필요하지 않습니다.')) . '</p>';
		echo '<p class="description">' . esc_html(edu_kboard_label('주소 검색은 사용자가 직접 검색할 때만 실행되며 결과는 한 달 동안 캐시됩니다.')) . '</p>';
		echo '</td></tr>';

		echo '</tbody></table>';

		return $html;
	}
}

if(!function_exists('kboard_first_real_estate_admin_extends_setting_update')){
	add_filter('kboard_'.$first_real_estate_skin_dir_name.'_extends_setting_update', 'kboard_first_real_estate_admin_extends_setting_update', 10, 2);
	function kboard_first_real_estate_admin_extends_setting_update($board_meta, $board_id){
		// No external map API key is required.
	}
}

if(!function_exists('kboard_first_real_estate_admin_get_media_list')){
	function kboard_first_real_estate_admin_get_media_list($content_uid){
		$media = new KBContentMedia();
		$media->content_uid = $content_uid;
		$media_list = $media->getList();
		return $media_list;
	}
}

if(!function_exists('kboard_first_real_estate_admin_skin_field')){
	add_filter('kboard_skin_fields', 'kboard_first_real_estate_admin_skin_field', 10, 2);
	function kboard_first_real_estate_admin_skin_field($fields, $board){
		if($board->skin == 'first-real-estate-admin'){
			if(isset($fields['media'])){
				$fields['media']['description'] = '※ KBoard 미디어 추가로 업로드한 이미지는 본문 슬라이더에 표시됩니다.';
			}

			$fields['subject_name'] = array(
				'field_type' => 'checkbox',
				'field_label' => '과목',
				'field_name' => '과목',
				'class' => 'kboard-attr-subject-name',
				'meta_key' => 'subject_name',
				'row' => array(
					'subject_none'=>array('label'=>'무관', 'text'=>'무관', 'class'=>'subject_none'),
					'subject_english'=>array('label'=>'영어', 'text'=>'영어', 'class'=>'subject_english main'),
					'subject_speaking'=>array('label'=>'회화', 'text'=>'영어(회화)', 'class'=>'subject_speaking english'),
					'subject_vocabulary'=>array('label'=>'문법', 'text'=>'영어(문법)', 'class'=>'subject_vocabulary english'),
					'subject_read'=>array('label'=>'읽기', 'text'=>'영어(읽기)', 'class'=>'subject_read english'),
					'subject_write'=>array('label'=>'쓰기', 'text'=>'영어(쓰기)', 'class'=>'subject_write english'),
					'subject_toeic'=>array('label'=>'토익', 'text'=>'영어(토익)', 'class'=>'subject_toefl english'),
					'subject_toefl'=>array('label'=>'토플', 'text'=>'영어(토플)', 'class'=>'subject_toefl english'),
					'subject_science'=>array('label'=>'과학', 'text'=>'과학', 'class'=>'subject_science'),
					'subject_discuss'=>array('label'=>'논술', 'text'=>'논술', 'class'=>'subject_discuss'),
					'subject_computer'=>array('label'=>'컴퓨터', 'text'=>'컴퓨터', 'class'=>'subject_computer'),
					'subject_math'=>array('label'=>'수학', 'text'=>'수학', 'class'=>'subject_math'),
					'subject_language'=>array('label'=>'국어', 'text'=>'국어', 'class'=>'subject_language'),
					'subject_chinese'=>array('label'=>'중국어', 'text'=>'중국어', 'class'=>'subject_chinese'),
					'subject_etc'=>array('label'=>'기타', 'text'=>'기타', 'class'=>'subject_etc')
				),
				'default_value' => '',
				'permission' => '',
				'roles' => array(),
				'description' => '',
				'required' => '',
				'show_document' => '1',
				'close_button' => 'yes'
			);

			if(!isset($fields['region_name1'])){
				$fields['region_name1'] = array(
					'field_type' => 'region_name1',
					'field_label' => '지역',
					'field_name' => '지역',
					'class' => 'kboard-attr-room-type kboard-attr-row-half',
					'meta_key' => 'region_name1',
					'row' => array(
						0=>array('label'=>'무관'),
						1=>array('label'=>'서울'),
					),
					'default_value' => '',
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}

// 			if(!isset($fields['member_week'])){
				$fields['member_week'] = array(
					'field_type' => 'checkbox',
					'field_label' => '과외가능요일',
					'field_name' => '과외가능요일',
					'class' => 'kboard-attr-room-type',
					'meta_key' => 'member_week',
					'row' => array(
						0=>array('label'=>'무관'),
						1=>array('label'=>'월요일'),
						2=>array('label'=>'화요일'),
						3=>array('label'=>'수요일'),
						4=>array('label'=>'목요일'),
						5=>array('label'=>'금요일'),
						6=>array('label'=>'토요일'),
						7=>array('label'=>'일요일')
					),
					'default_value' => '',
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
// 			}

			if(!isset($fields['member_lesson_start'])){
				$fields['member_lesson_start'] = array(
					'field_type' => 'member_lesson_start',
					'field_label' => '과외가능시간',
					'field_name' => '과외가능시간',
					'class' => 'kboard-attr-room-type kboard-attr-row-half',
					'meta_key' => 'member_lesson_start',
					'row' => array(),
					'default_value' => '',
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}

			if(!isset($fields['member_student_teacher_age'])){
				$fields['member_student_teacher_age'] = array(
					'field_type' => 'select',
					'field_label' => '희망대상나이',
					'field_name' => '희망대상나이',
					'class' => 'kboard-attr-room-type kboard-attr-row-half',
					'meta_key' => 'member_student_teacher_age',
					'row' => array(
						0=>array('label'=>'무관'),
						1=>array('label'=>'20대초반'),
						2=>array('label'=>'20대중반'),
						3=>array('label'=>'20대후반'),
						4=>array('label'=>'30대초반'),
						5=>array('label'=>'30대중반'),
						6=>array('label'=>'30대후반'),
						7=>array('label'=>'40대초반'),
						8=>array('label'=>'40대중반'),
						9=>array('label'=>'40대후반'),
						10=>array('label'=>'본인보다 적은나이'),
						11=>array('label'=>'본인보다 많은나이'),
					),
					'default_value' => '',
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}

			if(!isset($fields['member_teacher_student_sex'])){
				$fields['member_teacher_student_sex'] = array(
					'field_type' => 'select',
					'field_label' => '희망대상성별',
					'field_name' => '희망대상성별',
					'class' => 'kboard-attr-room-type kboard-attr-row-half',
					'meta_key' => 'member_teacher_student_sex',
					'row' => array(
						0=>array('label'=>'무관'),
						1=>array('label'=>'남'),
						2=>array('label'=>'여')
					),
					'default_value' => '',
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}

// 			if(!isset($fields['member_nation'])){
				$fields['member_nation'] = array(
					'field_type' => 'member_nation',
					'field_label' => '국적',
					'field_name' => '국적',
					'class' => 'kboard-attr-room-type kboard-attr-row-half',
					'meta_key' => 'member_nation',
					'row' => array(
						'무관'=>array('label'=>'무관'),
						'Uinted States of America'=>array('label'=>'미국'),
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
					),
					'default_value' => '',
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
// 			}

			if(!isset($fields['address'])){
				$fields['address'] = array(
					'field_type' => 'address',
					'field_label' => '주소',
					'field_name' => '주소',
					'class' => 'kboard-attr-address',
					'hidden' => '',
					'meta_key' => 'address',
					'permission' => '',
					'roles' => array(),
					'default_value' => '',
					'placeholder' => '',
					'required' => '',
					'show_document' => '1',
					'description' => '',
					'close_button' => 'yes'
				);
			}

			if(!isset($fields['map_location_lat'])){
				$fields['map_location_lat'] = array(
					'field_type' => 'text',
					'field_label' => '지도 좌표(위도)',
					'field_name' => '지도 좌표(위도)',
					'class' => 'kboard-attr-map-location-lat kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'map_location_lat',
					'permission' => '',
					'roles' => array(),
					'default_value' => '',
					'placeholder' => '(예제) 37.497913',
					'required' => '1',
					'show_document' => '',
					'description' => '',
					'close_button' => 'yes'
				);
			}

			if(!isset($fields['map_location_lng'])){
				$fields['map_location_lng'] = array(
					'field_type' => 'text',
					'field_label' => '지도 좌표(경도)',
					'field_name' => '지도 좌표(경도)',
					'class' => 'kboard-attr-map-location-lng kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'map_location_lng',
					'permission' => '',
					'roles' => array(),
					'default_value' => '',
					'placeholder' => '(예제) 127.027574',
					'required' => '1',
					'show_document' => '',
					'description' => '',
					'close_button' => 'yes'
				);
			}

			if(!isset($fields['status'])){
				$fields['status'] = array(
					'field_type' => 'checkbox',
					'field_label' => '상태',
					'field_name' => '상태',
					'class' => 'kboard-attr-room-type kboard-attr-row-half',
					'meta_key' => 'status',
					'row' => array(
						0=>array('label'=>'매칭완료')
					),
					'default_value' => '',
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}

			unset($fields['option']);
		}

		return $fields;
	}
}

if(!function_exists('kboard_first_real_estate_admin_get_template_field_html')){
	add_filter('kboard_get_template_field_html', 'kboard_first_real_estate_admin_get_template_field_html', 10, 4);
	function kboard_first_real_estate_admin_get_template_field_html($field_html, $field, $content, $board){
		if($board->skin == 'first-real-estate-admin'){
			$meta_key = (isset($field['meta_key']) && $field['meta_key']) ? $field['meta_key'] : '';
			$field_name = (isset($field['field_name']) && $field['field_name']) ? $field['field_name'] : $board->fields()->getFieldLabel($field);
			$required = (isset($field['required']) && $field['required']) ? 'required' : '';
			$default_value = (isset($field['default_value']) && $field['default_value']) ? $field['default_value'] : '';

			$skin = KBoardSkin::getInstance();
			$skin_dir = $skin->dir($board->skin);

			$fields = $board->fields();

			if(file_exists($skin_dir . "/editor-field-{$field['field_type']}.php")){
				ob_start();

				include $skin_dir . "/editor-field-{$field['field_type']}.php";

				$field_html = ob_get_clean();
			}
		}
		return $field_html;
	}
}

if(!function_exists('kboard_first_real_estate_admin_before_name_of_brokerage')){
	add_action('kboard_skin_field_before_name_of_brokerage', 'kboard_first_real_estate_admin_before_name_of_brokerage', 10, 3);
	function kboard_first_real_estate_admin_before_name_of_brokerage($field, $content, $board){
		if($board->skin == 'first-real-estate-admin'){
			ob_start();
			?>
			<h4 class="kboard-attr-wrap-title">공인중개업소</h4>
			<div class="kboard-attr-row">
				<div class="attr-value">
					<p class="description">※ 본문 페이지에서 <i class="fas fa-phone"></i> 연락처 보기 버튼 클릭 시 표시됩니다.</p>
				</div>
			</div>
			<?php
			echo ob_get_clean();
		}
	}
}

if(!function_exists('kboard_first_real_estate_admin_before_writer')){
	add_action('kboard_skin_field_before_writer', 'kboard_first_real_estate_admin_before_writer', 10, 3);
	function kboard_first_real_estate_admin_before_writer($field, $content, $board){
		if($board->skin == 'first-real-estate-admin'){
			ob_start();
			?>
			<h4 class="kboard-attr-wrap-title">개인직거래</h4>
			<div class="kboard-attr-row">
				<div class="attr-value">
					<p class="description">※ 본문 페이지에서 <i class="fas fa-phone"></i> 연락처 보기 버튼 클릭 시 표시됩니다.</p>
				</div>
			</div>
			<?php
			echo ob_get_clean();
		}
	}
}

if(!function_exists('kboard_first_real_estate_admin_before_room_type')){
	add_action('kboard_skin_field_before_room_type', 'kboard_first_real_estate_admin_before_room_type', 10, 3);
	function kboard_first_real_estate_admin_before_room_type($field, $content, $board){
		if($board->skin == 'first-real-estate-admin'){
			ob_start();
			?>
			<h4 class="kboard-attr-wrap-title">방 정보</h4>
			<?php
			echo ob_get_clean();
		}
	}
}

if(!function_exists('kboard_first_real_estate_admin_before_contract')){
	add_action('kboard_skin_field_before_contract', 'kboard_first_real_estate_admin_before_contract', 10, 3);
	function kboard_first_real_estate_admin_before_contract($field, $content, $board){
		if($board->skin == 'first-real-estate-admin'){
			ob_start();
			?>
			<h4 class="kboard-attr-wrap-title">거래 정보</h4>
			<?php
			echo ob_get_clean();
		}
	}
}

if(!function_exists('kboard_first_real_estate_admin_before_heating_type')){
	add_action('kboard_skin_field_before_heating_type', 'kboard_first_real_estate_admin_before_heating_type', 10, 3);
	function kboard_first_real_estate_admin_before_heating_type($field, $content, $board){
		if($board->skin == 'first-real-estate-admin'){
			ob_start();
			?>
			<h4 class="kboard-attr-wrap-title">시설 정보</h4>
			<?php
			echo ob_get_clean();
		}
	}
}

if(!function_exists('kboard_first_real_estate_admin_before_address')){
	add_action('kboard_skin_field_before_address', 'kboard_first_real_estate_admin_before_address', 10, 3);
	function kboard_first_real_estate_admin_before_address($field, $content, $board){
		if($board->skin == 'first-real-estate-admin'){
			ob_start();
			?>
			<h4 class="kboard-attr-wrap-title">위치 정보</h4>
			<?php
			echo ob_get_clean();
		}
	}
}

if(!function_exists('kboard_first_real_estate_admin_after_map_location_lng')){
	add_action('kboard_skin_field_after_map_location_lng', 'kboard_first_real_estate_admin_after_map_location_lng', 10, 3);
	function kboard_first_real_estate_admin_after_map_location_lng($field, $content, $board){
		if($board->skin == 'first-real-estate-admin'){
			ob_start();
			?>
			<div class="kboard-attr-row">
				<div class="attr-value">
					<div id="kboard-first-real-estate-admin-canvas" class="kboard-editor-map"></div>
					<div class="description">※ 지도 클릭 시 좌표가 자동으로 입력되며 위치는 일부 오차가 발생할 수 있습니다.</div>
				</div>
			</div>
			<?php
			echo ob_get_clean();
		}
	}
}

if(!function_exists('kboard_first_real_estate_admin_document_add_option_value_field_html')){
	add_filter('kboard_document_add_option_value_field_html', 'kboard_first_real_estate_admin_document_add_option_value_field_html', 10, 4);
	function kboard_first_real_estate_admin_document_add_option_value_field_html($value_html, $field, $content, $board){
		if($board->skin == 'first-real-estate-admin'){
			$meta_key = (isset($field['meta_key'])&&$field['meta_key']) ? esc_attr($field['meta_key']) : '';
			$field_name = (isset($field['field_name'])&&$field['field_name']) ? esc_html($field['field_name']) : '';
			$option_value = is_array($content->option->{$meta_key}) ? esc_html(implode(', ', $content->option->{$meta_key})) : esc_html($content->option->{$meta_key});

			if(in_array($meta_key, array('name_of_brokerage', 'ceo_name', 'representative_number', 'assistant_name', 'assistant_number', 'writer', 'personal_phone_number'))){
				$value_html = '';
			}
			else if($field['field_type'] == 'floor_number'){
				$floor = $content->option->floor_type ? $content->option->floor_type : $content->option->floor_number . '층';
				$value_html = sprintf('<div class="kboard-document-add-option meta-key-%s"><div class="option-name">%s</div><div class="option-value">%s</div></div>', $meta_key, $field_name, $floor);
			}
			else if($field['field_type'] == 'whole_floor'){
				$value_html = sprintf('<div class="kboard-document-add-option meta-key-%s"><div class="option-name">%s</div><div class="option-value">%s층</div></div>', $meta_key, $field_name, $option_value);
			}
			else if($field['field_type'] == 'square_measure'){
				$value_html = sprintf('<div class="kboard-document-add-option meta-key-%s"><div class="option-name">%s</div><div class="option-value">%s%s%s</div></div>', $meta_key, $field_name, $option_value,'m<sup>2</sup>', ' ('.esc_html($content->option->{$field['meta_key'].'1'}).'P)');
			}
			else if($field['field_type'] == 'price'){
				$contract = $content->option->contract;
				$value_html = sprintf('<div class="kboard-document-add-option meta-key-%s"><div class="option-name">%s</div><div class="option-value">%s</div></div>', $meta_key, $field_name, kboard_first_real_estate_admin_number_to_won($contract, $content));
			}
			else if($field['meta_key'] == 'representative_number' || $field['meta_key'] == 'personal_phone_number'){
				$value_html = sprintf('<div class="kboard-document-add-option meta-key-%s"><div class="option-name">%s</div><div class="option-value"><a href="tel:%s">%s</a></div></div>', $meta_key, $field_name, $meta_key, esc_html($content->option->{$field['meta_key']}));
			}
			else if($field['field_type'] == 'administration_cost'){
				$value_html = sprintf('<div class="kboard-document-add-option meta-key-%s"><div class="option-name">%s</div><div class="option-value">%s만원</div></div>', $meta_key, $field_name, $option_value);
			}
			else if($field['field_type'] == 'loan'){
				$value_html = sprintf('<div class="kboard-document-add-option meta-key-%s"><div class="option-name">%s</div><div class="option-value">%s</div></div>', $meta_key, $field_name, kboard_first_real_estate_admin_number_to_won('융자금', $content));
			}
			else{
				$value_html = sprintf('<div class="kboard-document-add-option meta-key-%s"><div class="option-name">%s</div><div class="option-value">%s</div></div>', $meta_key, $field_name, $option_value);
			}
		}

		return $value_html;
	}
}

if(!function_exists('kboard_first_real_estate_admin_price_color')){
	function kboard_first_real_estate_admin_price_color($price_type, $content, $board){
		switch($price_type){
			case '월세': $price_type = 'monthly-rent'; break;
			case '전세': $price_type = 'key-money-deposit'; break;
			case '매매': $price_type = 'trade'; break;
			default: $price_type = ''; break;
		}

		return $price_type;
	}
}

if(!function_exists('kboard_first_real_estate_admin_number_to_won')){
	function kboard_first_real_estate_admin_number_to_won($contract, $content){
		if($contract == '매매'){
			$price = $content->option->selling_price;
		}
		else if($contract == '융자금'){
			$price = $content->option->loan;
		}
		else{
			$price = $content->option->price;
		}

		$to_won = $price;
		$price_length = strlen($price);

		if($price_length > 4){
			$hundred_million = substr($price, 0, -4);
			$ten_thounsand_won = substr($price,-4);

			$to_won = $hundred_million . '억';
			if($ten_thounsand_won != '0000'){
				$ten_thounsand_won = ltrim($ten_thounsand_won, '0');
				$to_won .= $ten_thounsand_won;
			}
		}

		if($contract == '월세' || $contract == '단기임대'){
			$to_won = $to_won . '/' . esc_html($content->option->monthly_price);
		}

		return $to_won;
	}
}

if(!function_exists('kboard_first_real_estate_admin_remote_json')){
	/**
	 * Retrieve and decode JSON without treating WP_Error as an array.
	 */
	function kboard_first_real_estate_admin_remote_json($url){
		$response = wp_remote_get($url);
		if(is_wp_error($response)){
			return null;
		}

		$response_code = wp_remote_retrieve_response_code($response);
		if($response_code < 200 || $response_code >= 300){
			return null;
		}

		$body = wp_remote_retrieve_body($response);
		if($body === ''){
			return null;
		}

		$data = json_decode($body);
		return json_last_error() === JSON_ERROR_NONE ? $data : null;
	}
}

if(!function_exists('kboard_first_real_estate_admin_sido')){
	function kboard_first_real_estate_admin_sido(){
		if(isset($_SESSION['kboard_first_real_estate_admin_sido'])&&$_SESSION['kboard_first_real_estate_admin_sido']){
			return $_SESSION['kboard_first_real_estate_admin_sido'];
		}
		
		$sido = array();
		$body = kboard_first_real_estate_admin_remote_json('http://openapi.nsdi.go.kr/nsdi/eios/service/rest/AdmService/admCodeList.json?authkey=REDACTED');
		if(isset($body->admVOList->admVOList) && is_array($body->admVOList->admVOList)){
			$sido = $body->admVOList->admVOList;
			$_SESSION['kboard_first_real_estate_admin_sido'] = $sido;
		}
		
		return $sido;
	}
}

if(!function_exists('kboard_first_real_estate_admin_sigoon')){
	add_action('wp_ajax_kboard_first_real_estate_admin_sigoon', 'kboard_first_real_estate_admin_sigoon');
	add_action('wp_ajax_nopriv_kboard_first_real_estate_admin_sigoon', 'kboard_first_real_estate_admin_sigoon');
	function kboard_first_real_estate_admin_sigoon($sido_code='', $mod='list'){
		$sigoon = array();
		if(defined('DOING_AJAX') && DOING_AJAX){
			check_ajax_referer('kboard_ajax_security', 'security');
			
			$sido_code = isset($_POST['sido_code'])&&$_POST['sido_code'] ? sanitize_text_field($_POST['sido_code']) : '';
			$mod = isset($_POST['mod'])&&$_POST['mod'] ? sanitize_text_field($_POST['mod']) : '';
			
			$result = array('result' => 'fail', 'message' => '시도 코드가 올바르지 않습니다.');
			if($sido_code){
				$body = kboard_first_real_estate_admin_remote_json("http://openapi.nsdi.go.kr/nsdi/eios/service/rest/AdmService/admSiList.json?authkey=REDACTED&admCode={$sido_code}");

				if(isset($body->admVOList->admVOList)){
					$sigoon = $body->admVOList->admVOList;
				}
				
				$html = '';
				ob_start();
				?>
				<option value="">시군구 선택</option>
				<?php
				foreach($sigoon as $item){
				?>
					<option value="<?php echo esc_attr($item->lowestAdmCodeNm)?>" data-code="<?php echo esc_attr($item->admCode)?>"><?php echo esc_html($item->lowestAdmCodeNm)?></option>
				<?php
				}
	
				$html = ob_get_clean();
	
				$result = array('result' => 'success', 'html' => $html);
				wp_send_json($result);
			}
		}
		else{
			if($sido_code){
				$body = kboard_first_real_estate_admin_remote_json("http://openapi.nsdi.go.kr/nsdi/eios/service/rest/AdmService/admSiList.json?authkey=REDACTED&admCode={$sido_code}");

				if(isset($body->admVOList->admVOList)){
					$sigoon = $body->admVOList->admVOList;
				}
				
				return $sigoon;
			}

			return $sigoon;
		}

		return $sigoon;
	}
}

if(!function_exists('kboard_first_real_estate_admin_sigoon2')){
	function kboard_first_real_estate_admin_sigoon2($sido_code){
		$sigoon = array();

		if($sido_code){
			$body = kboard_first_real_estate_admin_remote_json("http://openapi.nsdi.go.kr/nsdi/eios/service/rest/AdmService/admSiList.json?authkey=REDACTED&admCode={$sido_code}");

			if(isset($body->admVOList->admVOList)){
				$sigoon = $body->admVOList->admVOList;
			}
		}

		return $sigoon;
	}
}

if(!function_exists('kboard_first_real_estate_admin_dong')){
	add_action('wp_ajax_kboard_first_real_estate_admin_dong', 'kboard_first_real_estate_admin_dong');
	add_action('wp_ajax_nopriv_kboard_first_real_estate_admin_dong', 'kboard_first_real_estate_admin_dong');
	function kboard_first_real_estate_admin_dong($dong_code=''){
		$dong = array();
		if(defined('DOING_AJAX') && DOING_AJAX){
			check_ajax_referer('kboard_ajax_security', 'security');
			
			$dong_code = isset($_POST['dong_code'])&&$_POST['dong_code'] ? sanitize_text_field($_POST['dong_code']) : '';
			$mod = isset($_POST['mod'])&&$_POST['mod'] ? sanitize_text_field($_POST['mod']) : '';
			
			$result = array('result' => 'fail', 'message' => '동 코드가 올바르지 않습니다.');
			if($dong_code){
				$body = kboard_first_real_estate_admin_remote_json("http://openapi.nsdi.go.kr/nsdi/eios/service/rest/AdmService/admDongList.json?authkey=REDACTED&admCode={$dong_code}");

				if(isset($body->admVOList->admVOList)){
					$dong = $body->admVOList->admVOList;
					if($dong_code == '11620'){ // 서울 관악구에 청림동 추가한다.
						$cheongnim = new stdClass();
						$cheongnim->admCodeNm = '서울특별시 관악구 청림동';
						$cheongnim->lowestAdmCodeNm = '청림동';
						$cheongnim->admCode = 'cheongnim';
						
						$dong[] = $cheongnim;
					}
				}
				
				$html = '';
				ob_start();
				?>
				<option value="">읍면동 선택</option>
				<?php
				foreach($dong as $item){
				?>
				<option value="<?php echo esc_attr($item->lowestAdmCodeNm)?>" data-code="<?php echo esc_attr($item->admCode)?>"><?php echo esc_html($item->lowestAdmCodeNm)?></option>
				<?php
				}
				$html = ob_get_clean();
	
				$result = array('result' => 'success', 'html' => $html);
				wp_send_json($result);
			}
		}
		else if($dong_code){
			$body = kboard_first_real_estate_admin_remote_json("http://openapi.nsdi.go.kr/nsdi/eios/service/rest/AdmService/admDongList.json?authkey=REDACTED&admCode={$dong_code}");

			if(isset($body->admVOList->admVOList)){
				$dong = $body->admVOList->admVOList;
				if($dong_code == '11620'){ // 서울 관악구에 청림동 추가한다.
					$cheongnim = new stdClass();
					$cheongnim->admCodeNm = '서울특별시 관악구 청림동';
					$cheongnim->lowestAdmCodeNm = '청림동';
					$cheongnim->admCode = 'cheongnim';
					
					$dong[] = $cheongnim;
				}
			}
			
			return $dong;
		}

		return $dong;
	}
}

if(!function_exists('kboard_first_real_estate_admin_dong2')){
	function kboard_first_real_estate_admin_dong2($sigoon_code){
		$dong = array();

		if($sigoon_code){
			$body = kboard_first_real_estate_admin_remote_json("http://openapi.nsdi.go.kr/nsdi/eios/service/rest/AdmService/admDongList.json?authkey=REDACTED&admCode={$sigoon_code}");
			$dong = array();

			if(isset($body->admVOList->admVOList)){
				$dong = $body->admVOList->admVOList;
				if($sigoon_code == '11620'){ // 서울 관악구에 청림동 추가한다.
					$cheongnim = new stdClass();
					$cheongnim->admCodeNm = '서울특별시 관악구 청림동';
					$cheongnim->lowestAdmCodeNm = '청림동';
					$cheongnim->admCode = 'cheongnim';
					
					$dong[] = $cheongnim;
				}
			}
		}

		return $dong;
	}
}

if(!function_exists('kboard_first_real_estate_admin_sido_summary')){
	function kboard_first_real_estate_admin_sido_summary($sido){
		$length =  mb_strlen($sido, 'utf-8' );
		if($length == '4'){
			$sido = iconv_substr($sido, 0, 1, 'utf-8') . iconv_substr($sido, 2, 1, 'utf-8');
		}
		else{
			$sido = iconv_substr($sido, 0, 2, 'utf-8');
		}
		return $sido;
	}
}

if(!function_exists('kboard_first_real_estate_admin_get_subject_name')){
	function kboard_first_real_estate_admin_get_subject_name($value){
		if(is_array($value)){
			$value = $value[0];
		}

		if(in_array($value, array('회화', '문법', '읽기', '쓰기', '토익', '토플'))){
			$value = "영어({$value})";
		}
		return $value;
	}
}

if(!function_exists('kboard_first_real_estate_admin_subject_name_tooltip')){
	function kboard_first_real_estate_admin_subject_name_tooltip($value){
		if(is_array($value)){
			array_shift($value); // 0번째 인덱스 삭제 - 초기 표시되는 항목 삭제
			$text = array();
			foreach($value as $subject_name){
				$text[] = kboard_first_real_estate_admin_get_subject_name($subject_name);
			}
			$value = implode(', ', $text);
			return $value;
		}

		return '';
	}
}

if(!function_exists('kboard_first_real_estate_admin_subject_name_count')){
	function kboard_first_real_estate_admin_subject_name_count($value){
		if(is_array($value)){
			array_shift($value);
			$value = count($value);
			return $value;
		}

		return '';
	}
}

if(!function_exists('kboard_first_real_estate_admin_wp_footer')){
	add_action('wp_footer', 'kboard_first_real_estate_admin_wp_footer', 999);
	function kboard_first_real_estate_admin_wp_footer(){
		if(is_front_page()){
			/*
			 * 메인 페이지 검색
			 */
			?>
			<script>
			jQuery(document).ready(function(){
				var text = jQuery('.fusion-tabs.fusion-tabs-1 .nav-tabs .active h4.fusion-tab-heading').eq(0).text();
				if(text == '선생님 찾기'){
					jQuery('.search-wrap input[name="page_id"]').val('9');
				}
				else{
					jQuery('.search-wrap input[name="page_id"]').val('129');
				}

				jQuery('#wrapper .fusion-tabs.fusion-tabs-1.clean .nav-tabs li a.tab-link').on('click', function(){
					var text = jQuery(this).children().text();

					if(text == '선생님 찾기'){
						jQuery('.search-wrap input[name="page_id"]').val('9');
					}
					else{
						jQuery('.search-wrap input[name="page_id"]').val('129');
					}
				});

			});
			</script>
			<?php
		}
		else if(is_page(134) && !function_exists('PSCORE\\public_ids')){
			/*
			 * 신청하기 폼에 데이터 입력하기
			 */

			$content_uid = isset($_GET['content_uid']) ? sanitize_text_field($_GET['content_uid']) : '';
			$user = wp_get_current_user();
			$data = array();

			$content = new KBContent();
			$content->initWithUID($content_uid);
			?>
			<script>
			<?php if($user->ID):?>
			var user_login = '<?php echo esc_js($user->user_login)?>';
			var user_display_name = '<?php echo esc_js($user->display_name)?>';
			var user_gender = '<?php echo esc_js($user->member_sex)?>';
			var user_location = '<?php echo esc_js($user->region_name1)?>';
			var user_phone = '<?php echo esc_js($user->billing_phone)?>';

			if(user_display_name){
				jQuery('input[name="user"]', 'form.wpcf7-form').val(user_login);
			}
			if(user_gender){
				jQuery('input[name="sex"]', 'form.wpcf7-form').val(user_gender);
			}
			if(user_location){
				jQuery('input[name="location"]', 'form.wpcf7-form').val(user_location);
			}
			if(user_phone){
				jQuery('input[name="phone1"]', 'form.wpcf7-form').val(user_phone);
			}
			<?php endif?>

			<?php if($content->uid):?>
			<?php
			$user_id = $content->member_uid;
			$content_user = get_userdata($user_id);
			?>
			var content_member_login = '<?php echo esc_js($content->option->user_login)?>';
			var content_member_display = '<?php echo esc_js($content_user->display_name)?>';
			var content_subject_name = '<?php echo is_array($content->option->subject_name) ? esc_js(implode(', ', $content->option->subject_name)) : esc_js($content->option->subject_name)?>';
			var content_region_name = '<?php echo esc_js("{$content->option->region_name1} {$content->option->region_name2} {$content->option->region_name3}")?>';
			var content_member_teacher_student_sex = '<?php echo esc_js($content->option->member_teacher_student_sex)?>';
			var content_member_student_teacher_age = '<?php echo esc_js($content->option->member_student_teacher_age)?>';
			var content_member_week = '<?php echo is_array($content->option->member_week) ? esc_js(implode(', ', $content->option->member_week)) : esc_js($content->option->member_week)?>';
			var content_member_lesson_start = '<?php echo esc_js($content->option->member_lesson_start)?>';
			var content_member_lesson_end = '<?php echo esc_js($content->option->member_lesson_end)?>';
			var content_member_lesson_nego = '<?php echo esc_js($content->option->member_lesson_nego)?>';
			var content_member_user_tel = '<?php echo esc_js($content->option->user_tel)?>';

			if(content_member_display){
				jQuery('input[name="user2"]', 'form.wpcf7-form').val(content_member_login);
			}
			if(content_subject_name){
				jQuery('input[name="subject"]', 'form.wpcf7-form').val(content_subject_name);
			}
			if(content_region_name){
				jQuery('input[name="location2"]', 'form.wpcf7-form').val(content_region_name);
			}
			if(content_member_teacher_student_sex){
				jQuery('input[name="sex2"]', 'form.wpcf7-form').val(content_member_teacher_student_sex);
			}
			if(content_member_student_teacher_age){
				jQuery('input[name="age"]', 'form.wpcf7-form').val(content_member_student_teacher_age);
			}
			if(content_member_week){
				jQuery('input[name="days"]', 'form.wpcf7-form').val(content_member_week);
			}
			if(content_member_lesson_start){
				jQuery('select[name="hour1"]', 'form.wpcf7-form').val(content_member_lesson_start).prop('selected', true);
			}
			if(content_member_lesson_end){
				jQuery('select[name="hour2"]', 'form.wpcf7-form').val(content_member_lesson_end).prop('selected', true);
			}
			if(content_member_lesson_nego){
				jQuery('input[name="nego[]"]', 'form.wpcf7-form').val(content_member_lesson_nego).prop('checked', true);
			}
			if(content_member_user_tel){
				jQuery('input[name="phone"]', 'form.wpcf7-form').val(content_member_user_tel);
			}
			<?php endif?>
			</script>
			<?php
		}
	}
}

if(!function_exists('kboard_first_real_estate_admin_keyword')){
	function kboard_first_real_estate_admin_keyword(){
		$keyword = isset($_GET['keyword']) ? sanitize_text_field($_GET['keyword']) : '';
		return $keyword;
	}
}
/*
add_shortcode('kboard_first_real_estate_admin_main_search', 'kboard_first_real_estate_admin_main_search');
function kboard_first_real_estate_admin_main_search($atts){
// 	$page_id = get_the_ID();
	$html = '';

	ob_start();
	?>
	<div class="latest">
		<div class="search-title">
		전체검색
		</div>
		<form class="whole-search">
			<div class="search-wrap">
				<input type="hidden" name="page_id" value="">
				<input type="text" name="keyword" autocomplete="off" class="search-input" placeholder="예) 서울 중구 태평로2가">
				<button class="submit-btn">검색하기</button>
			</div>
		</form>
	</div>
	<?php
	$html = ob_get_clean();

	return $html;
}
*/

if(!function_exists('pscore_kboard_allowed_board_id')){
	add_filter('kboard_allowed_board_id', 'pscore_kboard_allowed_board_id', 10, 2);
	function pscore_kboard_allowed_board_id($allowed_board_id, $board_id){
		$teacher_board = array('1', '10');
		$student_board = array('6', '11');
		
		if(in_array($allowed_board_id, $teacher_board)){
			$allowed_board_id = $teacher_board;
		}
		if(in_array($allowed_board_id, $student_board)){
			$allowed_board_id = $student_board;
		}
		
		return $allowed_board_id;
	}
}
// 영어 체크 시 회화, 문법, 읽기, 쓰기, 토익, 토플도 검색한다.
if(!function_exists('pscore_kboard_list_search_option')){
	add_filter('kboard_list_search_option', 'pscore_kboard_list_search_option', 10, 1);
	function pscore_kboard_list_search_option($search_option){
		if(isset($search_option['subject_name']['value']) && in_array('영어', $search_option['subject_name']['value'])){
			$search_option['subject_name']['value'][] = '회화';
			$search_option['subject_name']['value'][] = '문법';
			$search_option['subject_name']['value'][] = '읽기';
			$search_option['subject_name']['value'][] = '쓰기';
			$search_option['subject_name']['value'][] = '토익';
			$search_option['subject_name']['value'][] = '토플';
		}
		
		return $search_option;
	}
}

if(!function_exists('pscore_kboard_list_select')){
	add_filter('kboard_list_select', 'pscore_kboard_list_select', 10, 3);
	function pscore_kboard_list_select($select, $board_id, $content_list){
		global $wpdb;
		
		if(in_array($board_id, array('10', '11'))){
			$select = "DISTINCT (`{$wpdb->prefix}kboard_board_content`.`uid`), `{$wpdb->prefix}kboard_board_content`.*";
		}
		return $select;
	}
}

if(!function_exists('pscore_kboard_list_select_count')){
	add_filter('kboard_list_select_count', 'pscore_kboard_list_select_count', 10, 3);
	function pscore_kboard_list_select_count($count, $board_id, $content_list){
		global $wpdb;
		
		if(in_array($board_id, array('10', '11'))){
			$count = "COUNT(DISTINCT(`{$wpdb->prefix}kboard_board_content`.`uid`))";
		}
		return $count;
	}
}

// if(!function_exists('kboard_list_where_2020_04_14')){
// 	add_filter('kboard_list_where', 'kboard_list_where_2020_04_14', 10, 3);
// 	function kboard_list_where_2020_04_14($where, $board_id, $content_list){
// 		global $wpdb;
		
// 		$board = new KBoard($board_id);
		
// 		if($board->skin == 'first-real-estate-admin'){
// 			$where .= " GROUP BY `wp_kboard_board_content`.`uid`";
// 		}
		
// 		return $where;
// 	}
// }

if(!function_exists('pscore_kboard_skin_editor_header')){
	add_filter('kboard_skin_editor_header', 'pscore_kboard_skin_editor_header', 10, 3);
	function pscore_kboard_skin_editor_header($header, $content, $board){
		if($board->skin == 'first-real-estate-admin'){
			if($board->id == '10'){
				$header['board_id'] = sprintf('<input type="hidden" name="board_id" value="%d">', '1');
			}
			else if($board->id == '11'){
				$header['board_id'] = sprintf('<input type="hidden" name="board_id" value="%d">', '6');
			}
		}
		
		return $header;
	}
}

if(!function_exists('pscore_kboard_after_executing_url')){
	add_filter('kboard_after_executing_url', 'pscore_kboard_after_executing_url', 10, 3);
	function pscore_kboard_after_executing_url($next_page_url, $execute_uid, $board_id){
		$board = new KBoard($board_id);
		$url = new KBUrl();
		
		if($board->skin == 'first-real-estate-admin'){
			$next_page_url = $url->getBoardList();
		}
		return $next_page_url;
	}
}
