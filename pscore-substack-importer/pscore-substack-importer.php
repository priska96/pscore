<?php
/**
 * Plugin Name: PSCORE Substack Importer
 * Description: Imports PSCORE Substack articles as WordPress posts or newsletters.
 * Version: 1.1.0
 * Requires at least: 7.1
 * Requires PHP: 8.1
 * Author: PSCORE
 * Text Domain: pscore-substack-importer
 */

defined( 'ABSPATH' ) || exit;

final class PSCORE_Substack_Importer {
	private const VERSION = '1.1.0';
	private const FEED_URL = 'https://pscore.substack.com/feed';
	private const DEFAULT_POST_TYPE = 'post';
	private const NEWSLETTER_POST_TYPE = 'newsletter';
	private const CRON_HOOK = 'pscore_substack_import_cron';
	private const OPTION_SETTINGS = 'pscore_substack_importer_settings';
	private const OPTION_LAST_RUN = 'pscore_substack_importer_last_run';
	private const META_GUID = '_pscore_substack_guid';
	private const META_SOURCE_URL = '_pscore_substack_source_url';

	public static function init(): void {
		add_action( self::CRON_HOOK, [ self::class, 'run_cron_import' ] );
		add_action( 'admin_menu', [ self::class, 'register_admin_page' ] );
		add_action( 'admin_post_pscore_substack_save_settings', [ self::class, 'save_settings' ] );
		add_action( 'admin_post_pscore_substack_import_now', [ self::class, 'import_now' ] );
	}

	public static function activate(): void {
		self::ensure_schedule();
	}

	public static function deactivate(): void {
		wp_clear_scheduled_hook( self::CRON_HOOK );
	}

	public static function register_admin_page(): void {
		add_management_page(
			__( 'PSCORE Substack Importer', 'pscore-substack-importer' ),
			__( 'Substack Importer', 'pscore-substack-importer' ),
			'manage_options',
			'pscore-substack-importer',
			[ self::class, 'render_admin_page' ],
		);
	}

