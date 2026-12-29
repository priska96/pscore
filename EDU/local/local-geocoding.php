<?php
defined('ABSPATH') || exit;
if (wp_get_environment_type() !== 'local') return;
define('WP_ACCESSIBLE_HOSTS','proxy');
add_filter('kboard_first_real_estate_nominatim_endpoint',static fn()=>'http://proxy:8080/search');
add_filter('http_request_host_is_external',static function($external,$host,$url){
    return $external || ($host==='proxy' && str_starts_with($url,'http://proxy:8080/search?'));
},10,3);
