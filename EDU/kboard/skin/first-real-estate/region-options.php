<?php
namespace PSCORE\BoardRegions;
defined('ABSPATH') || exit;

// Keep the existing editor's region codes. Anonymous requests see published areas only.
function options(int $level, string $parent = ''): array {
    global $wpdb;
    static $areas = [];
    $staff = current_user_can('manage_options');
    if (!isset($areas[$staff])) {
        $areas[$staff] = [];
        $visibility = 'c.board_id IN (1,6,10,11)';
        if (!$staff) {
            if (!function_exists('PSCORE\\public_ids')) return [];
            $ids = array_merge(\PSCORE\public_ids(1), \PSCORE\public_ids(6), [0]);
            $visibility = 'c.uid IN ('.implode(',',array_map('intval',$ids)).')';
        }
        $rows = $wpdb->get_results("SELECT c.uid,o.option_key,o.option_value
            FROM {$wpdb->prefix}kboard_board_content c
            JOIN {$wpdb->prefix}kboard_board_option o ON c.uid=o.content_uid
            WHERE $visibility AND c.status='' AND o.option_key IN
            ('region_name1','region_name2','region_name3','region_code1','region_code2','region_code3')");
        $records = [];
        foreach ($rows as $row) $records[$row->uid][$row->option_key] = $row->option_value;
        foreach ($records as $record) {
            $prefix = '';
            for ($i=1; $i<=3; $i++) {
                $name = trim($record['region_name'.$i] ?? '');
                $code = trim($record['region_code'.$i] ?? '');
                if (!preg_match('/^[가-힣0-9A-Za-z .-]+$/uD', $name)) break;
                if (!$code) $code = 'local-'.substr(hash('sha256', $prefix.'/'.$name),0,16);
                if (!preg_match('/^[A-Za-z0-9_-]+$/D', $code)) break;
                $areas[$staff][$i][$prefix][$code] = (object)['admCode'=>$code, 'lowestAdmCodeNm'=>$name];
                $prefix = $code;
            }
        }
    }
    $items = array_values($areas[$staff][$level][$parent] ?? []);
    usort($items,static fn($a,$b)=>strcmp($a->lowestAdmCodeNm,$b->lowestAdmCodeNm));
    return $items;
}

function respond(int $level): void {
    check_ajax_referer('kboard_ajax_security','security');
    $key = $level === 2 ? 'sido_code' : 'dong_code';
    $parent = sanitize_text_field(wp_unslash($_POST[$key] ?? ''));
    $html = '<option value="">'.($level === 2 ? '시군구 선택' : '읍면동 선택').'</option>';
    foreach (options($level,$parent) as $item) {
        $html .= sprintf('<option value="%s" data-code="%s">%s</option>',
            esc_attr($item->lowestAdmCodeNm),esc_attr($item->admCode),esc_html($item->lowestAdmCodeNm));
    }
    wp_send_json(['result'=>'success','html'=>$html]);
}
