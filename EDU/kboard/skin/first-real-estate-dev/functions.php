<?php
if(!defined('ABSPATH')) exit;

if(!defined('KBOARD_FIRST_REAL_ESTATE_VERSION')){
	define('KBOARD_FIRST_REAL_ESTATE_VERSION', '3.0.0');
}

load_plugin_textdomain('kboard-first-real-estate', false, dirname(plugin_basename(__FILE__)) . '/languages');

$first_real_estate_skin_dir_name = basename(dirname(__FILE__));

wp_enqueue_style('font-awesome', 'https://use.fontawesome.com/releases/v5.5.0/css/all.css', array(), '5.5.0');

if(!function_exists('kboard_first_real_estate_geocode')){
	add_action('init', 'kboard_first_real_estate_geocode');
	function kboard_first_real_estate_geocode(){
		$board_id = isset($_REQUEST['board_id']) ? intval($_REQUEST['board_id']) : '';
		$action = isset($_REQUEST['action']) ? sanitize_text_field($_REQUEST['action']) : '';
		$address = isset($_REQUEST['address']) ? sanitize_text_field($_REQUEST['address']) : '';
		
		if($board_id && $action == 'kboard_first_real_estate_geocode' && $address){
			
			check_ajax_referer('kboard_first_real_estate_geocode', 'security');
			
			$cache_key = 'kboard_fred_geo_' . md5(strtolower(trim($address)) . '|' . get_locale());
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
					$result = array(array('lat'=>(float)$data[0]['lat'], 'lng'=>(float)$data[0]['lon'], 'display_name'=>isset($data[0]['display_name']) ? sanitize_text_field($data[0]['display_name']) : $address));
					set_transient($cache_key, $result, MONTH_IN_SECONDS);
					wp_send_json(array('result'=>'success', 'data'=>$result));
				}
			}
			wp_send_json(array('result'=>'error', 'message'=>'주소를 찾을 수 없습니다.'), 404);
		}
	}
}

if(!function_exists('kboard_first_real_estate_enqueue_leaflet')){
	function kboard_first_real_estate_enqueue_leaflet($skin_path){
		wp_enqueue_style('kboard-first-real-estate-leaflet', "{$skin_path}/vendor/leaflet/leaflet.css", array(), '1.9.4');
		wp_enqueue_style('kboard-first-real-estate-leaflet-cluster', "{$skin_path}/vendor/leaflet-markercluster/MarkerCluster.css", array('kboard-first-real-estate-leaflet'), '1.5.3');
		wp_enqueue_style('kboard-first-real-estate-leaflet-cluster-default', "{$skin_path}/vendor/leaflet-markercluster/MarkerCluster.Default.css", array('kboard-first-real-estate-leaflet-cluster'), '1.5.3');
		wp_enqueue_script('kboard-first-real-estate-leaflet', "{$skin_path}/vendor/leaflet/leaflet.js", array(), '1.9.4', true);
		wp_enqueue_script('kboard-first-real-estate-leaflet-cluster', "{$skin_path}/vendor/leaflet-markercluster/leaflet.markercluster.js", array('kboard-first-real-estate-leaflet'), '1.5.3', true);
	}
}

if(!function_exists('kboard_first_real_estate_get_gps_list')){
	add_action('init', 'kboard_first_real_estate_get_gps_list');
	function kboard_first_real_estate_get_gps_list(){
		global $wpdb;
		
		$_POST = stripslashes_deep($_POST);
		
		$board_id = isset($_POST['board_id']) ? intval($_POST['board_id']) : '';
		$lat = isset($_POST['lat']) ? floatval($_POST['lat']) : '';
		$lng = isset($_POST['lng']) ? floatval($_POST['lng']) : '';
		$action = isset($_POST['action'])?sanitize_text_field($_POST['action']):'';
		
		if($board_id && $lat && $lng && $action == 'kboard_first_real_estate_get_gps_list'){
			check_ajax_referer('kboard_first_real_estate_get_gps_list', 'security');
			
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
			
			$distance = kboard_first_real_estate_get_distance($lat, $lng, $south_east_lat, $south_east_lng);
			$distance = apply_filters('kboard_first_real_estate_distance', $distance, $board_id, $board); // 킬로미터
			
			$select[] = "`content`.`uid`, `content`.`title`, `lat`.`option_value`, `lng`.`option_value`, (6371*acos(cos(radians({$lat}))*cos(radians(`lat`.`option_value`))*cos(radians(`lng`.`option_value`)-radians({$lng}))+sin(radians({$lat}))*sin(radians(`lat`.`option_value`)))) AS `distance`";
			
			$from[] = "`{$wpdb->prefix}kboard_board_content` AS `content`";
			$from[] = "LEFT JOIN `{$wpdb->prefix}kboard_board_option` AS `lat` ON `content`.`uid`=`lat`.`content_uid`";
			$from[] = "LEFT JOIN `{$wpdb->prefix}kboard_board_option` AS `lng` ON `content`.`uid`=`lng`.`content_uid`";
			
			$where[] = "`board_id`='{$board_id}'";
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
			
			$results = $wpdb->get_results("SELECT {$select} FROM {$from} WHERE {$where} ORDER BY {$orderby}");
			$total = $wpdb->get_var("SELECT COUNT(*) AS `total`, {$select} FROM {$from} WHERE {$where} ORDER BY {$orderby}");
			$count = '0';
			
			foreach($results as $index=>$row){
				$url = new KBUrl(wp_get_referer());
				
				$content = new KBContent();
				$content->initWithUID($row->uid);
				
				$additional_list['list'][$count]['uid'] = $content->uid;
				$additional_list['list'][$count]['title'] = $content->title;
				$additional_list['list'][$count]['lat'] = $content->option->map_location_lat;
				$additional_list['list'][$count]['lng'] = $content->option->map_location_lng;
				$additional_list['list'][$count]['option'] = $content->option->toArray();
				
				if($board->meta->view_iframe){
					$additional_list['list'][$count]['urls'] = $url->set('uid', $content->uid)->set('mod', 'document')->set('kboard_id', $content->board_id)->set('view_iframe', '1')->toString();
				}
				else{
					$additional_list['list'][$count]['urls'] = $url->getDocumentURLWithUID($content->uid);
				}
				
				ob_start();
				include 'list1.php';
				$template = ob_get_clean();
				$template = preg_replace('/(\>)\s*(\<)/m', '$1$2', $template);
				
				$additional_list['list'][$count]['template'] = $template;
				$count++;
			}
			$additional_list['total'] = $total;
			$additional_list['paging'] = kboard_first_real_estate_pagination($pageid, $total, $rpp);
			
			wp_send_json($additional_list);
		}
	}
}

