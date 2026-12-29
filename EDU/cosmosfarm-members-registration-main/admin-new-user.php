<?php
namespace PSCORE\Registration;
defined('ABSPATH') || exit;

// Keep the standard WordPress role selector. Do not change assigned roles.
add_filter('ure_show_additional_capabilities_section', '__return_false');
add_filter('ure_bulk_grant_roles', '__return_false');
add_action('admin_head', static function () {
    // User Role Editor's separate capabilities screen has no secondary-role filter.
    // Leave existing checked controls in the form so saving preserves their values.
    echo '<style>#ure_user_roles > div:has(+ label[for^="wp_role_"]), #ure_user_roles > label[for^="wp_role_"], #ure_user_roles > label[for^="wp_role_"] + br {display:none}</style>';
});

function korean(): bool {
    return str_starts_with(determine_locale(), 'ko');
}

function english_fields(): array {
    $labels = [
        'tos'=>'Terms of Service — the applicant has agreed', 'newsletter'=>'Newsletter', 'billing_phone'=>'Phone Number', 'member_sex'=>'Gender',
        'member_job'=>'Occupation', 'member_school'=>'School', 'birthday1'=>'Date of Birth',
        'member_major'=>'Major', 'member_student_level_chk'=>'Tutoring Subjects',
        'member_day'=>'Preferred Days', 'member_lesson_start'=>'Available From (KST)',
        'member_lesson_end'=>'Available Until (KST)', 'member_lesson_consultation'=>'Flexible Hours',
        'region_outer'=>'Other Area', 'member_teacher_student_sex'=>'Preferred Student Gender',
        'member_nation'=>'Nationality', 'member_teacher_motive'=>'Motivation and Goals',
        'member_student_place'=>'Preferred Meeting Place', 'member_student_teacher_nation'=>'Preferred Teacher Nationality',
        'member_reg2_motive'=>'Student Motivation and Goals', 'member_teacher_student_age'=>'Preferred Student Age',
        'member_teacher_student_level'=>'Preferred Student Level', 'member_teacher_period'=>'Teaching Duration',
        'member_student_period'=>'Requested Lesson Duration', 'member_student_teacher_age'=>'Preferred Teacher Age',
        'member_student_teacher_sex'=>'Preferred Teacher Gender',
    ];
    foreach (range(1,5) as $n) $labels['region_name'.$n] = 'Preferred Area '.$n;
    foreach (level_fields() as $key) {
        $subject = ['toeic'=>'TOEIC','toefl'=>'TOEFL','discuss'=>'Essay Writing','computer'=>'Computing','etc'=>'Other'][$key] ?? ucfirst($key);
        $labels['member_student_level_'.$key] = 'Current Level — '.$subject;
    }
    return $labels;
}

function translate_fields($fields) {
    $ko = korean();
    $labels = english_fields();
    $options = [
        '남'=>'Male','여'=>'Female','대학생'=>'University student','대학원생'=>'Graduate student',
        '교사'=>'Teacher','직장인'=>'Office worker','기타'=>'Other','영어'=>'English','회화'=>'Conversation',
        '문법'=>'Grammar','읽기'=>'Reading','쓰기'=>'Writing','토익'=>'TOEIC','토플'=>'TOEFL',
        '과학'=>'Science','논술'=>'Essay writing','컴퓨터'=>'Computing','수학'=>'Math','국어'=>'Korean','중국어'=>'Chinese',
        '월'=>'Monday','화'=>'Tuesday','수'=>'Wednesday','목'=>'Thursday','금'=>'Friday','토'=>'Saturday','일'=>'Sunday',
        '무관'=>'No preference','상'=>'Advanced','중'=>'Intermediate','하'=>'Beginner',
        '한국인'=>'Korean','외국인'=>'Non-Korean','본인보다 적은나이'=>'Younger than me','본인보다 많은나이'=>'Older than me',
        '2개월'=>'2 months','4개월'=>'4 months','6개월'=>'6 months','6개월이상'=>'6 months or more',
        '40대후반이상'=>'Late 40s or older',
    ];
    foreach ([20,30,40] as $age) {
        foreach (['초반'=>'Early','중반'=>'Mid','후반'=>'Late'] as $suffix=>$prefix)
            $options[$age.'대'.$suffix] = $prefix.' '.$age.'s';
    }
    foreach ($labels as $key=>$label) {
        if (!isset($fields[$key])) continue;
        if (!$ko) $fields[$key]['label'] = $label;
        elseif ($key === 'tos') $fields[$key]['label'] = '신청자의 이용약관 동의 확인';
        foreach ($fields[$key]['values'] ?? [] as $index=>$choice) {
            if (!is_string($choice) || !str_contains($choice,'|')) continue;
            [$text,$value] = explode('|',$choice,2);
            // Public registration and the planner use Korean weekday codes.
            if ($key === 'member_day' && str_starts_with($value,'member_')) $value = $text;
            if (!$ko) {
                $country = in_array($key,['member_nation','member_student_teacher_nation'],true);
                $text = $options[$text] ?? ($country ? $value : $text);
            }
            $fields[$key]['values'][$index] = $text.'|'.$value;
        }
    }
    return $fields;
}

