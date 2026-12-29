<?php
defined('ABSPATH') || exit;

// Only plugin-owned interface labels pass through this catalog.
function edu_migration_label($source) {
    if (!is_string($source) || !is_admin() || !str_starts_with(determine_locale(), 'en')) {
        return $source;
    }
    static $labels = [
        'CSV 파일 관리' => 'CSV management',
        'CSV 파일 다운로드' => 'Download CSV file',
        'CSV 파일 업로드' => 'Upload CSV file',
        'CSV 파일의 인코딩을 UTF-8로 변경해서 시도해보세요.' => 'Try uploading the CSV file again with UTF-8 encoding.',
        '고객지원' => 'Support',
        '너무 많은 데이터를 한 번에 업로드하게 되면 에러가 발생될 수 있으니 가급적 나눠서 여러 번 업로드해주세요.' => 'Split large uploads into smaller batches to avoid errors.',
        '는 새로운 사용자만 새로 추가합니다.' => 'adds new users only.',
        '는 이미 등록된 사용자 정보를 업데이트하고 새로운 사용자는 새로 추가합니다.' => 'updates existing users and adds new users.',
        '다운로드' => 'Download',
        '대략' => 'Approximately',
        '대량으로 워드프레스 사용자를 등록하거나 다운로드 할 수 있습니다.' => 'Import or export WordPress users in bulk.',
        '마이그레이션 시작...' => 'Starting migration…',
        '마이그레이션 완료!' => 'Migration complete!',
        '명의 사용자 정보를 다운로드합니다.' => 'user records will be downloaded.',
        '블로그' => 'Blog',
        '사용자 양이 많다면 웹호스팅의 트래픽 사용량이 높아지니 주의해주세요.' => 'Large exports may use significant hosting bandwidth.',
        '업데이트' => 'Update',
        '업데이트 [기본값]' => 'Update (default)',
        '업로드' => 'Upload',
        '완료' => 'Complete',
        '추가' => 'Add',
        '커뮤니티' => 'Community',
        '홈페이지' => 'Homepage',
        '회원 데이터 관리' => 'Member data management',
    ];
    return $labels[$source] ?? $source;
}
