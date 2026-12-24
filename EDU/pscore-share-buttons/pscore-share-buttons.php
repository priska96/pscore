<?php
/**
 * Plugin Name: PSCORE Share Buttons
 * Plugin URI: https://github.com/priska96/pscore/tree/master/EDU/pscore-share-buttons
 * Description: Secure social sharing buttons for PSCORE and KBoard content.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * Author: Priska by PSCORE
 * Author URI: https://github.com/priska96
 * Text Domain: pscore-share-buttons
 */

defined( 'ABSPATH' ) || exit;

final class PSCORE_Share_Buttons {
	private const VERSION = '1.0.0';
	private const OPTION_KEY = 'pscore_share_buttons_settings';
	private const SHORTCODE = 'pscore_share_buttons';
	private const KAKAO_SDK_HANDLE = 'pscore-share-buttons-kakao-sdk';
	private const SCRIPT_HANDLE = 'pscore-share-buttons';
	private const STYLE_HANDLE = 'pscore-share-buttons';

	private const NETWORKS = [
		'facebook' => 'Facebook',
		'x'        => 'X',
		'naver'    => 'Naver',
		'line'     => 'LINE',
		'email'    => 'Email',
		'copy'     => 'Copy link',
		'native'   => 'Share',
		'kakao'    => 'KakaoTalk',
	];

	public static function init(): void {
		add_action( 'init', [ self::class, 'register_shortcode' ] );
		add_action( 'wp_enqueue_scripts', [ self::class, 'enqueue_assets' ] );
		add_action( 'admin_menu', [ self::class, 'register_settings_page' ] );
		add_action( 'admin_init', [ self::class, 'register_settings' ] );
		add_filter( 'script_loader_tag', [ self::class, 'add_kakao_script_attributes' ], 10, 3 );
	}

	public static function register_shortcode(): void {
		add_shortcode( self::SHORTCODE, [ self::class, 'render_shortcode' ] );
	}

	public static function enqueue_assets(): void {
		$settings = self::get_settings();
		$base_url = plugin_dir_url( __FILE__ );

		wp_enqueue_style(
			self::STYLE_HANDLE,
			$base_url . 'assets/css/share-buttons.css',
			[],
			self::VERSION
		);

		$dependencies = [];
		if ( '' !== $settings['kakao_javascript_key'] && in_array( 'kakao', $settings['networks'], true ) ) {
			wp_enqueue_script(
				self::KAKAO_SDK_HANDLE,
				'https://t1.kakaocdn.net/kakao_js_sdk/2.8.4/kakao.min.js',
				[],
				'2.8.4',
				true
			);
			$dependencies[] = self::KAKAO_SDK_HANDLE;
		}

		wp_enqueue_script(
			self::SCRIPT_HANDLE,
			$base_url . 'assets/js/share-buttons.js',
			$dependencies,
			self::VERSION,
			true
		);

		wp_localize_script(
			self::SCRIPT_HANDLE,
			'pscoreShareButtons',
			[
				'kakaoKey' => $settings['kakao_javascript_key'],
				'labels'   => [
					'copied'        => __( 'Link copied', 'pscore-share-buttons' ),
					'copyFailed'    => __( 'The link could not be copied.', 'pscore-share-buttons' ),
					'shareFailed'   => __( 'Sharing is not available in this browser.', 'pscore-share-buttons' ),
					'kakaoNotReady' => __( 'KakaoTalk sharing is not configured.', 'pscore-share-buttons' ),
				],
			]
		);
	}

	public static function add_kakao_script_attributes( string $tag, string $handle, string $src ): string {
		if ( self::KAKAO_SDK_HANDLE !== $handle ) {
			return $tag;
		}

		return sprintf(
			'<script src="%1$s" integrity="sha384-BGX7Wb16GmRFagri4bLJV2DgipVZaU2AI812GZtHtHzzDQJnfHasDXN5houxv45w" crossorigin="anonymous"></script>',
			esc_url( $src )
		);
	}

