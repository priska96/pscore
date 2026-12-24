<?php
/*
Plugin Name: KBoard PSCORE Gallery Skin
Plugin URI: https://github.com/priska96/pscore/tree/master/EDU/kboard/skin/pscore-gallery
Description: PSCORE gallery skin for KBoard, originally by Cosmosfarm.
Version: 2.1
Author: Priska by PSCORE (orig. Cosmosfarm)
Author URI: https://github.com/priska96
*/

if(!defined('ABSPATH')) exit;

add_filter('kboard_skin_list', 'kboard_skin_list_ocean_gallery', 10, 1);
function kboard_skin_list_ocean_gallery($list){

	$skin = new stdClass();
	$skin->dir = dirname(__FILE__);
	$skin->url = plugins_url('', __FILE__);
	$skin->name = basename($skin->dir);

	$list[$skin->name] = $skin;

	return $list;
}