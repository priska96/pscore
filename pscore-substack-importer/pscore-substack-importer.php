<?php
/**
 * Plugin Name: PSCORE Substack Importer
 * Plugin URI: https://github.com/priska96/pscore/tree/master/pscore-substack-importer
 * Description: Imports PSCORE Substack articles as WordPress posts or newsletters.
 * Version: 1.5.1
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * Author: Priska by PSCORE
 * Author URI: https://github.com/priska96
 * Text Domain: pscore-substack-importer
 */

defined( 'ABSPATH' ) || exit;

final class PSCORE_Substack_Importer {
	private const VERSION = '1.5.1';
	private const DEFAULT_FEED_URL = 'https://pscore.substack.com/feed';
	private const DEFAULT_POST_TYPE = 'post';
	private const NEWSLETTER_POST_TYPE = 'newsletter';
	private const CRON_HOOK = 'pscore_substack_import_cron';
	private const OPTION_SETTINGS = 'pscore_substack_importer_settings';
	private const OPTION_LAST_RUN = 'pscore_substack_importer_last_run';
	private const META_GUID = '_pscore_substack_guid';
	private const META_SOURCE_URL = '_pscore_substack_source_url';
	private const META_SOURCE_KEY = '_pscore_substack_source_key';
	private const IMPORT_LOCK_PREFIX = 'pscore_substack_import_lock_';
	private const IMPORT_LOCK_TTL = 600;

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

			<p><?php esc_html_e( 'Regular articles are imported as WordPress posts. Titles containing “newsletter” are imported as the registered newsletter post type. Existing imported content is never overwritten.', 'pscore-substack-importer' ); ?></p>

