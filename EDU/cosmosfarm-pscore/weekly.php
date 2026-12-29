<?php
namespace PSCORE;
defined('ABSPATH') || exit;

// Local wall-clock hours in Korea, Monday 00:00 = 0.
function weekly_slots($raw) {
    $hours=[];
    foreach ((array)$raw as $value) {
        if (!is_scalar($value) || !ctype_digit((string)$value) || (int)$value>=168) return [];
        $hours[(int)$value]=(int)$value;
    }
    sort($hours);
    return $hours;
}

function slot_label($slot) {
    $day=intdiv($slot,24);
    return sprintf('%s %02d:00–%02d:00',tr(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'][$day],Pairing::DAYS[$day]),$slot%24,$slot%24+1);
}

function weekly_lock() {
    global $wpdb;
    static $held=false;
    if ($held) return;
    $key=$wpdb->prefix.'pscore_plan';
    if (!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s,3)',$key))) wp_die(tr('Please retry.','다시 시도하세요.'));
    $held=true;
    register_shutdown_function(static function() use ($wpdb,$key){
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$key));
    });
}

function weekly_choices($id,$student,$teacher) {
    $directory=directory_profiles($id);
    $open=range(0,167);
    $confirm=false;
    foreach (['student'=>$student,'teacher'=>$teacher] as $role=>$login) {
        $user=get_user_by('login',$login);
        if (!$user || !available_member($user->ID) || !in_array($role,$user->roles,true) || isset($directory['blocked'][$user->ID])) return [[],false];
        $p=$directory[$role.'s'][$user->ID]??profile(0,$user,$role,[]);
        $p['occupied']=array_keys($directory['reserved'][strtolower($user->user_login)]['slots']??[]);
        if (!$p['hours'] || $p['unknown_days'] || $p['flex']) $confirm=true;
        if (!$p['hours'] || $p['flex']) $p['hours']=array_unique(array_merge($p['hours'],range(0,23)));
        $open=array_intersect($open,Pairing::slots($p));
    }
    return [array_values($open),$confirm];
}

function weekly_input($id) {
    return isset($_POST['pscore_week']) && current_user_can('manage_options')
        && wp_verify_nonce($_POST['pscore_week'],'pscore_week_'.$id);
}

function weekly_error($id,$student,$teacher) {
    $saved=weekly_slots(get_post_meta($id,'_pscore_slots',true));
    $editing=weekly_input($id);
    $slots=$editing ? weekly_slots($_POST['pscore_slots']??[]) : $saved;
    if (!$slots) {
        if (!$saved && empty($_POST['pscore_slots']) && get_post_status($id)!=='auto-draft'
            && !get_post_meta($id,'_pscore_needs_time',true)) return '';
        return tr('Choose at least one weekly lesson time.','주간 수업 시간을 선택하세요.');
    }
    [$available]=weekly_choices($id,$student,$teacher);
    if (array_diff($slots,$available)) return tr('A lesson time is unavailable. Check both schedules.','수업 시간이 겹치거나 불가능합니다. 양쪽 일정을 확인하세요.');
    return '';
}

add_action('acf/validate_save_post',static function(){
    $id=absint($_POST['_acf_post_id']??$_POST['post_ID']??0);
    if (!$id || !weekly_input($id) || get_post_type($id)!=='pscore_matching') return;
    $fields=wp_unslash($_POST['acf']??[]);
    if (($fields['field_5e55cc0710278']??'')==='수업종료') return;
    $error=weekly_error($id,trim($fields['field_5e4a2e1091131']??''),trim($fields['field_5e4a2daf91130']??''));
    if ($error) acf_add_validation_error('',$error);
});

add_action('save_post_pscore_matching',static function($id){
    if (!weekly_input($id) || !current_user_can('edit_post',$id) || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)) return;
    $slots=weekly_slots($_POST['pscore_slots']??[]);
    if ($slots && !empty($_POST['acf']['field_5e4a2e1091131']) && !empty($_POST['acf']['field_5e4a2daf91130'])) {
        update_post_meta($id,'_pscore_slots',$slots);
        delete_post_meta($id,'_pscore_needs_time');
    }
});

add_action('wp_ajax_pscore_week',static function(){
    $id=absint($_POST['id']??0);
    if (!weekly_input($id) || get_post_type($id)!=='pscore_matching') wp_send_json_error(null,403);
    wp_send_json_success(weekly_choices($id,trim(wp_unslash($_POST['student'])),trim(wp_unslash($_POST['teacher']))));
});

add_action('add_meta_boxes_pscore_matching',static function(){
    if (!current_user_can('manage_options')) return;
    // Use a fresh panel ID so saved above-title layouts do not precede the participant fields.
    add_meta_box('pscore-weekly-lessons',tr('Weekly lessons (KST)','주간 수업 시간 (한국 시간)'),static function($post){
        wp_nonce_field('pscore_week_'.$post->ID,'pscore_week',false);
        $saved=weekly_slots(get_post_meta($post->ID,'_pscore_slots',true));
        echo '<p>'.esc_html(tr('Select both Student Username and Teacher Username first. Then choose the agreed weekly lesson hours from their shared availability in Korean time. Hold Ctrl or ⌘ to select multiple hours.','먼저 학생과 선생님의 아이디를 모두 선택하세요. 두 사람의 공통 가능 시간 중 매주 수업할 시간을 선택하세요. 여러 시간은 Ctrl 또는 ⌘ 키로 선택하세요.')).'</p>';
        echo '<select aria-label="KST" disabled hidden multiple size="7" style="width:100%" name="pscore_slots[]" id="pscore-slots">';
        foreach (range(0,167) as $hour) printf('<option value="%d"%s>%s</option>',$hour,selected(in_array($hour,$saved,true),true,false),esc_html(slot_label($hour)));
        echo '</select><p role="status" id="pscore-time-note"></p>';
    },'pscore_matching','normal','low');
});

add_filter('manage_pscore_matching_posts_columns',static function($columns){
    $columns['weekly']=tr('Weekly lessons (KST)','주간 수업 시간');
    return $columns;
},20);
add_action('manage_pscore_matching_posts_custom_column',static function($column,$id){
    if ($column==='weekly') echo esc_html(implode(', ',array_map(__NAMESPACE__.'\slot_label',weekly_slots(get_post_meta($id,'_pscore_slots',true)))) ?: '—');
},20,2);

function fully_booked($login,$options,$reservation) {
    if (empty($reservation['slots'])) return false;
    $user=get_user_by('login',$login);
    if (!$user) return false;
    $p=profile(0,$user,in_array('teacher',$user->roles,true)?'teacher':'student',$options);
    $p['occupied']=array_keys($reservation['slots']);
    return $p['hours'] && !Pairing::slots($p);
}
