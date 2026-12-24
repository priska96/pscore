<?php
defined('ABSPATH') || exit;

// Only plugin-owned interface labels pass through this catalog.
function edu_matching_label($source) {
    if (!is_string($source) || !is_admin() || !str_starts_with(determine_locale(), 'en')) {
        return $source;
    }
    static $labels = [
        '진행장소' => 'Location',
        '매칭상태' => 'Matching status',
        '매칭중' => 'Matching in progress',
        '수업중' => 'Classes in progress',
        '수업종료' => 'Classes completed',
        '예)영어(회화)' => 'e.g. Conversational English',
        '예)서울역 투썸플레이스' => 'e.g. A Twosome Place, Seoul Station',
        'CSV 파일 관리' => 'CSV management',
        'CSV 파일 다운로드' => 'Download CSV file',
        'CSV 파일 업로드' => 'Upload CSV file',
        'CSV 파일의 인코딩을 UTF-8로 변경해서 시도해보세요.' => 'Try uploading the CSV file again with UTF-8 encoding.',
        '개의 정보를 다운로드합니다.' => 'records will be downloaded.',
        '고객지원' => 'Support',
        '과외과목' => 'Subject',
        '너무 많은 데이터를 한 번에 업로드하게 되면 에러가 발생될 수 있으니 가급적 나눠서 여러 번 업로드해주세요.' => 'Split large uploads into smaller batches to avoid errors.',
        '다운로드' => 'Download',
        '대략' => 'Approximately',
        '매칭 관리' => 'Matching Management',
        '매칭 관리 데이터를 다운로드 할 수 있습니다.' => 'Matching data can be downloaded here.',
        '매칭 관리에 학생아이디, 선생님아이디가 워드프레스 사용자로 등록되지 않은 데이터는 CSV 파일에 표시되지 않습니다.' => 'Matches with an unregistered student or teacher username are omitted from the CSV file.',
        '매칭 정보 입력' => 'Add matching information',
        '매칭날짜' => 'Match date',
        '블로그' => 'Blog',
        '상태' => 'Status',
        '선생님 아이디' => 'Teacher username',
        '선생님 아이디 영문을 입력해주세요.' => 'Enter the teacher username using letters only.',
        '선생님아이디' => 'Teacher username',
        '선생님이름' => 'Teacher name',
        '수업시작일' => 'Class start date',
        '수업종료일' => 'Class end date',
        '업데이트 시작...' => 'Updating...',
        '업데이트 완료!' => 'Update complete.',
        '업로드' => 'Upload',
        '영문만 입력해주세요.' => 'Enter letters only.',
        '완료' => 'Complete',
        '커뮤니티' => 'Community',
        '학생 아이디' => 'Student username',
        '학생 아이디 영문을 입력해주세요.' => 'Enter the student username using letters only.',
        '학생명' => 'Student name',
        '학생아이디' => 'Student username',
        '홈페이지' => 'Homepage',
    ];
    return $labels[$source] ?? $source;
}

// Translate the Matching editor at render time. Keep ACF choice keys intact.
add_filter('acf/get_field_group_title', static function ($title, $group) {
    return ($group['key'] ?? '') === 'group_5e4a2ae12e336' ? edu_matching_label($title) : $title;
}, 10, 2);

add_filter('acf/prepare_field', static function ($field) {
    if (!$field || !is_admin() || !str_starts_with(determine_locale(), 'en')) {
        return $field;
    }
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->post_type !== 'pscore_matching') {
        return $field;
    }
    foreach (['label', 'placeholder', 'instructions'] as $key) {
        if (isset($field[$key])) {
            $field[$key] = edu_matching_label($field[$key]);
        }
    }
    if (!empty($field['choices'])) {
        $field['choices'] = array_map('edu_matching_label', $field['choices']);
    }
    return $field;
}, 20);
