<?php
/**
 * Cosmosfarm_Members_Subscription_Order
 * @link https://www.cosmosfarm.com/
 * @copyright Copyright 2020 Cosmosfarm. All rights reserved.
 */
class Cosmosfarm_Members_Subscription_Order {
	
	var $post_type = 'cosmosfarm_order';
	var $post;
	var $post_id = 0;
	
	public function __construct($order_id=''){
		if($order_id){
			$this->init_with_id($order_id);
		}
	}
	
	public function __get($name){
		if($this->post_id && isset($this->post->{$name})){
			return $this->post->{$name};
		}
		return '';
	}
	
	public function __set($name, $value){
		if($this->post_id){
			$this->post->{$name} = $value;
		}
	}
	
	public function order_post_type(){
		return 'cosmosfarm_order';
	}
	
	public function init_with_id($post_id){
		$this->post_id = 0;
		$post_id = intval($post_id);
		if($post_id){
			$this->post = get_post($post_id);
			if($this->post && $this->post->ID){
				$this->post_id = $this->post->ID;
			}
		}
	}
	
	public function ID(){
		return intval($this->post_id);
	}
	
	public function title(){
		return $this->post_title;
	}
	
	public function content(){
		return $this->post_content;
	}
	
	public function excerpt(){
		return $this->post_excerpt ? $this->post_excerpt : $this->post_content;
	}
	
	public function name(){
		return $this->post_name;
	}
	
	public function user_id(){
		return $this->post_author;
	}
	
	public function user(){
		if($this->post_author){
			return new WP_User($this->post_author);
		}
		return new WP_User();
	}
	
	public function create($user_id, $args){
		$user_id = intval($user_id);
		$title = isset($args['title']) ? $args['title'] : '';
		$content = isset($args['content']) ? $args['content'] : '';
		$excerpt = isset($args['excerpt']) ? $args['excerpt'] : '';
		$name = isset($args['name']) ? $args['name'] : '';
		$meta_input = isset($args['meta_input']) ? $args['meta_input'] : array();
		
		$this->post_id = wp_insert_post(array(
			'post_title'     => wp_strip_all_tags($title),
			'post_content'   => $content,
			'post_excerpt'   => $excerpt,
			'post_name'      => $name,
			'post_status'    => 'publish',
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
			'post_author'    => $user_id,
			'post_type'      => $this->post_type,
			'meta_input'     => $meta_input
		));
		return $this->post_id;
	}
	
	public function update($args){
		if($this->post_id){
			$args['ID'] = $this->post_id;
			
			if(isset($args['title'])){
				$args['post_title'] = $args['title'];
			}
			
			if(isset($args['content'])){
				$args['post_content'] = $args['content'];
			}
			
			if(isset($args['excerpt'])){
				$args['post_excerpt'] = $args['excerpt'];
			}
			
			if(isset($args['name'])){
				$args['post_name'] = $args['name'];
			}
			
			wp_update_post($args);
		}
	}
	
	public function delete(){
		if($this->post_id){
			wp_delete_post($this->post_id);
		}
	}
	
	public function set_product_id($product_id){
		if($this->post_id){
			$product_id= intval($product_id);
			update_post_meta($this->post_id, 'product_id', $product_id);
		}
	}
	
