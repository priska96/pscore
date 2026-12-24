<?php
/*
Plugin Name: KBoard PSCORE Education Development Skin
Plugin URI: https://github.com/priska96/pscore/tree/master/EDU/kboard/skin/first-real-estate-dev
Description: PSCORE development skin based on Cosmosfarm First Real Estate 2.0.0. Original source: https://www.cosmosfarm.com/wpstore/product/kboard-first-real-estate-skin
Version: 3.0.0
Author: Priska by PSCORE (orig. Cosmosfarm)
Author URI: https://github.com/priska96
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
