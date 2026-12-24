<?php
if(!defined('ABSPATH')) exit;

if(!defined('KBOARD_PSCORE_CLASS_VERSION')){
	define('KBOARD_PSCORE_CLASS_VERSION', '2.0.0');
}

// 언어 파일 추가
load_plugin_textdomain('kboard-pscore-class', false, dirname(plugin_basename(__FILE__)) . '/languages');