// Each group needs one answer. A preferred area can occupy any of the four public slots.
function requirements(): array {
    $base = [['first_name'],['display_name'],['billing_phone'],['tos']];
    $tutoring = array_merge($base, [['member_sex'],['member_job'],['birthday1'],['member_student_level_chk'],
        ['member_day'],['member_lesson_start'],['member_lesson_end'],['region_name1','region_name2','region_name3','region_name4']]);
    return ['normal'=>$base,'teacher'=>$tutoring,'student'=>$tutoring];
}

// Match the subject values and level fields in template/common.php.
function level_fields(): array {
    return [
        '영어'=>'english','영어(회화)'=>'conversation','영어(문법)'=>'grammar',
        '영어(읽기)'=>'reading','영어(쓰기)'=>'writing','영어(토익)'=>'toeic','영어(토플)'=>'toefl',
        '과학'=>'science','논술'=>'discuss','컴퓨터'=>'computer','수학'=>'math','국어'=>'korean',
        '중국어'=>'chinese','기타'=>'etc',
    ];
}

function form_fields(): array {
    $fields = [];
    foreach (requirements() as $role=>$groups) {
        $fields[$role] = array_merge(['newsletter'], ...$groups);
    }
    // Both public forms store motivation under the same key.
    $common = ['member_school','member_lesson_consultation','member_teacher_motive'];
    $fields['teacher'] = array_merge($fields['teacher'], $common, [
        'member_nation','member_teacher_student_age','member_teacher_student_level',
        'member_teacher_student_sex','member_teacher_period',
    ]);
    $fields['student'] = array_merge($fields['student'], $common, [
        'member_student_place','member_student_period','member_student_teacher_age',
        'member_student_teacher_nation','member_student_teacher_sex',
    ]);
    return $fields;
}

function answered(string $key, array $fields): bool {
    $raw = $_POST[$key] ?? '';
    if ($key === 'tos') return $raw === ($fields['tos']['checked_value'] ?? 'agree');
    $field = $fields[$key] ?? [];
    if (($field['type'] ?? '') === 'multicheckbox') {
        if (!is_array($raw)) return false;
        $choices = array_map(static fn($choice) => explode('|',$choice,2)[1] ?? $choice, $field['values']);
        return (bool)array_intersect(array_filter($raw,'is_string'), $choices);
    }
    return is_string($raw) && trim(sanitize_text_field(wp_unslash($raw))) !== '';
}

function validate($errors, $update, $user) {
    if ($update) return;
    $role = $user->role ?? '';
    $fields = wpmem_fields();
    $labels = wp_list_pluck($fields,'label');
    $labels['first_name'] = korean() ? '이름' : 'First Name';
    $labels['display_name'] = korean() ? '별명' : 'Nickname';
    $labels['region_name1'] = korean() ? '희망과외지역' : 'Preferred Area';
    foreach (requirements()[$role] ?? [] as $group) {
        if (array_filter($group, static fn($key) => answered($key, $fields))) continue;
        $errors->add('required_'.$group[0],esc_html(sprintf(korean() ? '%s 항목을 입력해 주세요.' : '%s is required.', $labels[$group[0]])));
    }
}

add_action('load-user-new.php', static function () {
    if (!function_exists('wpmem_fields') || is_multisite()) return;
    add_filter('wpmem_fields', __NAMESPACE__.'\\translate_fields');
    add_filter('editable_roles',static function ($roles) {
        if (!korean()) foreach (['normal'=>'General','student'=>'Student','teacher'=>'Teacher'] as $key=>$name)
            if (isset($roles[$key])) $roles[$key]['name'] = $name;
        return $roles;
    });
    add_action('user_profile_update_errors',__NAMESPACE__.'\\validate',10,3);
    add_action('user_new_form',static function () {
        $nickname = sanitize_text_field(wp_unslash($_POST['display_name'] ?? ''));
        printf('<table class="form-table"><tr class="form-field"><th><label for="display_name">%s</label></th><td><input type="text" class="regular-text" id="display_name" name="display_name" value="%s"></td></tr></table>',
            esc_html(korean() ? '별명' : 'Nickname'),esc_attr($nickname));
    },5);
    add_action('admin_enqueue_scripts',static function () {
        wp_enqueue_script('pscore-new-user',plugins_url('admin-new-user.js',__FILE__),[],filemtime(__DIR__.'/admin-new-user.js'),true);
        wp_localize_script('pscore-new-user','pscoreNewUser',[
            'fields'=>form_fields(), 'levels'=>level_fields(),
            'managed'=>array_merge(array_keys(english_fields()), [
                'display_name','billing_address_1','billing_address_2','billing_city',
                'billing_state','billing_postcode','billing_country',
            ]),
            'rules'=>requirements(),'required'=>korean() ? '(필수)' : '(required)',
            'area'=>korean() ? '1~4 중 한 곳 이상' : 'Enter at least one of areas 1–4.',
        ]);
    });
});