	public static function render_shortcode( $attributes = [] ): string {
		$attributes = shortcode_atts(
			[
				'url'   => '',
				'title' => '',
				'align' => 'left',
			],
			is_array( $attributes ) ? $attributes : [],
			self::SHORTCODE
		);

		$url = self::sanitize_share_url( (string) $attributes['url'] );
		$title = sanitize_text_field(
			html_entity_decode( (string) $attributes['title'], ENT_QUOTES | ENT_HTML5, get_bloginfo( 'charset' ) ?: 'UTF-8' )
		);
		$align = in_array( $attributes['align'], [ 'left', 'center', 'right' ], true ) ? $attributes['align'] : 'left';

		if ( '' === $title ) {
			$title = wp_strip_all_tags( get_the_title() );
		}

		$settings = self::get_settings();
		$networks = $settings['networks'];
		if ( '' === $settings['kakao_javascript_key'] ) {
			$networks = array_values( array_diff( $networks, [ 'kakao' ] ) );
		}

		if ( [] === $networks ) {
			return '';
		}

		$buttons = '';
		foreach ( $networks as $network ) {
			if ( ! isset( self::NETWORKS[ $network ] ) ) {
				continue;
			}
			$label = self::NETWORKS[ $network ];
			$buttons .= sprintf(
				'<button type="button" class="pscore-share-button pscore-share-button--%1$s" data-network="%1$s" data-url="%2$s" data-title="%3$s" aria-label="%4$s" title="%4$s"><span class="pscore-share-button__icon" aria-hidden="true">%5$s</span><span class="screen-reader-text">%4$s</span></button>',
				esc_attr( $network ),
				esc_url( $url ),
				esc_attr( $title ),
				esc_attr( $label ),
				self::get_icon( $network ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Hardcoded SVG only.
			);
		}

		return sprintf(
			'<div class="pscore-share-buttons pscore-share-buttons--%1$s" role="group" aria-label="%2$s">%3$s<span class="pscore-share-status" aria-live="polite"></span></div>',
			esc_attr( $align ),
			esc_attr__( 'Share this page', 'pscore-share-buttons' ),
			$buttons // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated and escaped above.
		);
	}

	private static function sanitize_share_url( string $url ): string {
		$url = trim( html_entity_decode( $url, ENT_QUOTES | ENT_HTML5, get_bloginfo( 'charset' ) ?: 'UTF-8' ) );
		if ( '' === $url ) {
			$url = get_permalink() ?: home_url( '/' );
		}

		$scheme = strtolower( (string) wp_parse_url( $url, PHP_URL_SCHEME ) );
		if ( ! in_array( $scheme, [ 'http', 'https' ], true ) ) {
			return home_url( '/' );
		}

		return esc_url_raw( $url, [ 'http', 'https' ] );
	}

	private static function get_icon( string $network ): string {
		$icons = [
			'facebook' => '<svg viewBox="0 0 24 24" focusable="false"><path d="M14 8h3V4h-3c-3 0-5 2-5 5v3H6v4h3v8h4v-8h3l1-4h-4V9c0-.7.3-1 1-1z"/></svg>',
			'x'        => '<svg viewBox="0 0 24 24" focusable="false"><path d="M18.2 2H22l-8.3 9.5L23.5 22h-7.7l-6-7.9L2.9 22H-.9l8.9-10.2L-1.4 2h7.9l5.4 7.2L18.2 2zm-1.3 18h2.1L5.3 3.9H3z"/></svg>',
			'naver'    => '<svg viewBox="0 0 24 24" focusable="false"><path d="M4 3h6l4 7V3h6v18h-6l-4-7v7H4z"/></svg>',
			'line'     => '<svg viewBox="0 0 24 24" focusable="false"><path d="M12 3C6.5 3 2 6.6 2 11c0 4 3.6 7.3 8.4 7.9.3.1.8.3.9.6.1.3.1.8 0 1.1l-.1.8c0 .2-.2 1 1 .5 1.2-.5 6.3-3.7 8.6-6.3.8-1 1.2-2.2 1.2-3.5 0-4.4-4.5-8-10-8z"/></svg>',
			'email'    => '<svg viewBox="0 0 24 24" focusable="false"><path d="M2 5h20v14H2zm10 7 8-5H4zm0 2L4 9v8h16V9z"/></svg>',
			'copy'     => '<svg viewBox="0 0 24 24" focusable="false"><path d="M8 8h12v13H8zM4 3h12v3H6v11H3V3z"/></svg>',
			'native'   => '<svg viewBox="0 0 24 24" focusable="false"><path d="m18 8-6-6-6 6h4v7h4V8zM4 13h4v6h8v-6h4v10H4z"/></svg>',
			'kakao'    => '<svg viewBox="0 0 24 24" focusable="false"><path d="M12 3C6.5 3 2 6.4 2 10.6c0 2.7 1.8 5 4.6 6.4l-1.2 4.2c-.1.4.3.7.7.5l4.9-3.2h1c5.5 0 10-3.5 10-7.9S17.5 3 12 3z"/></svg>',
		];
		return $icons[ $network ] ?? '';
	}

	public static function register_settings_page(): void {
		add_options_page(
			__( 'PSCORE Share Buttons', 'pscore-share-buttons' ),
			__( 'PSCORE Share Buttons', 'pscore-share-buttons' ),
			'manage_options',
			'pscore-share-buttons',
			[ self::class, 'render_settings_page' ]
		);
	}

	public static function register_settings(): void {
		register_setting(
			'pscore_share_buttons',
			self::OPTION_KEY,
			[
				'type'              => 'array',
				'sanitize_callback' => [ self::class, 'sanitize_settings' ],
				'default'           => self::get_default_settings(),
			]
		);
	}

	public static function sanitize_settings( $input ): array {
		$input = is_array( $input ) ? $input : [];
		$networks = isset( $input['networks'] ) && is_array( $input['networks'] ) ? $input['networks'] : [];
		$networks = array_values( array_intersect( array_keys( self::NETWORKS ), array_map( 'sanitize_key', $networks ) ) );
		$key = isset( $input['kakao_javascript_key'] ) ? preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $input['kakao_javascript_key'] ) : '';

		return [
			'networks'             => $networks,
			'kakao_javascript_key' => substr( (string) $key, 0, 100 ),
		];
	}

