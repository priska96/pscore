<?php
namespace PSCORE;
defined('ABSPATH') || exit;

add_action('post_submitbox_misc_actions', static function ($post) {
    if ($post->post_type !== 'pscore_matching') return;
    $title = tr('No automatic notifications', '자동 알림이 발송되지 않습니다');
    $message = tr(
        'Saving or publishing a match does not notify the student or teacher. Please contact both participants manually to confirm the lesson details.',
        '매칭을 저장하거나 발행해도 학생과 선생님에게 알림이 발송되지 않습니다. 두 분께 각각 직접 연락하여 수업 내용을 확인해 주세요.'
    );
    echo '<div class="misc-pub-section pscore-match-notice"><strong>' . esc_html($title) . '</strong><br>' . esc_html($message) . '</div>';
});

function subject_labels() {
    $labels=[
        '수학'=>'Math', '영어'=>'English', '과학'=>'Science', '회화'=>'Conversation',
        '문법'=>'Grammar', '읽기'=>'Reading', '쓰기'=>'Writing', '토익'=>'TOEIC',
        '토플'=>'TOEFL', '논술'=>'Essay writing', '컴퓨터'=>'Computing',
        '국어'=>'Korean', '중국어'=>'Chinese',
    ];
    foreach ($labels as $key=>$label) $labels[$key]=tr($label,$key);
    return $labels;
}

const MATCH_FIELDS = [
    'field_5e4a2e1091131'=>'student_login',
    'field_5e4a2daf91130'=>'teacher_login',
    'field_5e553dbf0e589'=>'subject',
];

// Only expose login names and subject choices in the administrator's matching editor.
function match_options($id) {
    global $wpdb;
    static $cache=[];
    if (isset($cache[$id])) return $cache[$id];
    $directory=directory_profiles($id);
    $options=['student_login'=>[],'teacher_login'=>[],'subject'=>subject_labels()];
    $subjects=['student'=>[],'teacher'=>[]];
    $raw=$wpdb->get_results("SELECT user_id,meta_value FROM {$wpdb->usermeta} WHERE meta_key='member_student_level_chk' AND meta_value<>''",OBJECT_K);
    foreach (['student','teacher'] as $role) {
        $users=get_users(['role'=>$role,'meta_query'=>[['key'=>'active','value'=>'1'],['key'=>'_edu_participation','value'=>'available']],'fields'=>['ID','user_login'],'orderby'=>'login']);
        foreach ($users as $u) {
            $login=$u->user_login;
            if (isset($directory['blocked'][$u->ID])) continue;
            $reservation=$directory['reserved'][strtolower($login)]??[];
            $values=$directory[$role.'s'][$u->ID]['subjects']??null;
            if ($values===null) {
                $stored=maybe_unserialize($raw[$u->ID]->meta_value??'');
                $values=Pairing::subjects(is_array($stored)?array_filter($stored,'is_string'):explode('|',(string)$stored));
            }
            $known=array_intersect($values,array_keys($options['subject']));
            $open=free_subjects($known,$reservation);
            if (($known && !$open) || isset($reservation['taken']['*'])) continue;
            $options[$role.'_login'][$login]=$login;
            $subjects[$role][$login]=$open;
        }
    }
    $reserved=$directory['reserved'];
    return $cache[$id]=compact('options','subjects','reserved');
}

add_filter('acf/prepare_field',static function($field){
    $name=MATCH_FIELDS[$field['key']??'']??null;
    if (!$name || !is_admin() || !current_user_can('manage_options') ||
        !function_exists('get_current_screen') || get_current_screen()?->post_type!=='pscore_matching') return $field;
    $id=(int)($GLOBALS['post']->ID??0);
    $choices=match_options($id)['options'][$name];
    $multi=$name==='subject';
    $current=$multi ? subject_values($field['value']??'') : [(string)($field['value']??'')];
    if ($multi) $field['value']=$current;
    foreach ($current as $key) {
        if ($key!=='' && !isset($choices[$key])) $choices[$key]=$key;
    }
    return array_replace($field,[
        'type'=>'select','choices'=>$choices,'multiple'=>(int)$multi,'allow_null'=>1,'ajax'=>0,
        'ui'=>1,'create_options'=>0,'return_format'=>'value',
        'placeholder'=>tr('Select…','선택하세요'),
    ]);
},30);

add_action('admin_enqueue_scripts',static function($hook){
    if (!in_array($hook,['post.php','post-new.php'],true) || get_current_screen()?->post_type!=='pscore_matching'
        || !current_user_can('manage_options')) return;
    $id=(int)($GLOBALS['post']->ID??0);
    $data=match_options($id);
    wp_enqueue_script('pscore-match-fields',plugins_url('match-fields.js',__FILE__),['jquery'],filemtime(__DIR__.'/match-fields.js'),true);
    $config=[
        'reserved'=>(object)$data['reserved'],
        'duplicate'=>tr('Edit the existing match to add subjects.','기존 매칭에서 과목을 추가하세요.'),
        'subjects'=>$data['subjects'],'labels'=>$data['options']['subject'],'specialties'=>Pairing::ENGLISH,
        'empty'=>tr('No shared subject. Choose another pair.','공통 과목이 없습니다. 다른 상대를 선택하세요.'),
        'verify'=>tr('Subject information is incomplete. Confirm the subject with both people.','과목 정보가 부족합니다. 양쪽에 과목을 확인하세요.'),
        'placeholder'=>tr('Select one or more subjects','과목 선택'),
    ];
    wp_add_inline_script('pscore-match-fields','window.pscoreMatchFields='.wp_json_encode($config,JSON_HEX_TAG|JSON_HEX_AMP).';','before');
});

// Keep the underlying text field compatible with old single-subject records and CSV.
add_filter('acf/update_value/key=field_5e553dbf0e589',static fn($value)=>subject_text($value),5);

function selection_error($id,$student,$teacher,$subjects) {
    $subjects=subject_values($subjects);
    if (!$subjects) return tr('Select at least one subject.','과목을 하나 이상 선택하세요.');
    $data=match_options($id);
    $error=pair_error($student,$teacher,$subjects,$data['reserved']);
    if ($error) return $error;
    $s=$data['subjects']['student'][$student]??null;
    $t=$data['subjects']['teacher'][$teacher]??null;
    if ($s===null || $t===null) return tr('Choose available accounts.','가능한 계정을 선택하세요.');
    $allowed=$s && $t ? Pairing::sharedSubjects($s,$t) : ($s ?: ($t ?: array_keys(subject_labels())));
    if (array_diff($subjects,$allowed)) return tr('Choose only shared subjects.','공통 과목만 선택하세요.');
    return '';
}

add_action('acf/validate_save_post',static function(){
    $id=absint($_POST['_acf_post_id']??$_POST['post_ID']??0);
    if (!$id || get_post_type($id)!=='pscore_matching' || !current_user_can('manage_options')) return;
    $acf=wp_unslash($_POST['acf']??[]);
    $student=trim($acf['field_5e4a2e1091131']??'');
    $teacher=trim($acf['field_5e4a2daf91130']??'');
    $subjects=$acf['field_5e553dbf0e589']??[];
    if ($student===get_post_meta($id,'student_login',true) && $teacher===get_post_meta($id,'teacher_login',true)
        && subject_text($subjects)===subject_text(get_post_meta($id,'subject',true))) return;
    $error=selection_error($id,$student,$teacher,$subjects);
    if ($error) acf_add_validation_error('acf[field_5e553dbf0e589]',$error);
});