	public function product_id(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'product_id', true);
			if($value){
				return intval($value);
			}
		}
		return 0;
	}
	
	public function set_sequence_id($sequence_id){
		if($this->post_id){
			update_post_meta($this->post_id, 'sequence_id', $sequence_id);
		}
	}
	
	public function sequence_id(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'sequence_id', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	public function set_price($price){
		if($this->post_id){
			$price = floatval($price);
			update_post_meta($this->post_id, 'price', $price);
		}
	}
	
	public function price(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'price', true);
			if($value){
				$price = floatval($value);
			}
			else{
				$price = 0;
			}
			return apply_filters('cosmosfarm_members_subscription_product_price', $price, $this);
		}
		return 0;
	}
	
	public function set_first_price($first_price){
		if($this->post_id){
			$first_price = floatval($first_price);
			update_post_meta($this->post_id, 'first_price', $first_price);
		}
	}
	
	public function first_price(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'first_price', true);
			if($value){
				$first_price = floatval($value);
			}
			else{
				$first_price = $this->price();
			}
			return apply_filters('cosmosfarm_members_subscription_product_first_price', $first_price, $this);
		}
		return 0;
	}
	
	/**
	 * 첫 결제 가격이 있을 경우 기본 가격 대비 할인율을 반환한다.
	 * @return int
	 */
	public function first_price_discount_rate(){
		$discount_rate = 0;
		if($this->post_id){
			if($this->first_price() && $this->first_price() != $this->price()){
				$discount_rate = round(($this->price()-$this->first_price())/$this->price()*100);
			}
		}
		return $discount_rate;
	}
	
	/**
	 * 첫 결제 가격이 있을 경우 기본 가격 대비 할인율을 반환한다.
	 * @param string $format
	 * @return string
	 */
	public function first_price_discount_rate_format($format='%d%%'){
		$discount_rate_format = '';
		if($this->post_id){
			if($this->first_price_discount_rate()){
				$discount_rate_format = sprintf($format, $this->first_price_discount_rate());
			}
		}
		return $discount_rate_format;
	}
	
	/**
	 * 정기결제 주문 상태를 [결제됨]으로 변경한다.
	 */
	public function set_status_paid(){
		if($this->post_id){
			do_action('cosmosfarm_members_subscription_order_status_update', $this, 'paid');
			update_post_meta($this->post_id, 'status', 'paid');
		}
	}
	
	/**
	 * 정기결제 주문 상태를 [취소됨]으로 변경한다.
	 */
	public function set_status_cancelled(){
		if($this->post_id){
			do_action('cosmosfarm_members_subscription_order_status_update', $this, 'cancelled');
			update_post_meta($this->post_id, 'status', 'cancelled');
		}
	}
	
	public function status(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'status', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	public function get_status(){
		return $this->status();
	}
	
	public function status_format(){
		$status_format = '';
		if($this->post_id){
			switch($this->status()){
				case 'paid': $status_format = '결제됨'; break;
				case 'cancelled': $status_format = '취소됨'; break;
			}
		}
		return apply_filters('cosmosfarm_members_status_format', $status_format, $this);
	}
	
	public function get_type(){
		if($this->post_id){
			$item_type = get_post_meta($this->post_id, 'item_type', true);
			if($item_type){
				return $item_type;
			}
		}
		return 'default';
	}
	
	public function is_paid(){
		if($this->status() == 'paid'){
			return true;
		}
		return false;
	}
	
	public function is_cancelled(){
		if($this->status() == 'cancelled'){
			return true;
		}
		return false;
	}
	
	public function set_subscription_type($subscription_type){
		if($this->post_id){
			update_post_meta($this->post_id, 'subscription_type', $subscription_type);
		}
	}
	
	public function subscription_type_format(){
		$subscription_type_format = '';
		if($this->post_id){
			switch($this->subscription_type()){
				case 'onetime': $subscription_type_format = '제한없음'; break;
				case 'daily': $subscription_type_format = '1일'; break;
				case 'weekly': $subscription_type_format = '1주일'; break;
				case '2weekly': $subscription_type_format = '2주일'; break;
				case '3weekly': $subscription_type_format = '3주일'; break;
				case '4weekly': $subscription_type_format = '4주일'; break;
				case 'monthly': $subscription_type_format = '1개월'; break;
				case '2monthly': $subscription_type_format = '2개월'; break;
				case '3monthly': $subscription_type_format = '3개월'; break;
				case '4monthly': $subscription_type_format = '4개월'; break;
				case '5monthly': $subscription_type_format = '5개월'; break;
				case '6monthly': $subscription_type_format = '6개월'; break;
				case '7monthly': $subscription_type_format = '7개월'; break;
				case '8monthly': $subscription_type_format = '8개월'; break;
				case '9monthly': $subscription_type_format = '9개월'; break;
				case '10monthly': $subscription_type_format = '10개월'; break;
				case '11monthly': $subscription_type_format = '11개월'; break;
				case '12monthly': $subscription_type_format = '1년'; break;
			}
		}
		return apply_filters('cosmosfarm_members_subscription_product_type_format', $subscription_type_format, $this);
	}
	
	public function next_subscription_datetime($ymdhis='', $format='YmdHis'){
		$datetime = '';
		if($this->post_id){
			if($ymdhis){
				$timestamp = strtotime($ymdhis);
			}
			else{
				$timestamp = current_time('timestamp');
			}
			switch($this->subscription_type()){
				case 'daily': $datetime = date($format, strtotime('+1 day', $timestamp)); break;
				case 'weekly': $datetime = date($format, strtotime('+1 week', $timestamp)); break;
				case '2weekly': $datetime = date($format, strtotime('+2 week', $timestamp)); break;
				case '3weekly': $datetime = date($format, strtotime('+3 week', $timestamp)); break;
				case '4weekly': $datetime = date($format, strtotime('+4 week', $timestamp)); break;
				case 'monthly': $datetime = date($format, strtotime('+1 month', $timestamp)); break;
				case '2monthly': $datetime = date($format, strtotime('+2 month', $timestamp)); break;
				case '3monthly': $datetime = date($format, strtotime('+3 month', $timestamp)); break;
				case '4monthly': $datetime = date($format, strtotime('+4 month', $timestamp)); break;
				case '5monthly': $datetime = date($format, strtotime('+5 month', $timestamp)); break;
				case '6monthly': $datetime = date($format, strtotime('+6 month', $timestamp)); break;
				case '7monthly': $datetime = date($format, strtotime('+7 month', $timestamp)); break;
				case '8monthly': $datetime = date($format, strtotime('+8 month', $timestamp)); break;
				case '9monthly': $datetime = date($format, strtotime('+9 month', $timestamp)); break;
				case '10monthly': $datetime = date($format, strtotime('+10 month', $timestamp)); break;
				case '11monthly': $datetime = date($format, strtotime('+11 month', $timestamp)); break;
				case '12monthly': $datetime = date($format, strtotime('+1 year', $timestamp)); break;
			}
		}
		return $datetime;
	}
	
	public function subscription_type(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'subscription_type', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	public function set_subscription_active($subscription_active){
		if($this->post_id){
			update_post_meta($this->post_id, 'subscription_active', $subscription_active);
		}
	}
	
	public function subscription_active(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'subscription_active', true);
			if($value){
				return true;
			}
		}
		return false;
	}
	
	public function set_subscription_first_free($subscription_first_free){
		if($this->post_id){
			update_post_meta($this->post_id, 'subscription_first_free', $subscription_first_free);
		}
	}
	
	public function subscription_first_free(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'subscription_first_free', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	public function subscription_first_free_format(){
		$subscription_first_free = '';
		if($this->post_id){
			switch($this->subscription_first_free()){
				case '1day': $subscription_first_free = '1일'; break;
				case '2day': $subscription_first_free = '2일'; break;
				case '3day': $subscription_first_free = '3일'; break;
				case '4day': $subscription_first_free = '4일'; break;
				case '5day': $subscription_first_free = '5일'; break;
				case '6day': $subscription_first_free = '6일'; break;
				case '7day': $subscription_first_free = '7일'; break;
				case '8day': $subscription_first_free = '8일'; break;
				case '9day': $subscription_first_free = '9일'; break;
				case '10day': $subscription_first_free = '10일'; break;
				case '11day': $subscription_first_free = '11일'; break;
				case '12day': $subscription_first_free = '12일'; break;
				case '13day': $subscription_first_free = '13일'; break;
				case '14day': $subscription_first_free = '14일'; break;
				case '15day': $subscription_first_free = '15일'; break;
				case '16day': $subscription_first_free = '16일'; break;
				case '17day': $subscription_first_free = '17일'; break;
				case '18day': $subscription_first_free = '18일'; break;
				case '19day': $subscription_first_free = '19일'; break;
				case '20day': $subscription_first_free = '20일'; break;
				case '1month': $subscription_first_free = '1개월'; break;
				case '2month': $subscription_first_free = '2개월'; break;
				case '3month': $subscription_first_free = '3개월'; break;
				default: $subscription_first_free = '무료 이용기간 없음';
			}
		}
		return apply_filters('cosmosfarm_members_subscription_first_free_format', $subscription_first_free, $this);
	}
	
	public function next_subscription_datetime_first_free($ymdhis='', $format='YmdHis'){
		$datetime = '';
		if($this->post_id){
			if($ymdhis){
				$timestamp = strtotime($ymdhis);
			}
			else{
				$timestamp = current_time('timestamp');
			}
			switch($this->subscription_first_free()){
				case '1day': $datetime = date($format, strtotime('+1 day', $timestamp)); break;
				case '2day': $datetime = date($format, strtotime('+2 day', $timestamp)); break;
				case '3day': $datetime = date($format, strtotime('+3 day', $timestamp)); break;
				case '4day': $datetime = date($format, strtotime('+4 day', $timestamp)); break;
				case '5day': $datetime = date($format, strtotime('+5 day', $timestamp)); break;
				case '6day': $datetime = date($format, strtotime('+6 day', $timestamp)); break;
				case '7day': $datetime = date($format, strtotime('+7 day', $timestamp)); break;
				case '8day': $datetime = date($format, strtotime('+8 day', $timestamp)); break;
				case '9day': $datetime = date($format, strtotime('+9 day', $timestamp)); break;
				case '10day': $datetime = date($format, strtotime('+10 day', $timestamp)); break;
				case '11day': $datetime = date($format, strtotime('+11 day', $timestamp)); break;
				case '12day': $datetime = date($format, strtotime('+12 day', $timestamp)); break;
				case '13day': $datetime = date($format, strtotime('+13 day', $timestamp)); break;
				case '14day': $datetime = date($format, strtotime('+14 day', $timestamp)); break;
				case '15day': $datetime = date($format, strtotime('+15 day', $timestamp)); break;
				case '16day': $datetime = date($format, strtotime('+16 day', $timestamp)); break;
				case '17day': $datetime = date($format, strtotime('+17 day', $timestamp)); break;
				case '18day': $datetime = date($format, strtotime('+18 day', $timestamp)); break;
				case '19day': $datetime = date($format, strtotime('+19 day', $timestamp)); break;
				case '20day': $datetime = date($format, strtotime('+20 day', $timestamp)); break;
				case '1month': $datetime = date($format, strtotime('+1 month', $timestamp)); break;
				case '2month': $datetime = date($format, strtotime('+2 month', $timestamp)); break;
				case '3month': $datetime = date($format, strtotime('+3 month', $timestamp)); break;
			}
		}
		return $datetime;
	}
	
	public function set_subscription_again_price_type($subscription_again_price_type){
		if($this->post_id){
			update_post_meta($this->post_id, 'subscription_again_price_type', $subscription_again_price_type);
		}
	}
	
	public function subscription_again_price_type(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'subscription_again_price_type', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	public function set_subscription_role($subscription_role){
		if($this->post_id){
			update_post_meta($this->post_id, 'subscription_role', $subscription_role);
		}
	}
	
	public function subscription_role(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'subscription_role', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	public function set_subscription_prev_role($subscription_prev_role){
		if($this->post_id){
			update_post_meta($this->post_id, 'subscription_prev_role', $subscription_prev_role);
		}
	}
	
	public function subscription_prev_role(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'subscription_prev_role', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	public function set_subscription_multiple_pay($subscription_multiple_pay){
		if($this->post_id){
			update_post_meta($this->post_id, 'subscription_multiple_pay', $subscription_multiple_pay);
		}
	}
	
	public function subscription_multiple_pay(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'subscription_multiple_pay', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	/**
	 * 여러번 결제 가능 유무를 확인한다.
	 * @return boolean
	 */
	public function is_subscription_multiple_pay(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'subscription_multiple_pay', true);
			if($value && !$this->subscription_role()){ // 사용자 역할(Role) 변경이 없을 경우에만 적용, 역할이 변경될 때 여러번 결제 가능하면 문제 발생
				return true;
			}
		}
		return false;
	}
	
	public function set_start_datetime($start_datetime=''){
		if($this->post_id){
			if(!$start_datetime){
				$start_datetime = date('YmdHis', current_time('timestamp'));
			}
			else{
				$start_datetime = date('YmdHis', strtotime($start_datetime));
			}
			update_post_meta($this->post_id, 'start_datetime', $start_datetime);
		}
	}
	
	public function start_datetime(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'start_datetime', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	public function set_end_datetime($end_datetime){
		if($this->post_id){
			$end_datetime = date('YmdHis', strtotime($end_datetime));
			update_post_meta($this->post_id, 'end_datetime', $end_datetime);
		}
	}
	
	public function end_datetime(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'end_datetime', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	public function set_subscription_next($subscription_next){
		if($this->post_id && in_array($subscription_next, array('success', 'wait', 'cancel', 'expiry'))){
			update_post_meta($this->post_id, 'subscription_next', $subscription_next);
		}
	}
	
	public function subscription_next(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'subscription_next', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	public function subscription_next_format(){
		$subscription_next = '';
		if($this->post_id){
			switch($this->subscription_next()){
				case 'wait': $subscription_next = '진행중'; break;
				case 'expiry': $subscription_next = '만료됨'; break;
				case 'success': $subscription_next = ''; break;
			}
		}
		return apply_filters('cosmosfarm_members_subscription_next_format', $subscription_next, $this);
	}
	
	public function set_pay_count($pay_count){
		if($this->post_id){
			$pay_count = intval($pay_count);
			update_post_meta($this->post_id, 'pay_count', $pay_count);
		}
	}
	
	public function pay_count(){
		$value = 0;
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'pay_count', true);
		}
		return intval($value);
	}
	
	public function set_pay_count_limit($pay_count_limit){
		if($this->post_id){
			$pay_count_limit = intval($pay_count_limit);
			update_post_meta($this->post_id, 'pay_count_limit', $pay_count_limit);
		}
	}
	
	public function pay_count_limit(){
		$value = 0;
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'pay_count_limit', true);
		}
		return intval($value);
	}
	
	/**
	 * 아임포트 결제 정보를 저장한다.
	 * @param string $iamport_customer_uid
	 */
	public function set_iamport_customer_uid($iamport_customer_uid){
		if($this->post_id){
			update_post_meta($this->post_id, 'iamport_customer_uid', $iamport_customer_uid);
		}
	}
	
	/**
	 * 아임포트 결제 정보를 반환한다.
	 * @return string
	 */
	public function iamport_customer_uid(){
		$value = '';
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'iamport_customer_uid', true);
		}
		return $value;
	}
	
	/**
	 * 결제 수단을 저장한다.
	 * @param string $order_comment
	 */
	public function set_payment_method($payment_method){
		if($this->post_id){
			update_post_meta($this->post_id, 'payment_method', $payment_method);
		}
	}
	
	/**
	 * 결제 수단을 반환한다.
	 * @return string
	 */
	public function payment_method(){
		$value = '';
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'payment_method', true);
			if(!$value){
				$value = 'card';
			}
		}
		return $value;
	}
	
	/**
	 * 결제 관련해서 메모를 저장한다.
	 * @param string $order_comment
	 */
	public function set_order_comment($order_comment){
		if($this->post_id){
			update_post_meta($this->post_id, 'order_comment', $order_comment);
		}
	}
	
	/**
	 * 결제 관련된 메모를 반환한다.
	 * @return string
	 */
	public function order_comment(){
		$value = '';
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'order_comment', true);
		}
		return $value;
	}
	
	/**
	 * 쿠폰 코드를 저장한다.
	 * @param string $coupon_code
	 */
	public function set_coupon_code($coupon_code){
		if($this->post_id){
			update_post_meta($this->post_id, 'coupon_code', $coupon_code);
		}
	}
	
	/**
	 * 쿠폰 코드를 반환한다.
	 * @return string
	 */
	public function coupon_code(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'coupon_code', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	/**
	 * PG 이름을 저장한다.
	 * @param string $builtin_pg
	 */
	public function set_builtin_pg($builtin_pg){
		if($this->post_id){
			update_post_meta($this->post_id, 'builtin_pg', $builtin_pg);
		}
	}
	
	/**
	 * PG 이름을 반환한다.
	 * @return string
	 */
	public function builtin_pg(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'builtin_pg', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	/**
	 * PG 승인번호를 저장한다.
	 * @param string $builtin_pg_id
	 */
	public function set_builtin_pg_id($builtin_pg_id){
		if($this->post_id){
			update_post_meta($this->post_id, 'builtin_pg_id', $builtin_pg_id);
		}
	}
	
	/**
	 * PG 승인번호를 반환한다.
	 * @return string
	 */
	public function builtin_pg_id(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'builtin_pg_id', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	/**
	 * PG 결제승인TID를 저장한다.
	 * @param string $builtin_pg_tid
	 */
	public function set_builtin_pg_tid($builtin_pg_tid){
		if($this->post_id){
			update_post_meta($this->post_id, 'builtin_pg_tid', $builtin_pg_tid);
		}
	}
	
	/**
	 * PG 결제승인TID를 반환한다.
	 * @return string
	 */
	public function builtin_pg_tid(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'builtin_pg_tid', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	/**
	 * 취소용 ID값을 반환한다.
	 * @return string
	 */
	public function cancel_id(){
		if($this->post_id){
			$builtin_pg = $this->builtin_pg();
			if($builtin_pg){
				return $this->builtin_pg_tid();
			}
			return $this->imp_uid;
		}
		return '';
	}
	
	/**
	 * 결제 과정의 에러 메시지를 저장한다.
	 * @param string $error_message
	 */
	public function set_error_message($error_message){
		if($this->post_id){
			update_post_meta($this->post_id, 'error_message', $error_message);
		}
	}
	
	/**
	 * 결제 과정의 에러 메시지를 반환한다.
	 * @return string
	 */
	public function error_message(){
		if($this->post_id){
			$value = get_post_meta($this->post_id, 'error_message', true);
			if($value){
				return $value;
			}
		}
		return '';
	}
	
	/**
	 * 다음 정기결제를 실행하지 못한 상태로 변경한다.
	 */
	public function set_subscription_again_error(){
		if($this->post_id){
			update_post_meta($this->post_id, 'subscription_again_error', '1');
		}
	}
	
	/**
	 * 현재 결제 후 이용중인지 확인한다.
	 * @param int $user_id
	 * @return Cosmosfarm_Members_Subscription_Order
	 */
	public function is_in_use($user_id=''){
		if($this->post_id){
			if(!$user_id){
				$user_id = get_current_user_id();
			}
			
			$user = new WP_User($user_id);
			
			if($user->ID && $this->product_id()){
				$args = array(
					'post_type'  => $this->order_post_type(),
					'author' => $user->ID,
					'orderby' => 'ID',
					'posts_per_page' => -1,
					'meta_query' => array(
						array(
							'key'     => 'product_id',
							'value'   => $this->product_id(),
							'compare' => '=',
						),
						array(
							'key'     => 'status',
							'value'   => 'paid',
							'compare' => '=',
						),
						array(
							'key'     => 'subscription_next',
							'value'   => array('success', 'wait'),
							'compare' => 'IN',
						),
					),
				);
				$query = new WP_Query($args);
				if($query->found_posts){
					return new Cosmosfarm_Members_Subscription_Order($query->post->ID);
				}
			}
		}
		return false;
	}
	
	public function get_order_field_template($field=array(), $field2=array(), $field3=array()){
		ob_start();
		if(isset($field['type']) && $field['type']){
			$order = $this;
			$field_type = $field['type'];
			include COSMOSFARM_MEMBERS_DIR_PATH . '/admin/subscription_order_field_template.php';
			do_action('cosmosfarm_members_order_admin_field_template', $order, $field_type, $field, $field2, $field3);
		}
		return ob_get_clean();
	}
	
	public function execute_expiry_action(){
		if($this->post_id){
			if($this->subscription_type() == 'onetime'){
				$this->set_subscription_next('cancel');
				
				if($this->subscription_prev_role()){
					$user = $this->user();
					$user->remove_role($this->subscription_role());
					$user->add_role($this->subscription_prev_role());
				}
				
				$order = $this;
				$product = new Cosmosfarm_Members_Subscription_Product($order->product_id());
				
				do_action('cosmosfarm_members_subscription_expiry', $order, $product);
			}
			else{
				$this->set_end_datetime(date('YmdHis', current_time('timestamp')));
				cosmosfarm_members_subscription_again();
			}
		}
	}
	
	/**
	 * 추가 상품 내용에 저장된 값을 반환한다.
	 * @param string $meta_key
	 * @return string
	 */
	public function meta_value($meta_key){
		return $this->get_meta_value($meta_key);
	}
	
	/**
	 * 추가 상품 내용에 저장된 값을 반환한다.
	 * @param string $meta_key
	 * @return string
	 */
	public function get_meta_value($meta_key){
		$value = '';
		if($this->post_id){
			$value = get_post_meta($this->post_id, $meta_key, true);
			if(!$value){
				$meta_fields = $this->get_meta_fields();
				if(isset($meta_fields[$meta_key])){
					$value = $meta_fields[$meta_key]['default_value'];
				}
			}
		}
		return $value;
	}
	
	/**
	 * 추가 상품 내용 필드를 반환한다.
	 * @param array $fields
	 * @return array
	 */
	public function get_meta_fields($fields=array()){
		$fields = apply_filters('cosmosfarm_members_subscription_product_get_meta_fields', $fields, $this);
		
		if(!is_array($fields)){
			$fields = array();
		}
		
		$meta_fields = array();
		foreach($fields as $key=>$item){
			$item = array_merge(array(
				'meta_key'      => '',
				'label'         => '',
				'type'          => '',
				'default_value' => '',
				'placeholder'   => '',
				'description'   => ''
			), $item);
			
			if(!$item['meta_key'] || $key!=$item['meta_key'] || !$item['label'] || !in_array($item['type'], array('text', 'email', 'number'))){
				continue;
			}
			
			$meta_fields[$key] = $item;
		}
		return $meta_fields;
	}
	
	/**
	 * 추가 상품 내용 필드 값을 저장한다.
	 * @param array $fields
	 * @param array $data
	 */
	public function update_meta_fields($fields, $data){
		if($this->post_id){
			foreach($fields as $field){
				if($field['type'] == 'hr') continue;
				if(!$field['meta_key']) continue;
				
				if($field['type'] == 'checkbox'){
					$meta_value = array();
				}
				else{
					$meta_value = '';
				}
				
				if(isset($data[$field['meta_key']])){
					$meta_value = $data[$field['meta_key']];
				}
				
				if(is_array($meta_value)){
					if($field['type'] == 'textarea'){
						$meta_value = array_map('sanitize_textarea_field', $meta_value);
					}
					else{
						$meta_value = array_map('sanitize_text_field', $meta_value);
					}
					
					delete_post_meta($this->post_id, $field['meta_key']);
					foreach($meta_value as $value){
						add_post_meta($this->post_id, $field['meta_key'], $value);
					}
				}
				else{
					if($field['type'] == 'textarea'){
						$meta_value = sanitize_textarea_field($meta_value);
					}
					else{
						$meta_value = sanitize_text_field($meta_value);
					}
					
					update_post_meta($this->post_id, $field['meta_key'], $meta_value);
				}
				
				$this->init_with_id($this->post_id);
				
				$order = $this;
				do_action('cosmosfarm_members_order_update_field', $order, $field, $meta_value);
			}
		}
	}
}
?>