	public static function render_settings_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'pscore-share-buttons' ) );
		}
		$settings = self::get_settings();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'PSCORE Share Buttons', 'pscore-share-buttons' ); ?></h1>
			<p><?php esc_html_e( 'Choose the buttons displayed by the [pscore_share_buttons] shortcode.', 'pscore-share-buttons' ); ?></p>
			<form method="post" action="options.php">
				<?php settings_fields( 'pscore_share_buttons' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Enabled buttons', 'pscore-share-buttons' ); ?></th>
						<td>
							<?php foreach ( self::NETWORKS as $network => $label ) : ?>
								<label style="display:block;margin-bottom:6px;">
									<input type="checkbox" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[networks][]" value="<?php echo esc_attr( $network ); ?>" <?php checked( in_array( $network, $settings['networks'], true ) ); ?>>
									<?php echo esc_html( $label ); ?>
								</label>
							<?php endforeach; ?>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="pscore-share-kakao-key"><?php esc_html_e( 'Kakao JavaScript key', 'pscore-share-buttons' ); ?></label></th>
						<td>
							<input id="pscore-share-kakao-key" class="regular-text code" type="text" autocomplete="off" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[kakao_javascript_key]" value="<?php echo esc_attr( $settings['kakao_javascript_key'] ); ?>">
							<p class="description"><?php esc_html_e( 'Optional. KakaoTalk is hidden until a JavaScript key is saved and KakaoTalk is enabled above. Register the website domain in Kakao Developers.', 'pscore-share-buttons' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
			<h2><?php esc_html_e( 'Shortcode', 'pscore-share-buttons' ); ?></h2>
			<code>[pscore_share_buttons url="https://example.org" title="Page title" align="left"]</code>
		</div>
		<?php
	}

	private static function get_settings(): array {
		$settings = get_option( self::OPTION_KEY, [] );
		return wp_parse_args( is_array( $settings ) ? $settings : [], self::get_default_settings() );
	}

	private static function get_default_settings(): array {
		return [
			'networks'             => [ 'facebook', 'x', 'naver', 'line', 'email', 'copy', 'native' ],
			'kakao_javascript_key' => '',
		];
	}
}

PSCORE_Share_Buttons::init();
