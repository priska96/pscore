<?php
/**
 * Standalone runtime test for the Substack-to-Gutenberg converter.
 *
 * Run from the plugin directory with:
 * php tests/test-substack-blocks.php
 */

define( 'ABSPATH', __DIR__ . '/' );

function add_action() {}
function register_activation_hook() {}
function register_deactivation_hook() {}
function wp_kses_post( $html ) { return $html; }
function wp_kses( $html, $allowed ) { return $html; }
function wp_strip_all_tags( $text, $remove_breaks = false ) { return strip_tags( $text ); }
function esc_html( $text ) { return htmlspecialchars( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' ); }
function esc_attr( $text ) { return htmlspecialchars( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' ); }
function esc_url( $url ) { return filter_var( $url, FILTER_VALIDATE_URL ) ? $url : ''; }
function get_bloginfo( $key ) { return 'UTF-8'; }

require dirname( __DIR__ ) . '/pscore-substack-importer.php';

final class TestFeedItem {
	public function get_description() {
		return 'A real subtitle';
	}

	public function get_content() {
		return '<div class="callout-block"><p>Important callout</p></div>'
			. '<div class="captioned-image-container"><figure><img src="https://example.org/image.jpg" alt="Example"></figure></div>'
			. '<p>Image Source: Example Agency</p>'
			. '<h4>Section heading</h4>'
			. '<p>Text with <a href="https://example.org">a link</a>.</p>';
	}
}

$method = new ReflectionMethod( PSCORE_Substack_Importer::class, 'build_post_content' );
$blocks = $method->invoke( null, new TestFeedItem(), 'Post title' );

$expectations = [
	'<!-- wp:heading {"level":3} -->',
	'<h3 class="wp-block-heading">A real subtitle</h3>',
	'<!-- wp:paragraph {"align":"center"} -->',
	'<em>Important callout</em>',
	'<!-- wp:image {"align":"center","sizeSlug":"full"} -->',
	'<figcaption class="wp-element-caption">Image Source: Example Agency</figcaption>',
	'<!-- wp:heading {"level":4} -->',
	'<!-- wp:paragraph -->',
	'<a href="https://example.org">a link</a>',
];

foreach ( $expectations as $expected ) {
	if ( false === strpos( $blocks, $expected ) ) {
		throw new RuntimeException( "Missing expected output: {$expected}\n{$blocks}" );
	}
}

if ( 1 !== substr_count( $blocks, 'Image Source: Example Agency' ) ) {
	throw new RuntimeException( "Image credit was not consumed as a single caption.\n{$blocks}" );
}

echo "Gutenberg conversion tests passed.\n";