	public static function render_admin_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'pscore-substack-importer' ) );
		}

		$settings = self::get_settings();
		$last_run = get_option( self::OPTION_LAST_RUN, [] );
		$notice = isset( $_GET['pscore_substack_notice'] ) ? sanitize_key( wp_unslash( $_GET['pscore_substack_notice'] ) ) : '';
		$preview_key = isset( $_GET['preview_item'] ) ? sanitize_text_field( wp_unslash( $_GET['preview_item'] ) ) : '';
		$feed_items = self::get_feed_items();
		$preview_item = null;
		if ( '' !== $preview_key && is_array( $feed_items ) ) {
			foreach ( $feed_items as $feed_item ) {
				if ( hash_equals( self::get_item_key( $feed_item ), $preview_key ) ) {
					$preview_item = $feed_item;
					break;
				}
			}
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'PSCORE Substack Importer', 'pscore-substack-importer' ); ?></h1>

			<?php if ( 'imported' === $notice ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'The Substack feed was imported successfully.', 'pscore-substack-importer' ); ?></p></div>
			<?php elseif ( 'saved' === $notice ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'pscore-substack-importer' ); ?></p></div>
			<?php elseif ( 'error' === $notice ) : ?>
				<div class="notice notice-error is-dismissible"><p><?php esc_html_e( 'The import failed. See the last import result below.', 'pscore-substack-importer' ); ?></p></div>
			<?php endif; ?>

			<p>
				<?php esc_html_e( 'Source feed:', 'pscore-substack-importer' ); ?>
				<a href="<?php echo esc_url( self::FEED_URL ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( self::FEED_URL ); ?></a>
			</p>
			<p><?php esc_html_e( 'Regular articles are imported as WordPress posts. Titles containing “newsletter” are imported as the registered newsletter post type. Existing imported content is never overwritten.', 'pscore-substack-importer' ); ?></p>

			<h2><?php esc_html_e( 'Import settings', 'pscore-substack-importer' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="pscore_substack_save_settings">
				<?php wp_nonce_field( 'pscore_substack_save_settings' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="pscore-substack-status"><?php esc_html_e( 'Status for new articles', 'pscore-substack-importer' ); ?></label></th>
						<td>
							<select id="pscore-substack-status" name="post_status">
								<option value="draft" <?php selected( $settings['post_status'], 'draft' ); ?>><?php esc_html_e( 'Draft (recommended)', 'pscore-substack-importer' ); ?></option>
								<option value="publish" <?php selected( $settings['post_status'], 'publish' ); ?>><?php esc_html_e( 'Published', 'pscore-substack-importer' ); ?></option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="pscore-substack-author"><?php esc_html_e( 'Article author', 'pscore-substack-importer' ); ?></label></th>
						<td>
							<?php
							wp_dropdown_users(
								[
									'name' => 'author_id',
									'id' => 'pscore-substack-author',
									'selected' => $settings['author_id'],
									'who' => 'authors',
								]
							);
							?>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Automatic import', 'pscore-substack-importer' ); ?></th>
						<td>
							<label><input type="checkbox" name="automatic_import" value="1" <?php checked( $settings['automatic_import'] ); ?>> <?php esc_html_e( 'Import new feed articles automatically without manual review', 'pscore-substack-importer' ); ?></label>
							<p class="description"><?php esc_html_e( 'Leave this disabled when every article must be previewed and approved first.', 'pscore-substack-importer' ); ?></p>
							<label for="pscore-substack-frequency" class="screen-reader-text"><?php esc_html_e( 'Import frequency', 'pscore-substack-importer' ); ?></label>
							<select id="pscore-substack-frequency" name="frequency">
								<option value="hourly" <?php selected( $settings['frequency'], 'hourly' ); ?>><?php esc_html_e( 'Hourly', 'pscore-substack-importer' ); ?></option>
								<option value="twicedaily" <?php selected( $settings['frequency'], 'twicedaily' ); ?>><?php esc_html_e( 'Twice daily', 'pscore-substack-importer' ); ?></option>
								<option value="daily" <?php selected( $settings['frequency'], 'daily' ); ?>><?php esc_html_e( 'Daily', 'pscore-substack-importer' ); ?></option>
							</select>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Save settings', 'pscore-substack-importer' ) ); ?>
			</form>

			<h2><?php esc_html_e( 'Available Substack articles', 'pscore-substack-importer' ); ?></h2>
			<p><?php esc_html_e( 'Review and preview the feed first. Nothing is saved until you select articles and click the import button.', 'pscore-substack-importer' ); ?></p>

			<?php if ( $preview_item ) : ?>
				<?php
				$preview_title = wp_strip_all_tags( (string) $preview_item->get_title() );
				$preview_url = esc_url_raw( (string) $preview_item->get_permalink() );
				?>
				<div id="pscore-substack-preview" class="card" style="max-width:100%; padding:20px; margin:16px 0;">
					<h2><?php echo esc_html( $preview_title ); ?></h2>
					<p>
						<strong><?php esc_html_e( 'Target:', 'pscore-substack-importer' ); ?></strong>
						<?php echo esc_html( self::get_target_post_type( $preview_title ) ); ?>
						&middot;
						<a href="<?php echo esc_url( $preview_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open original', 'pscore-substack-importer' ); ?></a>
					</p>
					<hr>
					<div><?php echo self::sanitize_content( (string) $preview_item->get_content(), $preview_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				</div>
			<?php elseif ( '' !== $preview_key ) : ?>
				<div class="notice notice-warning inline"><p><?php esc_html_e( 'The selected preview is no longer available in the current feed.', 'pscore-substack-importer' ); ?></p></div>
			<?php endif; ?>

			<?php if ( is_wp_error( $feed_items ) ) : ?>
				<div class="notice notice-error inline"><p><?php echo esc_html( $feed_items->get_error_message() ); ?></p></div>
			<?php elseif ( empty( $feed_items ) ) : ?>
				<p><?php esc_html_e( 'No articles were found in the feed.', 'pscore-substack-importer' ); ?></p>
			<?php else : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="pscore_substack_import_now">
					<?php wp_nonce_field( 'pscore_substack_import_now' ); ?>
					<table class="widefat striped">
						<thead>
							<tr>
								<td class="check-column"><input type="checkbox" id="pscore-substack-select-all" aria-label="<?php esc_attr_e( 'Select all new articles', 'pscore-substack-importer' ); ?>"></td>
								<th><?php esc_html_e( 'Article', 'pscore-substack-importer' ); ?></th>
								<th><?php esc_html_e( 'Published', 'pscore-substack-importer' ); ?></th>
								<th><?php esc_html_e( 'Target type', 'pscore-substack-importer' ); ?></th>
								<th><?php esc_html_e( 'Status', 'pscore-substack-importer' ); ?></th>
								<th><?php esc_html_e( 'Actions', 'pscore-substack-importer' ); ?></th>
							</tr>
						</thead>
						<tbody>
						<?php foreach ( $feed_items as $feed_item ) : ?>
							<?php
							$item_title = wp_strip_all_tags( (string) $feed_item->get_title() );
							$item_url = esc_url_raw( (string) $feed_item->get_permalink() );
							$item_key = self::get_item_key( $feed_item );
							$imported = self::is_item_imported( $feed_item );
							$preview_url = add_query_arg(
								[ 'page' => 'pscore-substack-importer', 'preview_item' => $item_key ],
								admin_url( 'tools.php' )
							) . '#pscore-substack-preview';
							?>
							<tr>
								<th class="check-column"><input class="pscore-substack-item" type="checkbox" name="item_ids[]" value="<?php echo esc_attr( $item_key ); ?>" <?php disabled( $imported ); ?>></th>
								<td><strong><?php echo esc_html( $item_title ); ?></strong></td>
								<td><?php echo esc_html( (string) $feed_item->get_date( 'Y-m-d H:i' ) ); ?></td>
								<td><code><?php echo esc_html( self::get_target_post_type( $item_title ) ); ?></code></td>
								<td><?php echo esc_html( $imported ? __( 'Already imported', 'pscore-substack-importer' ) : __( 'New', 'pscore-substack-importer' ) ); ?></td>
								<td>
									<a href="<?php echo esc_url( $preview_url ); ?>"><?php esc_html_e( 'Preview', 'pscore-substack-importer' ); ?></a>
									|
									<a href="<?php echo esc_url( $item_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Original', 'pscore-substack-importer' ); ?></a>
								</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
					<?php submit_button( __( 'Import selected articles', 'pscore-substack-importer' ) ); ?>
				</form>
				<script>
					document.getElementById('pscore-substack-select-all').addEventListener('change', function () {
						document.querySelectorAll('.pscore-substack-item:not(:disabled)').forEach(function (checkbox) {
							checkbox.checked = this.checked;
						}, this);
					});
				</script>
			<?php endif; ?>

			<h2><?php esc_html_e( 'Last import', 'pscore-substack-importer' ); ?></h2>
			<?php if ( is_array( $last_run ) && ! empty( $last_run['time'] ) ) : ?>
				<p><strong><?php esc_html_e( 'Time:', 'pscore-substack-importer' ); ?></strong> <?php echo esc_html( $last_run['time'] ); ?></p>
				<p><strong><?php esc_html_e( 'Created:', 'pscore-substack-importer' ); ?></strong> <?php echo esc_html( (string) ( $last_run['created'] ?? 0 ) ); ?></p>
				<p><strong><?php esc_html_e( 'Skipped:', 'pscore-substack-importer' ); ?></strong> <?php echo esc_html( (string) ( $last_run['skipped'] ?? 0 ) ); ?></p>
				<?php if ( ! empty( $last_run['message'] ) ) : ?>
					<p><strong><?php esc_html_e( 'Result:', 'pscore-substack-importer' ); ?></strong> <?php echo esc_html( $last_run['message'] ); ?></p>
				<?php endif; ?>
			<?php else : ?>
				<p><?php esc_html_e( 'No import has run yet.', 'pscore-substack-importer' ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}

	public static function save_settings(): void {
		self::require_admin_action( 'pscore_substack_save_settings' );

		$status = isset( $_POST['post_status'] ) ? sanitize_key( wp_unslash( $_POST['post_status'] ) ) : 'draft';
		$frequency = isset( $_POST['frequency'] ) ? sanitize_key( wp_unslash( $_POST['frequency'] ) ) : 'twicedaily';
		$author_id = isset( $_POST['author_id'] ) ? absint( $_POST['author_id'] ) : get_current_user_id();
		$automatic_import = isset( $_POST['automatic_import'] );

		if ( ! in_array( $status, [ 'draft', 'publish' ], true ) ) {
			$status = 'draft';
		}
		if ( ! in_array( $frequency, [ 'hourly', 'twicedaily', 'daily' ], true ) ) {
			$frequency = 'twicedaily';
		}
		if ( ! get_user_by( 'id', $author_id ) ) {
			$author_id = get_current_user_id();
		}

		update_option(
			self::OPTION_SETTINGS,
			[
				'post_status' => $status,
				'author_id' => $author_id,
				'frequency' => $frequency,
				'automatic_import' => $automatic_import,
			],
			false,
		);

		wp_clear_scheduled_hook( self::CRON_HOOK );
		self::ensure_schedule();
		self::redirect_with_notice( 'saved' );
	}

	public static function import_now(): void {
		self::require_admin_action( 'pscore_substack_import_now' );
		$item_ids = isset( $_POST['item_ids'] ) && is_array( $_POST['item_ids'] )
			? array_map( 'sanitize_text_field', wp_unslash( $_POST['item_ids'] ) )
			: [];
		if ( [] === $item_ids ) {
			self::store_last_run( 0, 0, __( 'No articles were selected.', 'pscore-substack-importer' ) );
			self::redirect_with_notice( 'error' );
		}
		$result = self::import_feed( $item_ids );
		self::redirect_with_notice( is_wp_error( $result ) ? 'error' : 'imported' );
	}

	public static function run_cron_import(): void {
		$settings = self::get_settings();
		if ( empty( $settings['automatic_import'] ) ) {
			return;
		}
		$result = self::import_feed();
		if ( is_wp_error( $result ) && defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( 'PSCORE Substack Importer: ' . $result->get_error_message() );
		}
	}

	/**
	 * @return array{created:int,skipped:int}|WP_Error
	 */
	public static function import_feed( ?array $selected_item_keys = null ) {
		$items = self::get_feed_items();
		if ( is_wp_error( $items ) ) {
			self::store_last_run( 0, 0, $items->get_error_message() );
			return $items;
		}

		$selected_lookup = null;
		if ( null !== $selected_item_keys ) {
			$selected_lookup = array_fill_keys( $selected_item_keys, true );
		}

		$created = 0;
		$skipped = 0;
		$matched = 0;
		foreach ( array_reverse( $items ) as $item ) {
			if ( null !== $selected_lookup && ! isset( $selected_lookup[ self::get_item_key( $item ) ] ) ) {
				continue;
			}
			$matched++;
			$result = self::import_item( $item );
			if ( is_wp_error( $result ) ) {
				self::store_last_run( $created, $skipped, $result->get_error_message() );
				return $result;
			}
			if ( 0 === $result ) {
				$skipped++;
			} else {
				$created++;
			}
		}

		if ( null !== $selected_lookup && 0 === $matched ) {
			$error = new WP_Error( 'pscore_substack_selection_expired', __( 'The selected articles are no longer available in the current feed. Refresh the list and try again.', 'pscore-substack-importer' ) );
			self::store_last_run( 0, 0, $error->get_error_message() );
			return $error;
		}

		self::store_last_run( $created, $skipped, __( 'Import completed successfully.', 'pscore-substack-importer' ) );
		return [ 'created' => $created, 'skipped' => $skipped ];
	}

	/**
	 * @return array<int,object>|WP_Error
	 */
	private static function get_feed_items() {
		require_once ABSPATH . WPINC . '/feed.php';

		$feed = fetch_feed( self::FEED_URL );
		if ( is_wp_error( $feed ) ) {
			return $feed;
		}

		$items = $feed->get_items( 0, 50 );
		if ( ! is_array( $items ) ) {
			return new WP_Error( 'pscore_substack_empty_feed', __( 'The Substack feed did not return any articles.', 'pscore-substack-importer' ) );
		}
		return $items;
	}

	/**
	 * @param SimplePie\Item $item Feed item.
	 * @return int|WP_Error Post ID, zero when skipped, or an error.
	 */
	private static function import_item( $item ) {
		$source_url = esc_url_raw( (string) $item->get_permalink() );
		$guid = sanitize_text_field( (string) $item->get_id( true ) );
		if ( '' === $guid ) {
			$guid = $source_url;
		}
		if ( '' === $guid || '' === $source_url ) {
			return new WP_Error( 'pscore_substack_invalid_item', __( 'A feed item has no valid GUID or URL.', 'pscore-substack-importer' ) );
		}

		if ( self::find_imported_post( $guid ) ) {
			return 0;
		}

		$title = wp_strip_all_tags( (string) $item->get_title() );
		$content = self::sanitize_content( (string) $item->get_content(), $source_url );
		$description = wp_strip_all_tags( (string) $item->get_description(), true );
		$timestamp = (int) $item->get_date( 'U' );
		$settings = self::get_settings();

		$post_data = [
			'post_type' => self::get_target_post_type( $title ),
			'post_status' => $settings['post_status'],
			'post_author' => $settings['author_id'],
			'post_title' => $title,
			'post_name' => self::get_source_slug( $source_url, $title ),
			'post_content' => $content,
			'post_excerpt' => wp_trim_words( $description, 55 ),
		];

		if ( $timestamp > 0 ) {
			$post_data['post_date_gmt'] = gmdate( 'Y-m-d H:i:s', $timestamp );
			$post_data['post_date'] = get_date_from_gmt( $post_data['post_date_gmt'] );
		}

		$post_id = wp_insert_post( wp_slash( $post_data ), true );
		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}

		update_post_meta( $post_id, self::META_GUID, $guid );
		update_post_meta( $post_id, self::META_SOURCE_URL, $source_url );
		update_post_meta( $post_id, '_rank_math_description', wp_trim_words( $description, 28, '' ) );

		if ( function_exists( 'pll_set_post_language' ) ) {
			pll_set_post_language( $post_id, 'en' );
		}

		$image_url = self::get_featured_image_url( $item );
		if ( $image_url ) {
			self::sideload_featured_image( $image_url, $post_id, $title );
		}

		return $post_id;
	}

	private static function get_target_post_type( string $title ): string {
		if ( preg_match( '/\bnewsletter\b/i', $title ) && post_type_exists( self::NEWSLETTER_POST_TYPE ) ) {
			return self::NEWSLETTER_POST_TYPE;
		}
		return self::DEFAULT_POST_TYPE;
	}

	private static function get_item_key( $item ): string {
		$identifier = (string) $item->get_id( true );
		if ( '' === $identifier ) {
			$identifier = (string) $item->get_permalink();
		}
		return hash( 'sha256', $identifier );
	}

	private static function is_item_imported( $item ): bool {
		$guid = sanitize_text_field( (string) $item->get_id( true ) );
		if ( '' === $guid ) {
			$guid = esc_url_raw( (string) $item->get_permalink() );
		}
		return '' !== $guid && (bool) self::find_imported_post( $guid );
	}

	private static function find_imported_post( string $guid ): int {
		$post_types = [ self::DEFAULT_POST_TYPE ];
		if ( post_type_exists( self::NEWSLETTER_POST_TYPE ) ) {
			$post_types[] = self::NEWSLETTER_POST_TYPE;
		}
		$existing = get_posts(
			[
				'post_type' => $post_types,
				'post_status' => 'any',
				'posts_per_page' => 1,
				'fields' => 'ids',
				'meta_key' => self::META_GUID,
				'meta_value' => $guid,
				'no_found_rows' => true,
				'suppress_filters' => true,
			],
		);
		return $existing ? (int) $existing[0] : 0;
	}

	private static function get_source_slug( string $source_url, string $title ): string {
		$path = trim( (string) wp_parse_url( $source_url, PHP_URL_PATH ), '/' );
		$source_slug = '' !== $path ? basename( $path ) : $title;
		return sanitize_title( $source_slug );
	}

	private static function sanitize_content( string $content, string $source_url ): string {
		$content = preg_replace( '#<(script|style|form|button)[^>]*>.*?</\1>#is', '', $content ) ?? $content;
		$content = wp_kses_post( $content );
		$content .= sprintf(
			'<p class="pscore-substack-source"><em>%s <a href="%s" target="_blank" rel="noopener noreferrer">%s</a></em></p>',
			esc_html__( 'Originally published on', 'pscore-substack-importer' ),
			esc_url( $source_url ),
			esc_html__( 'PSCORE on Substack', 'pscore-substack-importer' ),
		);
		return $content;
	}

	private static function get_featured_image_url( $item ): string {
		$enclosure = $item->get_enclosure();
		if ( $enclosure && $enclosure->get_link() ) {
			return esc_url_raw( (string) $enclosure->get_link() );
		}

		$content = (string) $item->get_content();
		if ( preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $matches ) ) {
			return esc_url_raw( html_entity_decode( $matches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		}
		return '';
	}

	private static function sideload_featured_image( string $url, int $post_id, string $title ): void {
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$attachment_id = media_sideload_image( $url, $post_id, $title, 'id' );
		if ( ! is_wp_error( $attachment_id ) ) {
			set_post_thumbnail( $post_id, $attachment_id );
			update_post_meta( $attachment_id, '_pscore_substack_source_url', $url );
		}
	}

	private static function get_settings(): array {
		$defaults = [
			'post_status' => 'draft',
			'author_id' => self::default_author_id(),
			'frequency' => 'twicedaily',
			'automatic_import' => false,
		];
		$settings = get_option( self::OPTION_SETTINGS, [] );
		return wp_parse_args( is_array( $settings ) ? $settings : [], $defaults );
	}

	private static function default_author_id(): int {
		$current_user_id = get_current_user_id();
		if ( $current_user_id > 0 ) {
			return $current_user_id;
		}
		$administrators = get_users( [ 'role' => 'administrator', 'number' => 1, 'fields' => 'ids' ] );
		return $administrators ? (int) $administrators[0] : 1;
	}

	private static function ensure_schedule(): void {
		$settings = self::get_settings();
		if ( empty( $settings['automatic_import'] ) ) {
			wp_clear_scheduled_hook( self::CRON_HOOK );
			return;
		}
		if ( wp_next_scheduled( self::CRON_HOOK ) ) {
			return;
		}
		$frequency = in_array( $settings['frequency'], [ 'hourly', 'twicedaily', 'daily' ], true ) ? $settings['frequency'] : 'twicedaily';
		wp_schedule_event( time() + MINUTE_IN_SECONDS, $frequency, self::CRON_HOOK );
	}

	private static function store_last_run( int $created, int $skipped, string $message ): void {
		update_option(
			self::OPTION_LAST_RUN,
			[
				'time' => wp_date( 'Y-m-d H:i:s' ),
				'created' => $created,
				'skipped' => $skipped,
				'message' => $message,
			],
			false,
		);
	}

	private static function require_admin_action( string $action ): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to perform this action.', 'pscore-substack-importer' ) );
		}
		check_admin_referer( $action );
	}

	private static function redirect_with_notice( string $notice ): void {
		$url = add_query_arg(
			[
				'page' => 'pscore-substack-importer',
				'pscore_substack_notice' => $notice,
			],
			admin_url( 'tools.php' ),
		);
		wp_safe_redirect( $url );
		exit;
	}
}

PSCORE_Substack_Importer::init();
register_activation_hook( __FILE__, [ PSCORE_Substack_Importer::class, 'activate' ] );
register_deactivation_hook( __FILE__, [ PSCORE_Substack_Importer::class, 'deactivate' ] );

