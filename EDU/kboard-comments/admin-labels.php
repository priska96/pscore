<?php
defined('ABSPATH') || exit;

// Only plugin-owned interface labels pass through this catalog.
function edu_comments_label($source) {
    if (!is_string($source) || !is_admin() || !str_starts_with(determine_locale(), 'en')) {
        return $source;
    }
    static $labels = [
        '년' => 'year',
        '다음달' => 'Next month',
        '닫기' => 'Close',
        '발행됨' => 'Published',
        '상세보기' => 'View details',
        '승인 대기중' => 'Pending approval',
        '시작일' => 'Start date',
        '오늘' => 'Today',
        '월' => 'month',
        '이전달' => 'Previous month',
        '일' => 'day',
        '전체 댓글' => 'All comments',
        '종료일' => 'End date',
    ];
    return $labels[$source] ?? $source;
}

add_filter('gettext_kboard-comments', static function ($translation, $source) {
    return $translation === $source ? edu_comments_label($source) : $translation;
}, 20, 2);