			<h2><?php esc_html_e( 'Import settings', 'pscore-substack-importer' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="pscore_substack_save_settings">
				<?php wp_nonce_field( 'pscore_substack_save_settings' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="pscore-substack-feed-url"><?php esc_html_e( 'Substack feed URL', 'pscore-substack-importer' ); ?></label></th>
						<td>
							<input id="pscore-substack-feed-url" class="regular-text code" type="url" name="feed_url" value="<?php echo esc_attr( $settings['feed_url'] ); ?>" required>
							<p class="description"><?php esc_html_e( 'Enter the complete RSS feed URL, for example https://example.substack.com/feed.', 'pscore-substack-importer' ); ?></p>
						</td>
					</tr>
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
					<div><?php echo do_blocks( self::build_post_content( $preview_item, $preview_title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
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
		$feed_url = isset( $_POST['feed_url'] ) ? esc_url_raw( trim( wp_unslash( $_POST['feed_url'] ) ) ) : self::DEFAULT_FEED_URL;

		if ( ! in_array( $status, [ 'draft', 'publish' ], true ) ) {
			$status = 'draft';
		}
		if ( ! in_array( $frequency, [ 'hourly', 'twicedaily', 'daily' ], true ) ) {
			$frequency = 'twicedaily';
		}
		if ( ! get_user_by( 'id', $author_id ) ) {
			$author_id = get_current_user_id();
		}
		if ( ! wp_http_validate_url( $feed_url ) ) {
			$feed_url = self::DEFAULT_FEED_URL;
		}

		update_option(
			self::OPTION_SETTINGS,
			[
				'post_status' => $status,
				'author_id' => $author_id,
				'frequency' => $frequency,
				'automatic_import' => $automatic_import,
				'feed_url' => $feed_url,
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

		$settings = self::get_settings();
		$feed = fetch_feed( $settings['feed_url'] );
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

		$title = wp_strip_all_tags( (string) $item->get_title() );
		$timestamp = (int) $item->get_date( 'U' );
		$existing_post_id = self::find_imported_post( $guid, $source_url, $title );
		if ( $existing_post_id ) {
			self::backfill_import_identity( $existing_post_id, $guid, $source_url );
			return 0;
		}

		$lock_key = self::get_import_lock_key( $guid, $source_url );
		if ( ! self::acquire_import_lock( $lock_key ) ) {
			return 0;
		}

		// Another manual or cron request may have completed while this request
		// was waiting for the per-article lock. Always check once more.
		$existing_post_id = self::find_imported_post( $guid, $source_url, $title );
		if ( $existing_post_id ) {
			self::backfill_import_identity( $existing_post_id, $guid, $source_url );
			self::release_import_lock( $lock_key );
			return 0;
		}

		$subtitle = self::get_subtitle( $item, $title );
		$content = self::build_post_content( $item, $title );
		$description = '' !== $subtitle ? $subtitle : wp_strip_all_tags( (string) $item->get_description(), true );
		$settings = self::get_settings();

		$post_data = [
			'post_type' => self::get_target_post_type( $title ),
			'post_status' => $settings['post_status'],
			'post_author' => $settings['author_id'],
			'post_title' => $title,
			// Substack frequently shortens its own URL slug. Generate the
			// WordPress permalink from the complete article title instead.
			'post_name' => sanitize_title( $title ),
			'post_content' => $content,
			'post_excerpt' => wp_trim_words( $description, 55 ),
		];

		if ( $timestamp > 0 ) {
			$post_data['post_date_gmt'] = gmdate( 'Y-m-d H:i:s', $timestamp );
			$post_data['post_date'] = get_date_from_gmt( $post_data['post_date_gmt'] );
		}

		$post_id = wp_insert_post( wp_slash( $post_data ), true );
		if ( is_wp_error( $post_id ) ) {
			self::release_import_lock( $lock_key );
			return $post_id;
		}

		self::backfill_import_identity( $post_id, $guid, $source_url );
		update_post_meta( $post_id, '_rank_math_description', wp_trim_words( $description, 28, '' ) );

		if ( function_exists( 'pll_set_post_language' ) ) {
			pll_set_post_language( $post_id, 'en' );
		}

		$image_url = self::get_featured_image_url( $item );
		if ( $image_url ) {
			self::sideload_featured_image( $image_url, $post_id, $title );
		}

		self::release_import_lock( $lock_key );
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
		$source_url = esc_url_raw( (string) $item->get_permalink() );
		if ( '' === $guid ) {
			$guid = $source_url;
		}
		$title = wp_strip_all_tags( (string) $item->get_title() );
		return '' !== $guid && (bool) self::find_imported_post( $guid, $source_url, $title );
	}

	private static function find_imported_post( string $guid, string $source_url = '', string $title = '' ): int {
		$post_types = [ self::DEFAULT_POST_TYPE ];
		if ( post_type_exists( self::NEWSLETTER_POST_TYPE ) ) {
			$post_types[] = self::NEWSLETTER_POST_TYPE;
		}

		$meta_query = [ 'relation' => 'OR' ];
		if ( '' !== $guid ) {
			$meta_query[] = [
				'key' => self::META_GUID,
				'value' => $guid,
			];
		}
		if ( '' !== $source_url ) {
			$meta_query[] = [
				'key' => self::META_SOURCE_URL,
				'value' => $source_url,
			];
			$meta_query[] = [
				'key' => self::META_SOURCE_KEY,
				'value' => self::normalize_source_url( $source_url ),
			];
		}

		$existing = get_posts(
			[
				'post_type' => $post_types,
				'post_status' => 'any',
				'posts_per_page' => 1,
				'fields' => 'ids',
				'meta_query' => $meta_query,
				'no_found_rows' => true,
				'suppress_filters' => true,
			],
		);
		if ( $existing ) {
			return (int) $existing[0];
		}

		// Older importer versions or manually migrated posts may not have the
		// source metadata. Substack's URL slug is a stable secondary identity.
		$source_slug = self::get_source_slug( $source_url, $title );
		if ( '' !== $source_slug ) {
			$existing_post = get_page_by_path( $source_slug, OBJECT, $post_types );
			if ( $existing_post instanceof WP_Post && 'trash' !== $existing_post->post_status ) {
				return (int) $existing_post->ID;
			}
		}

		return 0;
	}

	private static function normalize_source_url( string $source_url ): string {
		$parts = wp_parse_url( $source_url );
		if ( ! is_array( $parts ) || empty( $parts['host'] ) ) {
			return untrailingslashit( $source_url );
		}

		$scheme = isset( $parts['scheme'] ) ? strtolower( $parts['scheme'] ) : 'https';
		$host = strtolower( $parts['host'] );
		$path = isset( $parts['path'] ) ? '/' . ltrim( $parts['path'], '/' ) : '';
		return untrailingslashit( $scheme . '://' . $host . $path );
	}

	private static function backfill_import_identity( int $post_id, string $guid, string $source_url ): void {
		update_post_meta( $post_id, self::META_GUID, $guid );
		update_post_meta( $post_id, self::META_SOURCE_URL, $source_url );
		update_post_meta( $post_id, self::META_SOURCE_KEY, self::normalize_source_url( $source_url ) );
	}

	private static function get_import_lock_key( string $guid, string $source_url ): string {
		return self::IMPORT_LOCK_PREFIX . md5( $guid . '|' . self::normalize_source_url( $source_url ) );
	}

	private static function acquire_import_lock( string $lock_key ): bool {
		$now = time();
		if ( add_option( $lock_key, $now, '', false ) ) {
			return true;
		}

		$created_at = (int) get_option( $lock_key, 0 );
		if ( $created_at && ( $now - $created_at ) < self::IMPORT_LOCK_TTL ) {
			return false;
		}

		delete_option( $lock_key );
		return add_option( $lock_key, $now, '', false );
	}

	private static function release_import_lock( string $lock_key ): void {
		delete_option( $lock_key );
	}

	private static function get_source_slug( string $source_url, string $title ): string {
		$path = trim( (string) wp_parse_url( $source_url, PHP_URL_PATH ), '/' );
		$source_slug = '' !== $path ? basename( $path ) : $title;
		return sanitize_title( $source_slug );
	}

	private static function build_post_content( $item, string $title ): string {
		$subtitle = self::get_subtitle( $item, $title );
		$content = self::convert_html_to_blocks( (string) $item->get_content() );
		if ( '' !== $subtitle ) {
			$content = '<!-- wp:heading {"level":3} -->' . "\n"
				. '<h3 class="wp-block-heading">' . esc_html( $subtitle ) . '</h3>' . "\n"
				. '<!-- /wp:heading -->' . "\n\n" . $content;
		}
		return $content;
	}

	private static function convert_html_to_blocks( string $html ): string {
		$html = preg_replace( '#<(script|style|form)[^>]*>.*?</\1>#is', '', $html ) ?? $html;
		$html = wp_kses_post( $html );
		if ( '' === trim( $html ) ) {
			return '';
		}
		if ( ! class_exists( 'DOMDocument' ) ) {
			$text = trim( wp_strip_all_tags( $html ) );
			return '' === $text ? '' : self::paragraph_block( esc_html( $text ) );
		}

		$document = new DOMDocument( '1.0', 'UTF-8' );
		$previous = libxml_use_internal_errors( true );
		$loaded = $document->loadHTML(
			'<?xml encoding="UTF-8"><div id="pscore-substack-root">' . $html . '</div>',
			LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
		);
		libxml_clear_errors();
		libxml_use_internal_errors( $previous );
		if ( ! $loaded ) {
			return self::paragraph_block( esc_html( trim( wp_strip_all_tags( $html ) ) ) );
		}

		$xpath = new DOMXPath( $document );
		$roots = $xpath->query( '//*[@id="pscore-substack-root"]' );
		$root = $roots && $roots->length ? $roots->item( 0 ) : $document->documentElement;
		return trim( self::convert_child_nodes_to_blocks( $root ) );
	}

	private static function convert_child_nodes_to_blocks( $parent ): string {
		$nodes = [];
		foreach ( $parent->childNodes as $child ) {
			$nodes[] = $child;
		}

		$blocks = [];
		$count = count( $nodes );
		for ( $index = 0; $index < $count; $index++ ) {
			$node = $nodes[ $index ];
			if ( XML_TEXT_NODE === $node->nodeType ) {
				$text = trim( $node->textContent );
				if ( '' !== $text ) {
					$blocks[] = self::paragraph_block( esc_html( $text ) );
				}
				continue;
			}
			if ( XML_ELEMENT_NODE !== $node->nodeType ) {
				continue;
			}

			if ( self::is_image_container( $node ) ) {
				$caption = self::get_embedded_caption( $node );
				$caption_index = self::next_element_index( $nodes, $index + 1 );
				if ( null !== $caption_index && self::is_image_credit_node( $nodes[ $caption_index ] ) ) {
					$caption = trim( $nodes[ $caption_index ]->textContent );
					$index = $caption_index;
				}
				$image_block = self::image_block_from_node( $node, $caption );
				if ( '' !== $image_block ) {
					$blocks[] = $image_block;
				}
				continue;
			}

			$block = self::convert_node_to_blocks( $node );
			if ( '' !== $block ) {
				$blocks[] = $block;
			}
		}
		return implode( "\n\n", $blocks );
	}

	private static function convert_node_to_blocks( $node ): string {
		$tag = strtolower( $node->nodeName );
		$class = $node->hasAttribute( 'class' ) ? $node->getAttribute( 'class' ) : '';
		if ( preg_match( '/(^|\s)callout-block(\s|$)/', $class ) ) {
			$text = trim( preg_replace( '/\s+/u', ' ', $node->textContent ) ?? $node->textContent );
			return '' === $text ? '' : self::paragraph_block( '<em>' . esc_html( $text ) . '</em>', 'center' );
		}

		if ( 'p' === $tag ) {
			$inner = self::clean_inline_html( self::inner_html( $node ) );
			if ( '' === trim( wp_strip_all_tags( $inner ) ) && false === stripos( $inner, '<a ' ) ) {
				return '';
			}
			$align = self::node_alignment( $node );
			return self::paragraph_block( $inner, $align );
		}

		if ( preg_match( '/^h([1-6])$/', $tag, $matches ) ) {
			$level = (int) $matches[1];
			$inner = self::clean_inline_html( self::inner_html( $node ) );
			$attributes = 2 === $level ? '' : ' {"level":' . $level . '}';
			return '<!-- wp:heading' . $attributes . ' -->' . "\n"
				. '<h' . $level . ' class="wp-block-heading">' . $inner . '</h' . $level . '>' . "\n"
				. '<!-- /wp:heading -->';
		}

		if ( in_array( $tag, [ 'ul', 'ol' ], true ) ) {
			$list = self::clean_list_html( $node );
			$ordered = 'ol' === $tag;
			return '<!-- wp:list' . ( $ordered ? ' {"ordered":true}' : '' ) . ' -->' . "\n"
				. $list . "\n<!-- /wp:list -->";
		}

		if ( 'blockquote' === $tag ) {
			$inner_blocks = self::convert_child_nodes_to_blocks( $node );
			if ( '' === $inner_blocks ) {
				$inner_blocks = '<p>' . esc_html( trim( $node->textContent ) ) . '</p>';
			} else {
				$inner_blocks = preg_replace( '/<!--\s*\/?wp:paragraph[^>]*-->\s*/', '', $inner_blocks ) ?? $inner_blocks;
			}
			return '<!-- wp:quote -->' . "\n<blockquote class=\"wp-block-quote\">" . $inner_blocks . "</blockquote>\n<!-- /wp:quote -->";
		}

		if ( 'hr' === $tag ) {
			return "<!-- wp:separator -->\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n<!-- /wp:separator -->";
		}

		if ( 'table' === $tag ) {
			$table = wp_kses_post( $node->ownerDocument->saveHTML( $node ) );
			return "<!-- wp:table -->\n<figure class=\"wp-block-table\">{$table}</figure>\n<!-- /wp:table -->";
		}

		if ( 'iframe' === $tag && $node->hasAttribute( 'src' ) ) {
			$url = esc_url( $node->getAttribute( 'src' ) );
			return '' === $url ? '' : self::paragraph_block( '<a href="' . $url . '">' . esc_html( $url ) . '</a>' );
		}

		if ( in_array( $tag, [ 'a', 'button' ], true ) ) {
			return self::paragraph_block( self::clean_inline_html( $node->ownerDocument->saveHTML( $node ) ) );
		}

		return self::convert_child_nodes_to_blocks( $node );
	}

	private static function paragraph_block( string $inner_html, string $align = '' ): string {
		if ( 'center' === $align || 'right' === $align || 'left' === $align ) {
			return '<!-- wp:paragraph {"align":"' . $align . '"} -->' . "\n"
				. '<p class="has-text-align-' . $align . '">' . $inner_html . '</p>' . "\n"
				. '<!-- /wp:paragraph -->';
		}
		return "<!-- wp:paragraph -->\n<p>{$inner_html}</p>\n<!-- /wp:paragraph -->";
	}

	private static function inner_html( $node ): string {
		$html = '';
		foreach ( $node->childNodes as $child ) {
			$html .= $node->ownerDocument->saveHTML( $child );
		}
		return $html;
	}

	private static function clean_inline_html( string $html ): string {
		$html = preg_replace( '#</?span\b[^>]*>#i', '', $html ) ?? $html;
		$allowed = [
			'a' => [ 'href' => true, 'target' => true, 'rel' => true, 'title' => true ],
			'br' => [],
			'code' => [],
			'em' => [],
			's' => [],
			'strong' => [],
			'sub' => [],
			'sup' => [],
		];
		return trim( wp_kses( $html, $allowed ) );
	}

	private static function node_alignment( $node ): string {
		$style = $node->hasAttribute( 'style' ) ? $node->getAttribute( 'style' ) : '';
		if ( preg_match( '/text-align\s*:\s*(left|center|right)/i', $style, $matches ) ) {
			return strtolower( $matches[1] );
		}
		return '';
	}

	private static function is_image_container( $node ): bool {
		$tag = strtolower( $node->nodeName );
		if ( in_array( $tag, [ 'img', 'picture', 'figure' ], true ) ) {
			return null !== self::find_first_image( $node );
		}
		$class = $node->hasAttribute( 'class' ) ? $node->getAttribute( 'class' ) : '';
		if ( preg_match( '/(^|\s)(captioned-image-container|image-link|image2-inset)(\s|$)/', $class ) ) {
			return null !== self::find_first_image( $node );
		}
		return false;
	}

	private static function find_first_image( $node ) {
		if ( XML_ELEMENT_NODE === $node->nodeType && 'img' === strtolower( $node->nodeName ) ) {
			return $node;
		}
		foreach ( $node->getElementsByTagName( 'img' ) as $image ) {
			return $image;
		}
		return null;
	}

	private static function image_block_from_node( $node, string $caption = '' ): string {
		$image = self::find_first_image( $node );
		if ( ! $image || ! $image->hasAttribute( 'src' ) ) {
			return '';
		}
		$src = esc_url( html_entity_decode( $image->getAttribute( 'src' ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		if ( '' === $src ) {
			return '';
		}
		$alt = $image->hasAttribute( 'alt' ) ? $image->getAttribute( 'alt' ) : '';
		$img = '<img src="' . $src . '" alt="' . esc_attr( $alt ) . '"/>';
		$caption_html = '' !== trim( $caption )
			? '<figcaption class="wp-element-caption">' . esc_html( trim( $caption ) ) . '</figcaption>'
			: '';
		return '<!-- wp:image {"align":"center","sizeSlug":"full"} -->' . "\n"
			. '<figure class="wp-block-image aligncenter size-full">' . $img . $caption_html . '</figure>' . "\n"
			. '<!-- /wp:image -->';
	}

	private static function get_embedded_caption( $node ): string {
		foreach ( $node->getElementsByTagName( 'figcaption' ) as $caption ) {
			return trim( $caption->textContent );
		}
		return '';
	}

	private static function is_image_credit_node( $node ): bool {
		if ( XML_ELEMENT_NODE !== $node->nodeType || 'p' !== strtolower( $node->nodeName ) ) {
			return false;
		}
		$text = trim( preg_replace( '/\s+/u', ' ', $node->textContent ) ?? $node->textContent );
		return 1 === preg_match( '/^(?:image|photo|picture)?\s*(?:source|credit|credits)\s*[:：\-]|^(?:image|photo)\s+by\b|^©/iu', $text );
	}

	private static function next_element_index( array $nodes, int $start ): ?int {
		$count = count( $nodes );
		for ( $index = $start; $index < $count; $index++ ) {
			if ( XML_TEXT_NODE === $nodes[ $index ]->nodeType && '' === trim( $nodes[ $index ]->textContent ) ) {
				continue;
			}
			return XML_ELEMENT_NODE === $nodes[ $index ]->nodeType ? $index : null;
		}
		return null;
	}

	private static function clean_list_html( $node ): string {
		$tag = 'ol' === strtolower( $node->nodeName ) ? 'ol' : 'ul';
		$items = [];
		foreach ( $node->childNodes as $child ) {
			if ( XML_ELEMENT_NODE === $child->nodeType && 'li' === strtolower( $child->nodeName ) ) {
				$items[] = '<li>' . self::clean_inline_html( self::inner_html( $child ) ) . '</li>';
			}
		}
		return '<' . $tag . ' class="wp-block-list">' . implode( '', $items ) . '</' . $tag . '>';
	}

	private static function get_subtitle( $item, string $title ): string {
		$subtitle = html_entity_decode(
			wp_strip_all_tags( (string) $item->get_description(), true ),
			ENT_QUOTES | ENT_HTML5,
			get_bloginfo( 'charset' ) ?: 'UTF-8'
		);
		$subtitle = trim( preg_replace( '/\s+/u', ' ', $subtitle ) ?? $subtitle );
		return 0 === strcasecmp( $subtitle, trim( $title ) ) ? '' : $subtitle;
	}

	private static function get_featured_image_url( $item ): string {
		$content = (string) $item->get_content();
		if ( preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $matches ) ) {
			return esc_url_raw( html_entity_decode( $matches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		}

		$enclosure = $item->get_enclosure();
		if ( $enclosure && $enclosure->get_link() ) {
			return esc_url_raw( (string) $enclosure->get_link() );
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
			'feed_url' => self::DEFAULT_FEED_URL,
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