function kboard_first_real_estate_get_distance($map_center_lat, $map_center_lng, $south_east_lat, $south_east_lng){
	$theta = $map_center_lng - $south_east_lng;
	$distance = sin(deg2rad($map_center_lat)) * sin(deg2rad($south_east_lat)) +  cos(deg2rad($map_center_lat)) * cos(deg2rad($south_east_lat)) * cos(deg2rad($theta));
	$distance = acos($distance);
	$distance = rad2deg($distance);
	$killometer = $distance * 60 * 1.1515 * 1.609344;
	return $killometer;
}

if(!function_exists('kboard_first_real_estate_pagination')){
	function kboard_first_real_estate_pagination($current_page, $total, $limit){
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

if(!function_exists('kboard_first_real_estate_default_location')){
	function kboard_first_real_estate_default_location($board=''){
		$default_location = '37.566535, 126.9779692';
		return apply_filters('kboard_first_real_estate_default_location', $default_location, $board);
	}
}

if(!function_exists('kboard_first_real_estate_default_zoom')){
	function kboard_first_real_estate_default_zoom($board='', $kboard_mod=''){
		if($kboard_mod == 'list'){
			$default_zoom = '13';
		}
		else{
			$default_zoom = '19';
		}
		
		return apply_filters('kboard_first_real_estate_default_zoom', $default_zoom, $board);
	}
}

if(!function_exists('kboard_first_real_estate_extends_setting')){
	add_filter('kboard_'.$first_real_estate_skin_dir_name.'_extends_setting', 'kboard_first_real_estate_extends_setting', 10, 3);
	function kboard_first_real_estate_extends_setting($html, $meta, $board_id){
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

if(!function_exists('kboard_first_real_estate_extends_setting_update')){
	add_filter('kboard_'.$first_real_estate_skin_dir_name.'_extends_setting_update', 'kboard_first_real_estate_extends_setting_update', 10, 2);
	function kboard_first_real_estate_extends_setting_update($board_meta, $board_id){
		// No external map API key is required.
	}
}

if(!function_exists('kboard_first_real_estate_get_media_list')){
	function kboard_first_real_estate_get_media_list($content_uid){
		$media = new KBContentMedia();
		$media->content_uid = $content_uid;
		$media_list = $media->getList();
		return $media_list;
	}
}

if(!function_exists('kboard_first_real_estate_skin_field')){
	add_filter('kboard_skin_fields', 'kboard_first_real_estate_skin_field', 10, 2);
	function kboard_first_real_estate_skin_field($fields, $board){
		if($board->skin == 'first-real-estate'){
			if(isset($fields['media'])){
				$fields['media']['description'] = '※ KBoard 미디어 추가로 업로드한 이미지는 본문 슬라이더에 표시됩니다.';
			}
			
			if(!isset($fields['name_of_brokerage'])){
				$fields['name_of_brokerage'] = array(
					'field_type' => 'text',
					'field_label' => '공인중개업소명',
					'field_name' => '공인중개업소명',
					'class' => 'kboard-attr-name-of-brokerage kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'name_of_brokerage',
					'permission' => '',
					'roles' => array(),
					'default_value' => '',
					'placeholder' => '(예제) 서울공인중개사사무소',
					'required' => '',
					'show_document' => '',
					'description' => '',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['ceo_name'])){
				$fields['ceo_name'] = array(
					'field_type' => 'text',
					'field_label' => '공인중개업소 대표자명',
					'field_name' => '공인중개업소 대표자명',
					'class' => 'kboard-attr-ceo-name kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'ceo_name',
					'permission' => '',
					'roles' => array(),
					'default_value' => '',
					'placeholder' => '(예제) 홍길동',
					'required' => '',
					'show_document' => '1',
					'description' => '',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['representative_number'])){
				$fields['representative_number'] = array(
					'field_type' => 'text',
					'field_label' => '공인중개업소 연락처',
					'field_name' => '공인중개업소 연락처',
					'class' => 'kboard-attr-representative-number kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'representative_number',
					'permission' => '',
					'roles' => array(),
					'default_value' => '',
					'placeholder' => '(예제) 070-0000-0000',
					'required' => '',
					'show_document' => '1',
					'description' => '',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['assistant_name'])){
				$fields['assistant_name'] = array(
					'field_type' => 'text',
					'field_label' => '담당자',
					'field_name' => '담당자',
					'class' => 'kboard-attr-assistant-name kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'assistant_name',
					'permission' => '',
					'roles' => array(),
					'default_value' => '',
					'placeholder' => '(예제) 홍길동',
					'required' => '',
					'show_document' => '1',
					'description' => '',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['assistant_number'])){
				$fields['assistant_number'] = array(
					'field_type' => 'text',
					'field_label' => '담당자 연락처',
					'field_name' => '담당자 연락처',
					'class' => 'kboard-attr-assistant-number kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'assistant_number',
					'permission' => '',
					'roles' => array(),
					'default_value' => '',
					'placeholder' => '(예제) 070-0000-0000',
					'required' => '',
					'show_document' => '1',
					'description' => '',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['writer'])){
				$fields['writer'] = array(
					'field_type' => 'text',
					'field_label' => '등록인',
					'field_name' => '등록인',
					'class' => 'kboard-attr-writer kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'writer',
					'permission' => '',
					'roles' => array(),
					'default_value' => '',
					'placeholder' => '(예제) 홍길동',
					'required' => '',
					'show_document' => '1',
					'description' => '',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['personal_phone_number'])){
				$fields['personal_phone_number'] = array(
					'field_type' => 'text',
					'field_label' => '개인 직거래 연락처',
					'field_name' => '개인 직거래 연락처',
					'class' => 'kboard-attr-personal-phone-number kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'personal_phone_number',
					'permission' => '',
					'roles' => array(),
					'default_value' => '',
					'placeholder' => '(예제) 02-0000-0000',
					'required' => '',
					'show_document' => '1',
					'description' => '',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['room_type'])){
				$fields['room_type'] = array(
					'field_type' => 'select',
					'field_label' => '건물형태',
					'field_name' => '건물형태',
					'class' => 'kboard-attr-room-type kboard-attr-row-half',
					'meta_key' => 'room_type',
					'row' => array(
						'villa'=>array('label'=>'빌라'),
						'single_housing'=>array('label'=>'단독주택'),
						'multiplex_housing'=>array('label'=>'다가구주택'),
						'efficiency_apartment'=>array('label'=>'오피스텔'),
						'apartment'=>array('label'=>'아파트'),
						'shopping'=>array('label'=>'상가'),
						'office_house'=>array('label'=>'사무실')
					),
					'default_value' => '',
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '1',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['rooms'])){
				$fields['rooms'] = array(
					'field_type' => 'select',
					'field_label' => '방 개수',
					'field_name' => '방 개수',
					'class' => 'kboard-attr-rooms kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'rooms',
					'permission' => '',
					'roles' => array(),
					'row' => array(
						'1'=>array('label'=>'1개'),
						'2'=>array('label'=>'2개'),
						'3'=>array('label'=>'3개'),
						'4'=>array('label'=>'4개'),
						'5'=>array('label'=>'5개'),
						'6'=>array('label'=>'6개'),
						'7'=>array('label'=>'7개'),
						'8'=>array('label'=>'8개'),
						'9'=>array('label'=>'9개'),
						'10'=>array('label'=>'10개')
					),
					'default_value' => '',
					'required' => '',
					'show_document' => '1',
					'description' => '',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['bathroom'])){
				$fields['bathroom'] = array(
					'field_type' => 'select',
					'field_label' => '욕실 개수',
					'field_name' => '욕실 개수',
					'class' => 'kboard-attr-bathroom kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'bathroom',
					'permission' => '',
					'roles' => array(),
					'row' => array(
						'1'=>array('label'=>'1개'),
						'2'=>array('label'=>'2개'),
						'3'=>array('label'=>'3개'),
						'4'=>array('label'=>'4개'),
						'5'=>array('label'=>'5개'),
					),
					'default_value' => '',
					'required' => '',
					'show_document' => '1',
					'description' => '',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['floor_number'])){
				$fields['floor_number'] = array(
					'field_type' => 'floor_number',
					'field_label' => '해당층',
					'field_name' => '해당층',
					'class' => 'kboard-attr-floor-number kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'floor_number',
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
			
			if(!isset($fields['whole_floor'])){
				$fields['whole_floor'] = array(
					'field_type' => 'whole_floor',
					'field_label' => '전체층',
					'field_name' => '전체층',
					'class' => 'kboard-attr-whole-floor kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'whole_floor',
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
			
			if(!isset($fields['supply_area'])){
				$fields['supply_area'] = array(
					'field_type' => 'square_measure',
					'field_label' => '공급면적',
					'field_name' => '공급면적',
					'class' => 'kboard-attr-supply-area kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'supply_area',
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
			
			if(!isset($fields['dedicated_area'])){
				$fields['dedicated_area'] = array(
					'field_type' => 'square_measure',
					'field_label' => '전용면적',
					'field_name' => '전용면적',
					'class' => 'kboard-attr-dedicated-area kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'dedicated_area',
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
			
			if(!isset($fields['direction'])){
				$fields['direction'] = array(
					'field_type' => 'radio',
					'field_label' => '방향',
					'field_name' => '방향',
					'class' => 'kboard-attr-direction',
					'meta_key' => 'direction',
					'row' => array(
						'east'=>array('label'=>'동'),
						'west'=>array('label'=>'서'),
						'south'=>array('label'=>'남'),
						'north'=>array('label'=>'북'),
						'southeast'=>array('label'=>'남동'),
						'southwest'=>array('label'=>'남서'),
						'northwest'=>array('label'=>'북서'),
						'northeast'=>array('label'=>'북동')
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
			
			if(!isset($fields['living_room'])){
				$fields['living_room'] = array(
					'field_type' => 'radio',
					'field_label' => '거실',
					'field_name' => '거실',
					'class' => 'kboard-attr-living-room',
					'meta_key' => 'living_room',
					'row' => array(
						'open'=>array('label'=>'오픈형'),
						'separation'=>array('label'=>'분리형')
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
			
			if(!isset($fields['front'])){
				$fields['front'] = array(
					'field_type' => 'radio',
					'field_label' => '현관',
					'field_name' => '현관',
					'class' => 'kboard-attr-front',
					'meta_key' => 'front',
					'row' => array(
						'stairs'=>array('label'=>'계단식'),
						'hallway'=>array('label'=>'복도식'),
						'complex'=>array('label'=>'복합식')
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
			
			if(!isset($fields['moveable_date'])){
				$fields['moveable_date'] = array(
					'field_type' => 'moveable_date',
					'field_label' => '입주가능일',
					'field_name' => '입주가능일',
					'class' => 'kboard-attr-moveable-date kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'moveable_date',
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
			
			if(!isset($fields['complete_date'])){
				$fields['complete_date'] = array(
					'field_type' => 'complete_date',
					'field_label' => '준공년월',
					'field_name' => '준공년월',
					'class' => 'kboard-attr-complete-date kboard-attr-row-half',
					'hidden' => '',
					'meta_key' => 'complete_date',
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
			
			if(!isset($fields['contract'])){
				$fields['contract'] = array(
					'field_type' => 'radio',
					'field_label' => '계약형태',
					'field_name' => '계약형태',
					'class' => 'kboard-attr-contract',
					'meta_key' => 'contract',
					'row' => array(
						'key_money_deposit' => array('label'=>'전세'),
						'monthly_rent' => array('label'=>'월세'),
						'trade' => array('label'=>'매매'),
						'short_term' => array('label'=>'단기임대')
					),
					'default_value' => 'key_money_deposit',
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '1',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['price'])){
				$fields['price'] = array(
					'field_type' => 'price',
					'field_label' => '가격정보',
					'field_name' => '가격정보',
					'class' => 'kboard-attr-price',
					'hidden' => '',
					'meta_key' => 'price',
					'permission' => '',
					'roles' => array(),
					'default_value' => '',
					'placeholder' => '',
					'required' => '1',
					'show_document' => '1',
					'description' => '',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['administration_cost'])){
				$fields['administration_cost'] = array(
					'field_type' => 'administration_cost',
					'field_label' => '관리비',
					'field_name' => '관리비',
					'class' => 'kboard-attr-administration-cost',
					'hidden' => '',
					'meta_key' => 'administration_cost',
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
			
			if(!isset($fields['management_expenses_included'])){
				$fields['management_expenses_included'] = array(
					'field_type' => 'checkbox',
					'field_label' => '관리비포함항목',
					'field_name' => '관리비포함항목',
					'class' => 'kboard-attr-management-expenses-included',
					'meta_key' => 'management_expenses_included',
					'row' => array(
						'electricity'=>array('label'=>'전기'),
						'gas'=>array('label'=>'가스'),
						'tap_water'=>array('label'=>'수도'),
						'internet'=>array('label'=>'인터넷'),
						'tv'=>array('label'=>'TV'),
						'cleaning'=>array('label'=>'청소'),
						'etc'=>array('label'=>'기타')
					),
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['loan'])){
				$fields['loan'] = array(
					'field_type' => 'loan',
					'field_label' => '융자금',
					'field_name' => '융자금',
					'class' => 'kboard-attr-loan',
					'hidden' => '',
					'meta_key' => 'loan',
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
			
			if(!isset($fields['heating_type'])){
				$fields['heating_type'] = array(
					'field_type' => 'checkbox',
					'field_label' => '난방방식',
					'field_name' => '난방방식',
					'class' => 'kboard-attr-heating-type',
					'meta_key' => 'heating_type',
					'row' => array(
						'district'=>array('label'=>'지역난방'),
						'central'=>array('label'=>'중앙난방'),
						'individual'=>array('label'=>'개별난방')
					),
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['cooling_facility'])){
				$fields['cooling_facility'] = array(
					'field_type' => 'checkbox',
					'field_label' => '냉방시설',
					'field_name' => '냉방시설',
					'class' => 'kboard-attr-cooling-facility',
					'meta_key' => 'cooling_facility',
					'row' => array(
						'wallrest'=>array('label'=>'벽걸이에어컨'),
						'stand'=>array('label'=>'스텐드에어컨'),
						'ceiling'=>array('label'=>'천장에어컨')
					),
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['living_facilities'])){
				$fields['living_facilities'] = array(
					'field_type' => 'checkbox',
					'field_label' => '생활시설',
					'field_name' => '생활시설',
					'class' => 'kboard-attr-living-facilities',
					'meta_key' => 'living_facilities',
					'row' => array(
						'bed'=>array('label'=>'침대'),
						'desk'=>array('label'=>'책상'),
						'walk_in_closet'=>array('label'=>'옷장'),
						'built_in_closet'=>array('label'=>'붙박이장'),
						'table'=>array('label'=>'식탁'),
						'sofa'=>array('label'=>'소파'),
						'shoe_rack'=>array('label'=>'신발장'),
						'refrigerator'=>array('label'=>'냉장고'),
						'washing_machine'=>array('label'=>'세탁기'),
						'dryer'=>array('label'=>'건조기'),
						'shower_booth'=>array('label'=>'샤워부스'),
						'bathtub'=>array('label'=>'욕조'),
						'vide'=>array('label'=>'비데'),
						'sink'=>array('label'=>'싱크대'),
						'dishwasher'=>array('label'=>'식기세척기'),
						'gas_cooker'=>array('label'=>'가스레인지'),
						'induction'=>array('label'=>'인덕션레인지'),
						'microwave'=>array('label'=>'전자레인지'),
						'gas_oven'=>array('label'=>'가스오븐')
					),
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['security_facility'])){
				$fields['security_facility'] = array(
					'field_type' => 'checkbox',
					'field_label' => '보안시설',
					'field_name' => '보안시설',
					'class' => 'kboard-attr-security-facility',
					'meta_key' => 'security_facility',
					'row' => array(
						'self_defense'=>array('label'=>'자체경비원'),
						'video_phone'=>array('label'=>'비디오폰'),
						'intercom'=>array('label'=>'인터폰'),
						'door_lock'=>array('label'=>'전자도어락'),
						'card'=>array('label'=>'카드키'),
						'cctv'=>array('label'=>'CCTV'),
						'private_security'=>array('label'=>'사설경비'),
						'front_door_security'=>array('label'=>'현관보안'),
						'security_window'=>array('label'=>'방범창')
					),
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['other_facilities'])){
				$fields['other_facilities'] = array(
					'field_type' => 'checkbox',
					'field_label' => '기타시설',
					'field_name' => '기타시설',
					'class' => 'kboard-attr-other-facilities',
					'meta_key' => 'other_facilities',
					'row' => array(
						'fire_alarm'=>array('label'=>'화재경보기'),
						'veranda'=>array('label'=>'배란다'),
						'terrace'=>array('label'=>'테라스'),
						'garden'=>array('label'=>'마당')
					),
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}
			
			if(!isset($fields['additional_options'])){
				$fields['additional_options'] = array(
					'field_type' => 'checkbox',
					'field_label' => '추가옵션',
					'field_name' => '추가옵션',
					'class' => 'kboard-attr-additional-options',
					'meta_key' => 'additional_options',
					'row' => array(
						'build'=>array('label'=>'신축'),
						'full_option'=>array('label'=>'풀옵션'),
						'main_street'=>array('label'=>'큰길가'),
						'parking_available'=>array('label'=>'주차가능'),
						'no_parking'=>array('label'=>'주차불가'),
						'elevator'=>array('label'=>'엘리베이터'),
						'a_pet_animal'=>array('label'=>'반려동물'),
						'a_loan_on_loan'=>array('label'=>'전세자금대출')
					),
					'permission' => '',
					'roles' => array(),
					'description' => '',
					'required' => '',
					'show_document' => '1',
					'close_button' => 'yes'
				);
			}
			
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
					'field_label' => '지도 표시 좌표(위도)',
					'field_name' => '지도 표시 좌표(위도)',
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
					'field_label' => '지도 표시 좌표(경도)',
					'field_name' => '지도 표시 좌표(경도)',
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
			
			unset($fields['option']);
		}
		
		return $fields;
	}
}

if(!function_exists('kboard_first_real_estate_get_template_field_html')){
	add_filter('kboard_get_template_field_html', 'kboard_first_real_estate_get_template_field_html', 10, 4);
	function kboard_first_real_estate_get_template_field_html($field_html, $field, $content, $board){
		if($board->skin == 'first-real-estate'){
			$meta_key = (isset($field['meta_key']) && $field['meta_key']) ? $field['meta_key'] : '';
			$field_name = (isset($field['field_name']) && $field['field_name']) ? $field['field_name'] : $board->fields()->getFieldLabel($field);
			$required = (isset($field['required']) && $field['required']) ? 'required' : '';
			$default_value = (isset($field['default_value']) && $field['default_value']) ? $field['default_value'] : '';
			
			if($field['field_type'] == 'address'){
				ob_start();
				?>
				<div class="kboard-attr-row <?php echo esc_attr($field['class'])?> <?php echo esc_attr($required)?>">
					<label class="attr-name" for="kboard_option_address"><span class="field-name"><?php echo esc_html($field_name)?></span></label>
					<div class="attr-value">
						<input type="text" id="kboard_option_address" class="<?php echo esc_attr($required)?>" name="kboard_option_address" value="<?php echo esc_attr($content->option->address)?>" onclick="kboard_first_real_estate_postcode_address_search()" readonly>
						<button type="button" class="kboard-first-real-estate-button-small" onclick="kboard_first_real_estate_postcode_address_search()"><i class="fas fa-search"></i> 주소 검색</button>
						<div class="description">※ 주소 검색으로 소재지 입력 시 본문 연락처에 표시되며 지도 표시 좌표가 자동으로 입력됩니다.</div>
					</div>
				</div>
				<?php
				$field_html = ob_get_clean();
			}
			
			if($field['field_type'] == 'square_measure'){
				ob_start();
				?>
				<div class="kboard-attr-row <?php echo esc_attr($field['class'])?> <?php echo esc_attr($required)?>">
					<label class="attr-name" for="kboard_option_<?php echo esc_attr($field['meta_key'])?>"><span class="field-name"><?php echo esc_html($field_name)?></span></label>
					<div class="attr-value">
						<div class="attr-field-half">
							<input type="number" id="kboard_option_<?php echo esc_attr($field['meta_key'])?>" class="<?php echo esc_attr($required)?>" name="kboard_option_<?php echo esc_attr($field['meta_key'])?>" step="any" onkeyup="kboard_first_real_estate_auto_fill_pyeong(event, '<?php echo esc_attr($field['meta_key'])?>')" value="<?php echo esc_attr($content->option->{$field['meta_key']})?>" min="0">m<sup>2</sup>
						</div>
						<div class="attr-field-half">
							<input type="number" id="kboard_option_<?php echo esc_attr($field['meta_key'])?>1" name="kboard_option_<?php echo esc_attr($field['meta_key'])?>1" step="any" onkeyup="kboard_first_real_estate_auto_fill_square_meter(event, '<?php echo esc_attr($field['meta_key'])?>')" value="<?php echo esc_attr($content->option->{$field['meta_key'].'1'})?>" min="0">평
						</div>
					</div>
				</div>
				<?php
				$field_html = ob_get_clean();
			}
			
			if($field['field_type'] == 'floor_number'){
				ob_start();
				?>
				<div class="kboard-attr-row <?php echo esc_attr($field['class'])?> <?php echo esc_attr($required)?>">
					<label class="attr-name" for="kboard_option_floor_number"><span class="field-name"><?php echo esc_html($field_name)?></span></label>
					<div class="attr-value">
						<div class="attr-field-half">
							<input type="number" id="kboard_option_floor_number" class="<?php echo esc_attr($required)?>" name="kboard_option_floor_number" value="<?php echo esc_attr($content->option->floor_number)?>" min="0" style="<?php if($content->option->floor_type):?>display: none;<?php endif?>">
						</div>
						<div class="attr-field-half">
							<select name="kboard_option_floor_type" onchange="kboard_first_real_estate_hide_field(this)">
								<option value="">직접입력</option>
								<option value="반지층"<?php if($content->option->floor_type == '반지층'):?> selected<?php endif?>>반지층</option>
								<option value="옥탑방"<?php if($content->option->floor_type == '옥탑방'):?> selected<?php endif?>>옥탑방</option>
							</select>
						</div>	
					</div>
				</div>
				<?php
				$field_html = ob_get_clean();
			}
			
			if($field['field_type'] == 'moveable_date'){
				ob_start();
				?>
				<div class="kboard-attr-row <?php echo esc_attr($field['class'])?> <?php echo esc_attr($required)?>">
					<label class="attr-name" for="kboard_option_moveable_date"><span class="field-name"><?php echo esc_html($field_name)?></span></label>
					<div class="attr-value">
						<input type="text" id="kboard_option_moveable_date" name="kboard_option_moveable_date" class="datepicker" value="<?php echo esc_attr($content->option->moveable_date)?>" readonly>
						<label><input type="radio" name="kboard_option_moveable_date" value="즉시입주">즉시입주</label>
						<label><input type="radio" name="kboard_option_moveable_date" value="협의가능">협의가능</label>
						<label class="attr-reset-button" style="cursor:pointer" onclick="kboard_radio_reset(this)">초기화</label>
					</div>
				</div>
				<?php
				$field_html = ob_get_clean();
			}
			
			if($field['field_type'] == 'complete_date'){
				ob_start();
				?>
				<div class="kboard-attr-row <?php echo esc_attr($field['class'])?> <?php echo esc_attr($required)?>">
					<label class="attr-name" for="kboard_option_complete_date"><span class="field-name"><?php echo esc_html($field_name)?></span></label>
					<div class="attr-value">
						<input type="text" id="kboard_option_complete_date" name="kboard_option_complete_date" class="datepicker" value="<?php echo esc_attr($content->option->complete_date)?>" readonly>
						<label class="attr-reset-button" style="cursor:pointer" onclick="kboard_radio_reset(this)">초기화</label>
					</div>
				</div>
				<?php
				$field_html = ob_get_clean();
			}
			
			if($field['field_type'] == 'price'){
				ob_start();
				?>
				<div class="kboard-attr-row <?php echo esc_attr($field['class'])?> <?php echo esc_attr($required)?>">
					<label class="attr-name" for="kboard_option_price"><span class="field-name"><?php echo esc_html($field_name)?></span> <span class="attr-required-text">*</span></label>
					<div class="attr-value">
						<div class="attr-field-half deposit-price">
							<label class="kboard-price-type" for="kboard_option_price">보증금</label>
								<input type="number" id="kboard_option_price" class="kboard-first-real-estate-price-information" name="kboard_option_price" value="<?php echo esc_attr($content->option->price)?>" min="0" max="999999">
							<div class="kboard-thousand-won">만원</div>
						</div>
						<div class="attr-field-half monthly-price">
							<label class="kboard-price-type" for="kboard_option_monthly_price">월세</label>
								<input type="number" id="kboard_option_monthly_price" class="kboard-first-real-estate-price-information" name="kboard_option_monthly_price" value="<?php echo esc_attr($content->option->monthly_price)?>" min="0" max="999999">
							<div class="kboard-thousand-won">만원</div>
						</div>
						<div class="attr-field-half selling-price">
							<label class="kboard-price-type" for="kboard_option_selling_price">매매가</label>
								<input type="number" id="kboard_option_selling_price" class="kboard-first-real-estate-price-information" name="kboard_option_selling_price" value="<?php echo esc_attr($content->option->selling_price)?>" min="0" max="999999">
							<div class="kboard-thousand-won">만원</div>
						</div>
						<div class="description">※ 가격은 0~999999 사이 값으로 입력해주세요. 계약형태가 전세일 경우에는 보증금 필드에 입력해주세요.</div>
					</div>
				</div>
				<?php
				$field_html = ob_get_clean();
			}
			
			if($field['field_type'] == 'administration_cost'){
				ob_start();
				?>
				<div class="kboard-attr-row <?php echo esc_attr($field['class'])?> <?php echo esc_attr($required)?>">
					<label class="attr-name" for="kboard_option_<?php echo esc_attr($meta_key)?>"><span class="field-name"><?php echo esc_html($field_name)?></span></label>
					<div class="attr-value">
						<div class="attr-field-half <?php echo esc_attr($meta_key)?>">
							<input type="number" id="kboard_option_<?php echo esc_attr($meta_key)?>" name="kboard_option_<?php echo esc_attr($meta_key)?>" value="<?php echo $content->option->{$meta_key}?esc_attr($content->option->{$meta_key}):esc_attr($default_value)?>" min="0" max="999999">
							<div class="kboard-thousand-won">만원</div>
						</div>
					</div>
				</div>
				<?php
				$field_html = ob_get_clean();
			}
			
			if($field['field_type'] == 'whole_floor'){
				ob_start();
				?>
				<div class="kboard-attr-row <?php echo esc_attr($field['class'])?> <?php echo esc_attr($required)?>">
					<label class="attr-name" for="kboard_option_whole_floor"><span class="field-name"><?php echo esc_html($field_name)?></span></label>
					<div class="attr-value">
						<input type="number" id="kboard_option_whole_floor" name="kboard_option_whole_floor" value="<?php echo $content->option->{$meta_key}?esc_attr($content->option->{$meta_key}):esc_attr($default_value)?>" min="0" max="999999">
					</div>
				</div>
				<?php
				$field_html = ob_get_clean();
			}
		}
		return $field_html;
	}
}

if(!function_exists('kboard_first_real_estate_before_name_of_brokerage')){
	add_action('kboard_skin_field_before_name_of_brokerage', 'kboard_first_real_estate_before_name_of_brokerage', 10, 3);
	function kboard_first_real_estate_before_name_of_brokerage($field, $content, $board){
		if($board->skin == 'first-real-estate'){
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

if(!function_exists('kboard_first_real_estate_before_writer')){
	add_action('kboard_skin_field_before_writer', 'kboard_first_real_estate_before_writer', 10, 3);
	function kboard_first_real_estate_before_writer($field, $content, $board){
		if($board->skin == 'first-real-estate'){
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

if(!function_exists('kboard_first_real_estate_before_room_type')){
	add_action('kboard_skin_field_before_room_type', 'kboard_first_real_estate_before_room_type', 10, 3);
	function kboard_first_real_estate_before_room_type($field, $content, $board){
		if($board->skin == 'first-real-estate'){
			ob_start();
			?>
			<h4 class="kboard-attr-wrap-title">방 정보</h4>
			<?php
			echo ob_get_clean();
		}
	}
}

if(!function_exists('kboard_first_real_estate_before_contract')){
	add_action('kboard_skin_field_before_contract', 'kboard_first_real_estate_before_contract', 10, 3);
	function kboard_first_real_estate_before_contract($field, $content, $board){
		if($board->skin == 'first-real-estate'){
			ob_start();
			?>
			<h4 class="kboard-attr-wrap-title">거래 정보</h4>
			<?php
			echo ob_get_clean();
		}
	}
}

if(!function_exists('kboard_first_real_estate_before_heating_type')){
	add_action('kboard_skin_field_before_heating_type', 'kboard_first_real_estate_before_heating_type', 10, 3);
	function kboard_first_real_estate_before_heating_type($field, $content, $board){
		if($board->skin == 'first-real-estate'){
			ob_start();
			?>
			<h4 class="kboard-attr-wrap-title">시설 정보</h4>
			<?php
			echo ob_get_clean();
		}
	}
}

if(!function_exists('kboard_first_real_estate_before_address')){
	add_action('kboard_skin_field_before_address', 'kboard_first_real_estate_before_address', 10, 3);
	function kboard_first_real_estate_before_address($field, $content, $board){
		if($board->skin == 'first-real-estate'){
			ob_start();
			?>
			<h4 class="kboard-attr-wrap-title">위치 정보</h4>
			<?php
			echo ob_get_clean();
		}
	}
}

if(!function_exists('kboard_first_real_estate_after_map_location_lng')){
	add_action('kboard_skin_field_after_map_location_lng', 'kboard_first_real_estate_after_map_location_lng', 10, 3);
	function kboard_first_real_estate_after_map_location_lng($field, $content, $board){
		if($board->skin == 'first-real-estate'){
			ob_start();
			?>
			<div class="kboard-attr-row">
				<div class="attr-value">
					<div id="kboard-first-real-estate-canvas" class="kboard-editor-map"></div>
					<div class="description">※ 지도 클릭 시 좌표가 자동으로 입력되며 위치는 일부 오차가 발생할 수 있습니다.</div>
				</div>
			</div>
			<?php
			echo ob_get_clean();
		}
	}
}

if(!function_exists('kboard_first_real_estate_document_add_option_value_field_html')){
	add_filter('kboard_document_add_option_value_field_html', 'kboard_first_real_estate_document_add_option_value_field_html', 10, 4);
	function kboard_first_real_estate_document_add_option_value_field_html($value_html, $field, $content, $board){
		if($board->skin == 'first-real-estate'){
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
				$value_html = sprintf('<div class="kboard-document-add-option meta-key-%s"><div class="option-name">%s</div><div class="option-value">%s</div></div>', $meta_key, $field_name, kboard_first_real_estate_number_to_won($contract, $content));
			}
			else if($field['meta_key'] == 'representative_number' || $field['meta_key'] == 'personal_phone_number'){
				$value_html = sprintf('<div class="kboard-document-add-option meta-key-%s"><div class="option-name">%s</div><div class="option-value"><a href="tel:%s">%s</a></div></div>', $meta_key, $field_name, $meta_key, esc_html($content->option->{$field['meta_key']}));
			}
			else if($field['field_type'] == 'administration_cost'){
				$value_html = sprintf('<div class="kboard-document-add-option meta-key-%s"><div class="option-name">%s</div><div class="option-value">%s만원</div></div>', $meta_key, $field_name, $option_value);
			}
			else if($field['field_type'] == 'loan'){
				$value_html = sprintf('<div class="kboard-document-add-option meta-key-%s"><div class="option-name">%s</div><div class="option-value">%s</div></div>', $meta_key, $field_name, kboard_first_real_estate_number_to_won('융자금', $content));
			}
			else{
				$value_html = sprintf('<div class="kboard-document-add-option meta-key-%s"><div class="option-name">%s</div><div class="option-value">%s</div></div>', $meta_key, $field_name, $option_value);
			}
		}
		
		return $value_html;
	}
}

if(!function_exists('kboard_first_real_estate_price_color')){
	function kboard_first_real_estate_price_color($price_type, $content, $board){
		switch($price_type){
			case '월세': $price_type = 'monthly-rent'; break;
			case '전세': $price_type = 'key-money-deposit'; break;
			case '매매': $price_type = 'trade'; break;
			default: $price_type = ''; break;
		}
		
		return $price_type;
	}
}

if(!function_exists('kboard_first_real_estate_number_to_won')){
	function kboard_first_real_estate_number_to_won($contract, $content){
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
