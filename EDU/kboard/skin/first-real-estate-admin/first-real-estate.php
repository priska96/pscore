<?php
/*
Plugin Name: KBoard 퍼스트 부동산 스킨
Plugin URI: https://www.cosmosfarm.com/wpstore/product/kboard-first-real-estate-admin-skin
Description: KBoard 퍼스트 부동산 스킨입니다.
Version: 2.0.0
Author: 코스모스팜 - Cosmosfarm
Author URI: https://www.cosmosfarm.com
*/

if(!defined('ABSPATH')) exit;

add_filter('kboard_skin_list', 'kboard_skin_list_first_real_estate', 10, 1);
function kboard_skin_list_first_real_estate($list){
	
	$skin = new stdClass();
	$skin->dir = dirname(__FILE__);
	$skin->url = plugins_url('', __FILE__);
	$skin->name = basename($skin->dir);
	
	$list[$skin->name] = $skin;
	
	return $list;
}
