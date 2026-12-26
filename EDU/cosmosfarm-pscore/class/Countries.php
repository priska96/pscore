<?php
namespace PSCORE;

defined('ABSPATH') || exit;

/** Canonical English values are shared with WP-Members, KBoard and CSV exports. */
final class Countries {
    private const LABELS = [
        'United States' => '미국',
        'United Kingdom' => '영국',
        'Canada' => '캐나다',
        'Australia' => '호주',
        'New Zealand' => '뉴질랜드',
        'Ireland' => '아일랜드',
        'South Africa' => '남아프리카 공화국',
        'Korea' => '대한민국',
        'Aruba' => '아루바',
        'Austria' => '오스트리아',
        'Bahamas' => '바하마',
        'Barbados' => '바베이도스',
        'Belgium' => '벨기에',
        'Bermuda' => '버뮤다',
        'Brazil' => '브라질',
        'Cayman Islands' => '케이맨 제도',
        'Chile' => '칠레',
        'China' => '중국',
        'Costa Rica' => '코스타리카',
        'Cyprus' => '키프로스',
        'Denmark' => '덴마크',
        'Egypt' => '이집트',
        'Fiji' => '피지',
        'Finland' => '핀란드',
        'France' => '프랑스',
        'Germany' => '독일',
        'Greece' => '그리스',
        'Greenland' => '그린란드',
        'Guam' => '괌',
        'Guatemala' => '과테말라',
        'Hong Kong' => '홍콩',
        'Iceland' => '아이슬란드',
        'Israel' => '이스라엘',
        'Italy' => '이탈리아',
        'Japan' => '일본',
        'Kuwait' => '쿠웨이트',
        'Luxembourg' => '룩셈부르크',
        'Macau' => '마카오',
        'Malawi' => '말라위',
        'Monaco' => '모나코',
        'Netherlands' => '네덜란드',
        'Netherlands Antilles' => '네덜란드령 안틸 제도',
        'New Caledonia' => '뉴칼레도니아',
        'Norfolk Island' => '노퍽 섬',
        'Norway' => '노르웨이',
        'Panama' => '파나마',
        'Papua New Guinea' => '파푸아뉴기니',
        'Peru' => '페루',
        'Philippines' => '필리핀',
        'Poland' => '폴란드',
        'Portugal' => '포르투갈',
        'Puerto Rico' => '푸에르토리코',
        'Saudi Arabia' => '사우디 아라비아',
        'Singapore' => '싱가포르',
        'Spain' => '스페인',
        'Sweden' => '스웨덴',
        'Switzerland' => '스위스',
        'Taiwan' => '대만',
        'Thailand' => '태국',
        'Trinidad and Tobago' => '트리니다드토바고',
        'Turkey' => '터키',
        'U.S. Minor Outlying Islands' => '미국령 군소 제도',
        'United Arab Emirates' => '아랍에미리트',
        'Venezuela' => '베네수엘라',
        'U.S. Virgin Islands' => '미국령 버진 제도',
        'Other' => '기타',
    ];

    public static function canonical(string $value): string {
        static $lookup;
        if ($lookup === null) {
            $lookup = ['united states of america' => 'United States', 'south korea' => 'Korea'];
            foreach (self::LABELS as $name => $ko) {
                $lookup[strtolower($name)] = $name;
                $lookup[$ko] = $name;
            }
        }
        return $lookup[strtolower(trim($value))] ?? $value;
    }

    public static function language(): string {
        $lang = function_exists('pll_current_language') ? pll_current_language('slug') : null;
        return ($lang ?: substr(determine_locale(), 0, 2)) === 'ko' ? 'ko' : 'en';
    }

    public static function choices(?string $lang = null, bool $preferences = false): array {
        $ko = ($lang ?? self::language()) === 'ko';
        $result = $preferences ? ['무관' => $ko ? '무관' : 'No preference'] : [];
        foreach (self::LABELS as $name => $translation) {
            $result[$name] = $ko ? $translation : $name;
        }
        return $result;
    }

    public static function label(string $value, ?string $lang = null): string {
        $name = self::canonical($value);
        return self::choices($lang, true)[$name] ?? $name;
    }

    public static function renderOptions(string $saved, bool $preferences): void {
        $selected = self::canonical($saved);
        foreach (self::choices(null, $preferences) as $value => $label) {
            printf('<option value="%s"%s>%s</option>', esc_attr($value),
                selected($selected, $value, false), esc_html($label));
        }
    }

    public static function boardRows(): array {
        return array_map(static fn($label) => ['label' => $label], self::choices(null, true));
    }
}
