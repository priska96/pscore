<?php
/**
 * Minimal standalone smoke test for sanitization and shortcode output.
 * Run with: php tests/security-test.php
 */

declare(strict_types=1);

define('ABSPATH', __DIR__ . '/');

function add_action(...$args): void {}
function add_filter(...$args): void {}
function add_shortcode(...$args): void {}
function shortcode_atts(array $defaults, array $attributes): array { return array_merge($defaults, $attributes); }
function sanitize_text_field(string $value): string { return trim(strip_tags($value)); }
function sanitize_key(string $value): string { return strtolower(preg_replace('/[^a-z0-9_-]/', '', $value)); }
function wp_strip_all_tags(string $value): string { return strip_tags($value); }
function get_bloginfo(string $field): string { return 'UTF-8'; }
function get_the_title(): string { return 'Fallback title'; }
function get_permalink(): string { return 'https://example.org/current/'; }
function home_url(string $path = ''): string { return 'https://example.org' . $path; }
function wp_parse_url(string $url, int $component = -1): mixed { return parse_url($url, $component); }
function esc_url_raw(string $url, array $protocols = []): string { return filter_var($url, FILTER_SANITIZE_URL) ?: ''; }
function esc_url(string $url): string { return htmlspecialchars($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
function esc_attr(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
function esc_attr__(string $value, string $domain = ''): string { return esc_attr($value); }
function get_option(string $key, mixed $default = false): mixed { return $default; }
function wp_parse_args(array $args, array $defaults): array { return array_merge($defaults, $args); }

require dirname(__DIR__) . '/pscore-share-buttons.php';

$settings = PSCORE_Share_Buttons::sanitize_settings([
	'networks'             => ['facebook', 'javascript', 'kakao'],
	'kakao_javascript_key' => 'valid-key<script>',
]);

assert($settings['networks'] === ['facebook', 'kakao']);
assert($settings['kakao_javascript_key'] === 'valid-keyscript');

$html = PSCORE_Share_Buttons::render_shortcode([
	'url'   => 'javascript:alert(1)',
	'title' => '<script>alert(1)</script>Safe title',
	'align' => 'invalid',
]);

assert(str_contains($html, 'data-url="https://example.org/"'));
assert(!str_contains($html, '<script>'));
assert(str_contains($html, 'pscore-share-buttons--left'));

echo "PSCORE Share Buttons security smoke test passed.\n";
