<?php

if (!defined('ABSPATH')) {
    exit;
}

class PSCORE_Content_Approval_Admin {
    private $plugin;

    public function __construct($plugin) {
        $this->plugin = $plugin;
        add_action('admin_menu', array($this, 'register_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('elementor/editor/after_enqueue_scripts', array($this, 'enqueue_elementor_assets'));
        add_action('elementor/editor/after_enqueue_styles', array($this, 'enqueue_elementor_styles'));
        add_action('admin_notices', array($this, 'render_notices'));
        add_action('add_meta_boxes', array($this, 'register_reason_meta_box'));
        add_action('wp_dashboard_setup', array($this, 'register_dashboard_widget'));
        add_action('admin_post_pca_approve_request', array($this, 'approve'));
        add_action('admin_post_pca_reject_request', array($this, 'reject'));
        add_action('admin_post_pca_delete_requests', array($this, 'delete_requests'));
        add_action('admin_post_pca_save_settings', array($this, 'save_settings'));
    }

    public function register_menu() {
        $menu_label = __('Content Approvals', 'pscore-content-approval');

        if (current_user_can('manage_options')) {
            $pending_count = $this->get_status_count('pca_pending');
            if ($pending_count > 0) {
                $menu_label .= sprintf(
                    ' <span class="awaiting-mod count-%1$d"><span class="pending-count">%2$s</span></span>',
                    $pending_count,
                    esc_html(number_format_i18n($pending_count))
                );
            }
        }

        add_menu_page(
            __('Content Approvals', 'pscore-content-approval'),
            $menu_label,
            'manage_options',
            PSCORE_Content_Approval::MENU_SLUG,
            array($this, 'render_list_page'),
            'dashicons-shield-alt',
            null
        );

        add_submenu_page(
            PSCORE_Content_Approval::MENU_SLUG,
            __('Approval Settings', 'pscore-content-approval'),
            __('Settings', 'pscore-content-approval'),
            'manage_options',
            'pscore-content-approval-settings',
            array($this, 'render_settings_page')
        );
    }

    public function enqueue_assets($hook) {
        $plugin_page = false !== strpos($hook, PSCORE_Content_Approval::MENU_SLUG)
            || false !== strpos($hook, 'pscore-content-approval-settings');
        $editor_page = in_array($hook, array('post.php', 'post-new.php'), true);

        if ($plugin_page || $editor_page) {
            wp_enqueue_style(
                'pscore-content-approval',
                PSCORE_CONTENT_APPROVAL_URL . 'assets/admin.css',
                array(),
                PSCORE_CONTENT_APPROVAL_VERSION
            );
        }

        if (false !== strpos($hook, PSCORE_Content_Approval::MENU_SLUG) && isset($_GET['approval_id'])) {
            $active_view = isset($_GET['view']) ? sanitize_key(wp_unslash($_GET['view'])) : 'compare';
            if ('technical' === $active_view) {
                wp_enqueue_script(
                    'pscore-content-approval-tech-diff',
                    PSCORE_CONTENT_APPROVAL_URL . 'assets/tech-diff.js',
                    array(),
                    PSCORE_CONTENT_APPROVAL_VERSION,
                    true
                );
                wp_localize_script('pscore-content-approval-tech-diff', 'PCA_TECH_DIFF_CONFIG', array(
                    'contextLines' => 10,
                    'labels'       => array(
                        'showLines'      => __('Show', 'pscore-content-approval'),
                        'unchangedLines' => __('unchanged lines', 'pscore-content-approval'),
                        'hideUnchanged'  => __('Hide unchanged lines', 'pscore-content-approval'),
                        'expandUp'       => __('Show 10 lines above', 'pscore-content-approval'),
                        'expandDown'     => __('Show 10 lines below', 'pscore-content-approval'),
                        'expandAll'      => __('Expand all unchanged lines', 'pscore-content-approval'),
                        'collapseAll'    => __('Collapse unchanged lines (10-line context)', 'pscore-content-approval'),
                        'noChanges'      => __('0 changes', 'pscore-content-approval'),
                        'changeSingular' => __('change', 'pscore-content-approval'),
                        'changesPlural'  => __('changes', 'pscore-content-approval'),
                        'changeLabel'    => __('Change', 'pscore-content-approval'),
                    ),
                ));
            } else {
                wp_enqueue_script(
                    'pscore-content-approval-compare',
                    PSCORE_CONTENT_APPROVAL_URL . 'assets/compare.js',
                    array(),
                    PSCORE_CONTENT_APPROVAL_VERSION,
                    true
                );
                wp_localize_script('pscore-content-approval-compare', 'PCA_COMPARE_CONFIG', array(
                    'labels' => array(
                        'added'            => __('Added', 'pscore-content-approval'),
                        'removed'          => __('Removed', 'pscore-content-approval'),
                        'changed'          => __('Changed', 'pscore-content-approval'),
                        'imageChanged'     => __('Image changed', 'pscore-content-approval'),
                        'linkChanged'      => __('Link changed', 'pscore-content-approval'),
                        'bgChanged'        => __('Background changed', 'pscore-content-approval'),
                        'oldLink'          => __('Current link', 'pscore-content-approval'),
                        'newLink'          => __('Proposed link', 'pscore-content-approval'),
                        'changedLower'     => __('changed', 'pscore-content-approval'),
                        'addedLower'       => __('added', 'pscore-content-approval'),
                        'removedLower'     => __('removed', 'pscore-content-approval'),
                        'imagesLower'      => __('image(s)', 'pscore-content-approval'),
                        'noVisualChanges'  => __('No visual differences detected in rendered content', 'pscore-content-approval'),
                        'crossOriginError' => __('Unable to inspect preview frames.', 'pscore-content-approval'),
                        'previewError'     => __('Preview failed to render', 'pscore-content-approval'),
                        'currentSide'      => __('Current version', 'pscore-content-approval'),
                        'proposedSide'     => __('Proposed version', 'pscore-content-approval'),
                    ),
                ));
            }
        }

        if (!$editor_page) {
            return;
        }

        $screen = get_current_screen();
        if (!$screen || !$this->plugin->current_user_is_moderated()) {
            return;
        }
        if (!in_array($screen->post_type, $this->plugin->get_moderated_post_types(), true)) {
            return;
        }

        $post_id = absint($_GET['post'] ?? 0);
        $is_block = function_exists('use_block_editor_for_post_type') && use_block_editor_for_post_type($screen->post_type);
        $deps = $is_block
            ? array('jquery', 'wp-plugins', 'wp-edit-post', 'wp-components', 'wp-data', 'wp-element', 'wp-api-fetch')
            : array('jquery');

        wp_enqueue_script(
            'pscore-content-approval',
            PSCORE_CONTENT_APPROVAL_URL . 'assets/admin.js',
            $deps,
            PSCORE_CONTENT_APPROVAL_VERSION,
            true
        );
        wp_localize_script(
            'pscore-content-approval',
            'PSCORE_CONTENT_APPROVAL',
            $this->build_js_config($post_id, $is_block)
        );
    }

    public function enqueue_elementor_styles() {
        if (!$this->plugin->current_user_is_moderated()) {
            return;
        }

        wp_enqueue_style(
            'pscore-content-approval-elementor',
            PSCORE_CONTENT_APPROVAL_URL . 'assets/admin.css',
            array(),
            PSCORE_CONTENT_APPROVAL_VERSION
        );
    }

    public function enqueue_elementor_assets() {
        if (!$this->plugin->current_user_is_moderated()) {
            return;
        }

        $post_id = absint($_GET['post'] ?? 0);
        if ($post_id && !in_array(get_post_type($post_id), $this->plugin->get_moderated_post_types(), true)) {
            return;
        }

        wp_enqueue_script(
            'pscore-content-approval-elementor',
            PSCORE_CONTENT_APPROVAL_URL . 'assets/admin.js',
            array('jquery'),
            PSCORE_CONTENT_APPROVAL_VERSION,
            true
        );
        wp_localize_script(
            'pscore-content-approval-elementor',
            'PSCORE_CONTENT_APPROVAL',
            $this->build_js_config($post_id, false)
        );
    }

    private function build_js_config($post_id, $is_block_editor) {
        $post = $post_id ? get_post($post_id) : null;

        return array(
            'reasonKey'         => PSCORE_Content_Approval::REASON_KEY,
            'isBlockEditor'     => (bool) $is_block_editor,
            'postId'            => $post ? (int) $post->ID : 0,
            'postTitle'         => $post ? (string) $post->post_title : '',
            'postStatus'        => $post ? (string) $post->post_status : 'draft',
            'reasonRequired'    => __('Please explain what you changed and why.', 'pscore-content-approval'),
            'submitForReview'   => __('Submit changes for approval', 'pscore-content-approval'),
            'modalIntro'        => __('Your changes will be reviewed by an administrator before they are published.', 'pscore-content-approval'),
            'contentLabel'      => __('Content', 'pscore-content-approval'),
            'untitledLabel'     => __('Untitled', 'pscore-content-approval'),
            'fieldLabel'        => __('What did you change and why?', 'pscore-content-approval'),
            'placeholder'       => __('Describe what you changed and why...', 'pscore-content-approval'),
            'panelHelp'         => __('The current published version will remain unchanged until your changes are approved.', 'pscore-content-approval'),
            'cancelLabel'       => __('Cancel', 'pscore-content-approval'),
            'submitButtonLabel' => __('Submit for approval', 'pscore-content-approval'),
            'submittedMessage'  => __('Your changes were submitted for administrator approval. The currently published version remains unchanged.', 'pscore-content-approval'),
        );
    }

    public function register_reason_meta_box($post_type) {
        if (!in_array($post_type, $this->plugin->get_moderated_post_types(), true)
            || !$this->plugin->current_user_is_moderated()
            || (function_exists('use_block_editor_for_post_type') && use_block_editor_for_post_type($post_type))) {
            return;
        }

        add_meta_box(
            'pscore-content-approval-reason',
            __('Content approval', 'pscore-content-approval'),
            array($this, 'render_reason_meta_box'),
            $post_type,
            'side',
            'high'
        );
    }

    public function render_reason_meta_box() {
        wp_nonce_field('pca_save_reason', 'pca_reason_nonce');
        ?>
        <p><?php esc_html_e('Your published content stays unchanged until an administrator approves this request.', 'pscore-content-approval'); ?></p>
        <label for="pscore-approval-reason"><?php esc_html_e('What changed and why?', 'pscore-content-approval'); ?></label>
        <textarea id="pscore-approval-reason" name="<?php echo esc_attr(PSCORE_Content_Approval::REASON_KEY); ?>" rows="5" style="width:100%" required></textarea>
        <?php
    }

    public function render_notices() {
        $user_id = get_current_user_id();
        $notice = $user_id ? get_transient('pca_notice_' . $user_id) : false;
        if (!$notice) {
            return;
        }
        delete_transient('pca_notice_' . $user_id);
        ?>
        <div class="notice notice-<?php echo esc_attr($notice['type']); ?> is-dismissible">
            <p><?php echo esc_html($notice['message']); ?></p>
        </div>
        <?php
    }

    public function register_dashboard_widget() {
        if (!current_user_can('manage_options')) {
            return;
        }

        wp_add_dashboard_widget(
            'pscore-content-approvals-widget',
            __('PSCORE Content Approvals', 'pscore-content-approval'),
            array($this, 'render_dashboard_widget')
        );
    }

    public function render_dashboard_widget() {
        $pending = $this->get_status_count('pca_pending');
        ?>
        <p><strong><?php echo esc_html(number_format_i18n($pending)); ?></strong>
            <?php esc_html_e('content changes are waiting for approval.', 'pscore-content-approval'); ?></p>
        <p><a class="button button-primary" href="<?php echo esc_url(admin_url('admin.php?page=' . PSCORE_Content_Approval::MENU_SLUG)); ?>">
            <?php esc_html_e('Review approval requests', 'pscore-content-approval'); ?>
        </a></p>
        <?php
    }

    public function render_list_page() {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to access this page.', 'pscore-content-approval'));
        }

        $approval_id = isset($_GET['approval_id']) ? absint($_GET['approval_id']) : 0;
        if ($approval_id) {
            $this->render_detail_page($approval_id);
            return;
        }

        $status = isset($_GET['status']) ? sanitize_key(wp_unslash($_GET['status'])) : 'pca_pending';
        if (!in_array($status, array('pca_pending', 'pca_approved', 'pca_rejected'), true)) {
            $status = 'pca_pending';
        }

        $can_delete = in_array($status, array('pca_approved', 'pca_rejected'), true);
        $paged = isset($_GET['paged']) ? max(1, absint($_GET['paged'])) : 1;
        $per_page = 25;

        $query_args = array(
            'post_type'      => PSCORE_Content_Approval::POST_TYPE,
            'post_status'    => $status,
            'posts_per_page' => $per_page,
            'paged'          => $paged,
            'orderby'        => 'date',
            'order'          => 'DESC',
        );

        $query = new WP_Query($query_args);
        $requests = $query->posts;
        $total_pages = (int) $query->max_num_pages;
        $colspan = $can_delete ? 7 : 6;

        ?>
        <div class="wrap pca-wrap">
            <h1><?php esc_html_e('Content Approvals', 'pscore-content-approval'); ?></h1>
            <p><?php esc_html_e('Editors submit changes here automatically. Published content is only replaced after an administrator approves the request.', 'pscore-content-approval'); ?></p>
            <?php $this->render_status_tabs($status); ?>
            <?php if ($can_delete) : ?>
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="pca-delete-form">
                    <?php wp_nonce_field('pca_delete_requests'); ?>
                    <input type="hidden" name="action" value="pca_delete_requests">
                    <input type="hidden" name="return_status" value="<?php echo esc_attr($status); ?>">
                    <div class="tablenav top pca-bulk-bar">
                        <div class="alignleft actions bulkactions">
                            <label for="pca-bulk-action-selector" class="screen-reader-text"><?php esc_html_e('Select bulk action', 'pscore-content-approval'); ?></label>
                            <select name="bulk_action" id="pca-bulk-action-selector">
                                <option value=""><?php esc_html_e('Bulk actions', 'pscore-content-approval'); ?></option>
                                <option value="delete"><?php esc_html_e('Delete permanently', 'pscore-content-approval'); ?></option>
                            </select>
                            <button type="submit" class="button action" id="pca-bulk-apply"><?php esc_html_e('Apply', 'pscore-content-approval'); ?></button>
                        </div>
                    </div>
            <?php endif; ?>
            <table class="widefat striped pca-table">
                <thead>
                <tr>
                    <?php if ($can_delete) : ?>
                        <td class="manage-column column-cb check-column">
                            <input type="checkbox" id="pca-select-all" aria-label="<?php esc_attr_e('Select all requests', 'pscore-content-approval'); ?>">
                        </td>
                    <?php endif; ?>
                    <th><?php esc_html_e('Content', 'pscore-content-approval'); ?></th>
                    <th><?php esc_html_e('Status', 'pscore-content-approval'); ?></th>
                    <th><?php esc_html_e('Submitted by', 'pscore-content-approval'); ?></th>
                    <th><?php esc_html_e('Reason', 'pscore-content-approval'); ?></th>
                    <th><?php esc_html_e('Date', 'pscore-content-approval'); ?></th>
                    <th><?php esc_html_e('Action', 'pscore-content-approval'); ?></th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($requests)) : ?>
                    <tr><td colspan="<?php echo esc_attr($colspan); ?>"><?php esc_html_e('No requests found.', 'pscore-content-approval'); ?></td></tr>
                <?php else : ?>
                    <?php foreach ($requests as $request) : ?>
                        <?php
                        $target_id = absint(get_post_meta($request->ID, '_pca_target_id', true));
                        $target = $target_id ? get_post($target_id) : null;
                        $type_object = $target ? get_post_type_object($target->post_type) : null;
                        $meta_parts = array($type_object ? $type_object->labels->singular_name : __('Deleted content', 'pscore-content-approval'));
                        $language = $target ? $this->plugin->get_post_language_label($target->ID) : '';
                        if ('' !== $language) {
                            $meta_parts[] = $language;
                        }
                        $source = (string) get_post_meta($request->ID, '_pca_request_source', true);
                        if ('' !== $source) {
                            $meta_parts[] = $this->format_source_label($source);
                        }
                        $author = get_user_by('id', (int) $request->post_author);
                        $detail_url = admin_url('admin.php?page=' . PSCORE_Content_Approval::MENU_SLUG . '&approval_id=' . $request->ID);
                        $preview_url = $target ? $this->plugin->get_preview_url($request->ID) : '';
                        ?>
                        <tr>
                            <?php if ($can_delete) : ?>
                                <th scope="row" class="check-column">
                                    <input type="checkbox" class="pca-row-cb" name="approval_ids[]" value="<?php echo esc_attr($request->ID); ?>" aria-label="<?php echo esc_attr(sprintf(__('Select request %d', 'pscore-content-approval'), $request->ID)); ?>">
                                </th>
                            <?php endif; ?>
                            <td>
                                <strong><?php echo esc_html($target ? $target->post_title : $request->post_title); ?></strong><br>
                                <span class="description"><?php echo esc_html(implode(' · ', $meta_parts)); ?></span>
                            </td>
                            <td><?php echo $this->render_status_badge($request->post_status); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
                            <td><?php echo esc_html($author ? $author->display_name : __('Unknown', 'pscore-content-approval')); ?></td>
                            <td><?php echo esc_html(wp_trim_words($request->post_content, 24)); ?></td>
                            <td><?php echo esc_html(get_date_from_gmt($request->post_date_gmt, get_option('date_format') . ' ' . get_option('time_format'))); ?></td>
                            <td>
                                <div class="pca-row-actions">
                                    <?php if ($preview_url) : ?>
                                        <a class="button button-small" href="<?php echo esc_url($preview_url); ?>" target="_blank" rel="noopener"><?php esc_html_e('Preview', 'pscore-content-approval'); ?></a>
                                    <?php endif; ?>
                                    <a class="button button-small<?php echo 'pca_pending' === $status ? ' button-primary' : ''; ?>" href="<?php echo esc_url($detail_url); ?>">
                                        <?php echo 'pca_pending' === $status ? esc_html__('Review', 'pscore-content-approval') : esc_html__('View', 'pscore-content-approval'); ?>
                                    </a>
                                    <?php if ($can_delete) : ?>
                                        <button type="submit" name="single_approval_id" value="<?php echo esc_attr($request->ID); ?>" class="button button-small pca-btn-delete" data-pca-single-delete="1">
                                            <?php esc_html_e('Delete', 'pscore-content-approval'); ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
            <?php if ($can_delete) : ?>
                </form>
                <script>
                    (function () {
                        var form = document.getElementById('pca-delete-form');
                        var selectAll = document.getElementById('pca-select-all');
                        var singleClicked = false;
                        if (!form) { return; }
                        if (selectAll) {
                            selectAll.addEventListener('change', function () {
                                var boxes = form.querySelectorAll('.pca-row-cb');
                                for (var i = 0; i < boxes.length; i++) {
                                    boxes[i].checked = selectAll.checked;
                                }
                            });
                        }
                        form.addEventListener('click', function (e) {
                            var btn = e.target && e.target.closest ? e.target.closest('[data-pca-single-delete]') : null;
                            singleClicked = !!btn;
                        });
                        form.addEventListener('submit', function (e) {
                            if (singleClicked) {
                                singleClicked = false;
                                if (!window.confirm(<?php echo wp_json_encode(__('Permanently delete this request from the database? This cannot be undone.', 'pscore-content-approval')); ?>)) {
                                    e.preventDefault();
                                }
                                return;
                            }
                            var action = (document.getElementById('pca-bulk-action-selector') || {}).value || '';
                            if (action !== 'delete') {
                                e.preventDefault();
                                return;
                            }
                            var checked = form.querySelectorAll('.pca-row-cb:checked').length;
                            if (!checked) {
                                e.preventDefault();
                                window.alert(<?php echo wp_json_encode(__('Please select at least one request to delete.', 'pscore-content-approval')); ?>);
                                return;
                            }
                            if (!window.confirm(<?php echo wp_json_encode(__('Permanently delete the selected requests from the database? This cannot be undone.', 'pscore-content-approval')); ?>)) {
                                e.preventDefault();
                            }
                        });
                    })();
                </script>
            <?php endif; ?>
            <?php if ($total_pages > 1) : ?>
                <div class="tablenav bottom">
                    <div class="tablenav-pages">
                        <?php
                        echo wp_kses_post(paginate_links(array(
                            'base'      => add_query_arg('paged', '%#%'),
                            'format'    => '',
                            'current'   => $paged,
                            'total'     => $total_pages,
                            'prev_text' => '&laquo;',
                            'next_text' => '&raquo;',
                        )));
                        ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    private function render_detail_page($request_id) {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to access this page.', 'pscore-content-approval'));
        }

        $request = get_post($request_id);
        if (!$request || PSCORE_Content_Approval::POST_TYPE !== $request->post_type) {
            wp_die(esc_html__('Approval request not found.', 'pscore-content-approval'));
        }

        $target_id = absint(get_post_meta($request_id, '_pca_target_id', true));
        $target = $target_id ? get_post($target_id) : null;
        $payload = get_post_meta($request_id, '_pca_payload', true);
        $payload = is_array($payload) ? $payload : array();
        $author = get_user_by('id', (int) $request->post_author);
        $language = $target ? $this->plugin->get_post_language_label($target->ID) : '';
        $source = (string) get_post_meta($request_id, '_pca_request_source', true);
        $view = isset($_GET['view']) ? sanitize_key(wp_unslash($_GET['view'])) : 'compare';
        if (!in_array($view, array('compare', 'preview', 'technical'), true)) {
            $view = 'compare';
        }
        $current_embed_url = $target ? $this->plugin->get_preview_url($request_id, 'current', true) : '';
        $proposed_embed_url = $target ? $this->plugin->get_preview_url($request_id, 'proposed', true) : '';
        $current_full_url = $target ? $this->plugin->get_preview_url($request_id, 'current', false) : '';
        $proposed_full_url = $target ? $this->plugin->get_preview_url($request_id, 'proposed', false) : '';
        $base_detail_url = admin_url('admin.php?page=' . PSCORE_Content_Approval::MENU_SLUG . '&approval_id=' . $request_id);

        ?>
        <div class="wrap pca-wrap <?php echo 'compare' === $view ? 'pca-wrap--wide' : ''; ?>">
            <h1><?php echo esc_html(sprintf(__('Review: %s', 'pscore-content-approval'), $target ? $target->post_title : $request->post_title)); ?></h1>
            <a href="<?php echo esc_url(admin_url('admin.php?page=' . PSCORE_Content_Approval::MENU_SLUG)); ?>">&larr; <?php esc_html_e('All requests', 'pscore-content-approval'); ?></a>
            <div class="pca-summary pca-summary--compact">
                <div class="pca-summary-grid">
                    <div>
                        <p><strong><?php esc_html_e('Status:', 'pscore-content-approval'); ?></strong> <?php echo $this->render_status_badge($request->post_status); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
                        <p><strong><?php esc_html_e('Submitted by:', 'pscore-content-approval'); ?></strong> <?php echo esc_html($author ? $author->display_name : __('Unknown', 'pscore-content-approval')); ?></p>
                        <?php if ('' !== $language) : ?>
                            <p><strong><?php esc_html_e('Language:', 'pscore-content-approval'); ?></strong> <?php echo esc_html($language); ?></p>
                        <?php endif; ?>
                        <?php if ('' !== $source) : ?>
                            <p><strong><?php esc_html_e('Editor:', 'pscore-content-approval'); ?></strong> <?php echo esc_html($this->format_source_label($source)); ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <p><strong><?php esc_html_e('Change reason:', 'pscore-content-approval'); ?></strong><br><?php echo nl2br(esc_html($request->post_content)); ?></p>
                    </div>
                </div>
                <?php $this->render_quick_summary($payload); ?>
            </div>

            <h2 class="nav-tab-wrapper pca-view-tabs">
                <a class="nav-tab<?php echo 'compare' === $view ? ' nav-tab-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('view', 'compare', $base_detail_url)); ?>"><?php esc_html_e('Visual comparison (side by side)', 'pscore-content-approval'); ?></a>
                <a class="nav-tab<?php echo 'preview' === $view ? ' nav-tab-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('view', 'preview', $base_detail_url)); ?>"><?php esc_html_e('Proposed preview', 'pscore-content-approval'); ?></a>
                <a class="nav-tab<?php echo 'technical' === $view ? ' nav-tab-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('view', 'technical', $base_detail_url)); ?>"><?php esc_html_e('Technical diff (database / JSON)', 'pscore-content-approval'); ?></a>
            </h2>

            <?php if ('compare' === $view && $target) : ?>
                <?php $this->render_visual_compare($current_embed_url, $proposed_embed_url, $current_full_url, $proposed_full_url); ?>
            <?php elseif ('preview' === $view) : ?>
                <?php $this->render_preview($target, $payload, $proposed_full_url); ?>
            <?php else : ?>
                <?php $this->render_diff($payload); ?>
            <?php endif; ?>

            <?php if (current_user_can('manage_options') && 'pca_pending' === $request->post_status) : ?>
                <div class="pca-decision">
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="pca-inline-form">
                        <?php wp_nonce_field('pca_approve_' . $request_id); ?>
                        <input type="hidden" name="action" value="pca_approve_request">
                        <input type="hidden" name="approval_id" value="<?php echo esc_attr($request_id); ?>">
                        <button type="submit" class="button button-primary"><?php esc_html_e('Approve and publish', 'pscore-content-approval'); ?></button>
                    </form>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="pca-reject-form">
                        <?php wp_nonce_field('pca_reject_' . $request_id); ?>
                        <input type="hidden" name="action" value="pca_reject_request">
                        <input type="hidden" name="approval_id" value="<?php echo esc_attr($request_id); ?>">
                        <label for="pca-reject-reason"><?php esc_html_e('Reason for rejection', 'pscore-content-approval'); ?></label>
                        <textarea id="pca-reject-reason" name="rejection_reason" required rows="3"></textarea>
                        <button type="submit" class="button"><?php esc_html_e('Reject request', 'pscore-content-approval'); ?></button>
                    </form>
                </div>
            <?php else : ?>
                <?php $decision_reason = get_post_meta($request_id, '_pca_decision_reason', true); ?>
                <div class="pca-summary pca-decision-done">
                    <?php if ($decision_reason) : ?>
                        <p><strong><?php esc_html_e('Decision note:', 'pscore-content-approval'); ?></strong><br><?php echo nl2br(esc_html($decision_reason)); ?></p>
                    <?php endif; ?>
                    <?php if (current_user_can('manage_options') && in_array($request->post_status, array('pca_approved', 'pca_rejected'), true)) : ?>
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" onsubmit="return window.confirm(<?php echo esc_attr(wp_json_encode(__('Permanently delete this request from the database? This cannot be undone.', 'pscore-content-approval'))); ?>);">
                            <?php wp_nonce_field('pca_delete_requests'); ?>
                            <input type="hidden" name="action" value="pca_delete_requests">
                            <input type="hidden" name="return_status" value="<?php echo esc_attr($request->post_status); ?>">
                            <button type="submit" name="single_approval_id" value="<?php echo esc_attr($request_id); ?>" class="button pca-btn-delete">
                                <?php esc_html_e('Delete request permanently', 'pscore-content-approval'); ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    private function render_quick_summary($payload) {
        $items = array();
        $core_changes = (array) ($payload['core_changes'] ?? array());
        $original_core = (array) ($payload['original']['core'] ?? array());

        if (isset($core_changes['post_title'])) {
            $items[] = sprintf(
                __('Title: "%1$s" → "%2$s"', 'pscore-content-approval'),
                (string) ($original_core['post_title'] ?? ''),
                (string) $core_changes['post_title']
            );
        }
        if (isset($core_changes['post_status'])) {
            $items[] = sprintf(
                __('Status: %1$s → %2$s', 'pscore-content-approval'),
                (string) ($original_core['post_status'] ?? ''),
                (string) $core_changes['post_status']
            );
        }
        if (isset($core_changes['post_name'])) {
            $items[] = sprintf(
                __('URL slug: %1$s → %2$s', 'pscore-content-approval'),
                (string) ($original_core['post_name'] ?? ''),
                (string) $core_changes['post_name']
            );
        }
        if (isset($core_changes['post_excerpt'])) {
            $items[] = __('Excerpt updated', 'pscore-content-approval');
        }
        if (isset($core_changes['post_content'])) {
            $items[] = __('Page content updated', 'pscore-content-approval');
        }

        $old_thumb = absint($payload['original']['meta']['_thumbnail_id'][0] ?? 0);
        $new_thumb = null;
        $has_elementor_change = false;
        $has_settings_change = false;
        $other_meta_count = 0;

        foreach ((array) ($payload['meta_operations'] ?? array()) as $op) {
            $key = (string) ($op['key'] ?? '');
            if ('_thumbnail_id' === $key) {
                $new_thumb = 'delete' === ($op['action'] ?? '') ? 0 : absint($op['value'] ?? 0);
            } elseif ('_elementor_data' === $key) {
                $has_elementor_change = true;
            } elseif ('_elementor_page_settings' === $key || '_wp_page_template' === $key) {
                $has_settings_change = true;
            } else {
                $other_meta_count++;
            }
        }

        if ($has_elementor_change) {
            $items[] = __('Elementor layout / design updated', 'pscore-content-approval');
        }
        if ($has_settings_change) {
            $items[] = __('Page layout / template settings updated', 'pscore-content-approval');
        }
        if ($other_meta_count > 0) {
            $items[] = sprintf(
                _n('%d custom field updated', '%d custom fields updated', $other_meta_count, 'pscore-content-approval'),
                $other_meta_count
            );
        }
        if (!empty($payload['terms'])) {
            $items[] = sprintf(
                __('Categories / tags / language updated (%s)', 'pscore-content-approval'),
                implode(', ', array_keys((array) $payload['terms']))
            );
        }

        if (empty($items) && null === $new_thumb) {
            return;
        }
        ?>
        <div class="pca-quick-changes">
            <strong><?php esc_html_e('Summary of changes:', 'pscore-content-approval'); ?></strong>
            <?php if (!empty($items)) : ?>
                <ul class="pca-quick-changes__list">
                    <?php foreach ($items as $item) : ?>
                        <li><?php echo esc_html($item); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <?php if (null !== $new_thumb) : ?>
                <div class="pca-thumb-compare">
                    <div>
                        <span class="pca-thumb-label"><?php esc_html_e('Current featured image', 'pscore-content-approval'); ?></span>
                        <?php echo $old_thumb ? wp_get_attachment_image($old_thumb, 'thumbnail') : '<em>' . esc_html__('None', 'pscore-content-approval') . '</em>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </div>
                    <span class="pca-thumb-arrow">&rarr;</span>
                    <div>
                        <span class="pca-thumb-label"><?php esc_html_e('Proposed featured image', 'pscore-content-approval'); ?></span>
                        <?php echo $new_thumb ? wp_get_attachment_image($new_thumb, 'thumbnail') : '<em>' . esc_html__('Removed', 'pscore-content-approval') . '</em>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    private function render_visual_compare($current_embed_url, $proposed_embed_url, $current_full_url, $proposed_full_url) {
        ?>
        <div class="pca-compare-toolbar">
            <div class="pca-compare-toolbar__left">
                <span id="pca-compare-summary" class="pca-compare-summary">
                    <span class="pca-summary-pill pca-summary-pill--neutral"><?php esc_html_e('Loading rendered pages...', 'pscore-content-approval'); ?></span>
                </span>
            </div>
            <div class="pca-compare-toolbar__controls">
                <label class="pca-compare-toggle">
                    <input type="checkbox" id="pca-toggle-highlight" checked>
                    <?php esc_html_e('Highlight changes', 'pscore-content-approval'); ?>
                </label>
                <label class="pca-compare-toggle">
                    <input type="checkbox" id="pca-toggle-sync" checked>
                    <?php esc_html_e('Sync scroll', 'pscore-content-approval'); ?>
                </label>
                <div class="pca-compare-nav">
                    <button type="button" class="button button-small" id="pca-jump-prev" disabled>&uarr; <?php esc_html_e('Prev change', 'pscore-content-approval'); ?></button>
                    <button type="button" class="button button-small" id="pca-jump-next" disabled>&darr; <?php esc_html_e('Next change', 'pscore-content-approval'); ?></button>
                </div>
                <div class="pca-compare-viewports" role="group" aria-label="<?php esc_attr_e('Viewport size', 'pscore-content-approval'); ?>">
                    <button type="button" class="button button-small button-primary" data-pca-viewport="desktop"><?php esc_html_e('Desktop', 'pscore-content-approval'); ?></button>
                    <button type="button" class="button button-small" data-pca-viewport="tablet"><?php esc_html_e('Tablet', 'pscore-content-approval'); ?></button>
                    <button type="button" class="button button-small" data-pca-viewport="mobile"><?php esc_html_e('Mobile', 'pscore-content-approval'); ?></button>
                </div>
            </div>
        </div>

        <div class="pca-compare-legend">
            <span class="pca-legend-item"><span class="pca-legend-swatch pca-legend-swatch--added"></span> <?php esc_html_e('Added', 'pscore-content-approval'); ?></span>
            <span class="pca-legend-item"><span class="pca-legend-swatch pca-legend-swatch--changed"></span> <?php esc_html_e('Changed (words/images highlighted)', 'pscore-content-approval'); ?></span>
            <span class="pca-legend-item"><span class="pca-legend-swatch pca-legend-swatch--removed"></span> <?php esc_html_e('Removed', 'pscore-content-approval'); ?></span>
        </div>

        <div class="pca-compare-grid" id="pca-compare-grid" data-pca-viewport="desktop">
            <div class="pca-compare-pane">
                <div class="pca-compare-pane__header">
                    <strong><?php esc_html_e('Current version', 'pscore-content-approval'); ?></strong>
                    <a href="<?php echo esc_url($current_full_url); ?>" target="_blank" rel="noopener"><?php esc_html_e('Open full page', 'pscore-content-approval'); ?> &nearr;</a>
                </div>
                <div class="pca-compare-pane__frame-wrap">
                    <iframe id="pca-frame-current" class="pca-compare-frame" src="<?php echo esc_url($current_embed_url); ?>" title="<?php esc_attr_e('Current page version', 'pscore-content-approval'); ?>"></iframe>
                </div>
            </div>
            <div class="pca-compare-pane">
                <div class="pca-compare-pane__header pca-compare-pane__header--proposed">
                    <strong><?php esc_html_e('Proposed version', 'pscore-content-approval'); ?></strong>
                    <a href="<?php echo esc_url($proposed_full_url); ?>" target="_blank" rel="noopener"><?php esc_html_e('Open full page', 'pscore-content-approval'); ?> &nearr;</a>
                </div>
                <div class="pca-compare-pane__frame-wrap">
                    <iframe id="pca-frame-proposed" class="pca-compare-frame" src="<?php echo esc_url($proposed_embed_url); ?>" title="<?php esc_attr_e('Proposed page version', 'pscore-content-approval'); ?>"></iframe>
                </div>
            </div>
        </div>
        <?php
    }

    private function render_preview($target, $payload, $frontend_preview_url = '') {
        $changes = (array) ($payload['core_changes'] ?? array());
        $has_elementor_meta = false;
        foreach ((array) ($payload['meta_operations'] ?? array()) as $op) {
            if ('_elementor_data' === ($op['key'] ?? '')) {
                $has_elementor_meta = true;
                break;
            }
        }
        $is_elementor = $has_elementor_meta || ($target && 'builder' === get_post_meta($target->ID, '_elementor_edit_mode', true));

        if ($is_elementor && '' !== $frontend_preview_url) {
            ?>
            <p class="description"><?php esc_html_e('This preview renders the proposed Elementor data in memory. The live published page remains unchanged.', 'pscore-content-approval'); ?></p>
            <iframe class="pca-preview-frame" src="<?php echo esc_url($frontend_preview_url); ?>" title="<?php esc_attr_e('Proposed page preview', 'pscore-content-approval'); ?>"></iframe>
            <?php
            return;
        }

        $title = $changes['post_title'] ?? ($target ? $target->post_title : '');
        $content = $changes['post_content'] ?? ($target ? $target->post_content : '');
        ?>
        <div class="pca-preview">
            <h2><?php echo esc_html($title); ?></h2>
            <div class="pca-preview-content"><?php echo wp_kses_post(apply_filters('the_content', $content)); ?></div>
        </div>
        <?php
    }

    private function render_diff($payload) {
        $labels = array(
            'post_title'    => __('Title', 'pscore-content-approval'),
            'post_content'  => __('Content', 'pscore-content-approval'),
            'post_excerpt'  => __('Excerpt', 'pscore-content-approval'),
            'post_name'     => __('Slug', 'pscore-content-approval'),
            'post_status'   => __('Status', 'pscore-content-approval'),
            'post_parent'   => __('Parent page', 'pscore-content-approval'),
            'menu_order'    => __('Menu order', 'pscore-content-approval'),
            'post_password' => __('Password', 'pscore-content-approval'),
            'post_date'     => __('Publish date', 'pscore-content-approval'),
        );
        $original = (array) ($payload['original']['core'] ?? array());
        $changes = (array) ($payload['core_changes'] ?? array());
        ?>
        <h2><?php esc_html_e('Changes', 'pscore-content-approval'); ?></h2>
        <div class="pca-tech-toolbar">
            <div class="pca-tech-toolbar__left">
                <span id="pca-tech-counter" class="pca-summary-pill pca-summary-pill--neutral">&mdash;</span>
                <span class="description"><?php esc_html_e('Showing 10 context lines around each change. Shortcuts: n / p (next / previous).', 'pscore-content-approval'); ?></span>
            </div>
            <div class="pca-tech-toolbar__controls">
                <button type="button" class="button button-small" id="pca-tech-prev" disabled>&uarr; <?php esc_html_e('Prev change', 'pscore-content-approval'); ?></button>
                <button type="button" class="button button-small" id="pca-tech-next" disabled>&darr; <?php esc_html_e('Next change', 'pscore-content-approval'); ?></button>
                <button type="button" class="button button-small" id="pca-tech-toggle-all"><?php esc_html_e('Expand all unchanged lines', 'pscore-content-approval'); ?></button>
            </div>
        </div>
        <div id="pca-tech-diff" class="pca-tech-diff-container">
        <?php if (empty($changes) && empty($payload['meta_operations']) && empty($payload['terms'])) : ?>
            <p><?php esc_html_e('No differences could be displayed.', 'pscore-content-approval'); ?></p>
        <?php endif; ?>
        <?php foreach ($changes as $field => $new_value) : ?>
            <section class="pca-diff-block">
                <h3><?php echo esc_html($labels[$field] ?? $field); ?></h3>
                <?php
                $diff = wp_text_diff(
                    (string) ($original[$field] ?? ''),
                    (string) $new_value,
                    array(
                        'title'       => '',
                        'title_left'  => __('Current', 'pscore-content-approval'),
                        'title_right' => __('Proposed', 'pscore-content-approval'),
                    )
                );
                echo $diff ? $diff : '<p>' . esc_html__('No line-level difference detected.', 'pscore-content-approval') . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                ?>
            </section>
        <?php endforeach; ?>

        <?php if (!empty($payload['meta_operations'])) : ?>
            <section class="pca-diff-block">
                <h3><?php esc_html_e('Elementor, image and custom-field changes', 'pscore-content-approval'); ?></h3>
                <div class="pca-meta-diffs">
                    <?php foreach ((array) $payload['meta_operations'] as $operation) : ?>
                        <?php
                        $key = (string) ($operation['key'] ?? '');
                        $old_formatted = $this->format_meta_value((array) ($payload['original']['meta'][$key] ?? array()));
                        $new_formatted = 'delete' === ($operation['action'] ?? '')
                            ? ''
                            : $this->format_meta_value($operation['value'] ?? '');
                        $meta_diff = wp_text_diff(
                            $old_formatted,
                            $new_formatted,
                            array(
                                'title'       => '',
                                'title_left'  => __('Current', 'pscore-content-approval'),
                                'title_right' => __('Proposed', 'pscore-content-approval'),
                            )
                        );
                        ?>
                        <details<?php echo '_elementor_data' === $key ? ' open' : ''; ?>>
                            <summary><code><?php echo esc_html($key); ?></code> &mdash; <?php echo esc_html(ucfirst($operation['action'] ?? 'update')); ?></summary>
                            <?php if ($meta_diff) : ?>
                                <?php echo $meta_diff; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <?php else : ?>
                                <div class="pca-meta-diff">
                                    <div>
                                        <strong><?php esc_html_e('Current', 'pscore-content-approval'); ?></strong>
                                        <pre><?php echo esc_html($old_formatted); ?></pre>
                                    </div>
                                    <div>
                                        <strong><?php esc_html_e('Proposed', 'pscore-content-approval'); ?></strong>
                                        <pre><?php echo esc_html($new_formatted); ?></pre>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </details>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if (!empty($payload['terms'])) : ?>
            <section class="pca-diff-block">
                <h3><?php esc_html_e('Taxonomy and language changes', 'pscore-content-approval'); ?></h3>
                <ul>
                    <?php foreach ((array) $payload['terms'] as $taxonomy => $term_data) : ?>
                        <?php
                        $old_values = (array) ($payload['original']['taxonomies'][$taxonomy] ?? array());
                        $new_values = (array) ($term_data['values'] ?? array());
                        ?>
                        <li>
                            <code><?php echo esc_html($taxonomy); ?></code>:
                            <?php echo esc_html($this->format_term_list($taxonomy, $old_values)); ?>
                            &rarr;
                            <strong><?php echo esc_html($this->format_term_list($taxonomy, $new_values)); ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>
        </div>
        <?php
    }

    private function format_term_list($taxonomy, $values) {
        if (empty($values)) {
            return __('(none)', 'pscore-content-approval');
        }

        $names = array();
        foreach ($values as $value) {
            if (is_numeric($value)) {
                $term = get_term((int) $value, $taxonomy);
            } else {
                $term = get_term_by('slug', (string) $value, $taxonomy);
            }
            $names[] = ($term && !is_wp_error($term)) ? $term->name : (string) $value;
        }
        return implode(', ', $names);
    }

    private function render_status_tabs($current) {
        $base = admin_url('admin.php?page=' . PSCORE_Content_Approval::MENU_SLUG);
        $tabs = array(
            'pca_pending'  => __('Pending', 'pscore-content-approval'),
            'pca_approved' => __('Approved', 'pscore-content-approval'),
            'pca_rejected' => __('Rejected', 'pscore-content-approval'),
        );
        echo '<h2 class="nav-tab-wrapper">';
        foreach ($tabs as $status => $label) {
            $count = $this->get_status_count($status);
            printf(
                '<a class="nav-tab%s" href="%s">%s <span class="pca-tab-count">(%s)</span></a>',
                $current === $status ? ' nav-tab-active' : '',
                esc_url(add_query_arg('status', $status, $base)),
                esc_html($label),
                esc_html(number_format_i18n($count))
            );
        }
        echo '</h2>';
    }

    private function get_status_count($status) {
        if (current_user_can('manage_options')) {
            $counts = wp_count_posts(PSCORE_Content_Approval::POST_TYPE);
            return isset($counts->$status) ? (int) $counts->$status : 0;
        }

        $query = new WP_Query(array(
            'post_type'      => PSCORE_Content_Approval::POST_TYPE,
            'post_status'    => $status,
            'author'         => get_current_user_id(),
            'posts_per_page' => 1,
            'fields'         => 'ids',
        ));
        return (int) $query->found_posts;
    }

    private function render_status_badge($status) {
        $map = array(
            'pca_pending'  => array('pending', __('Pending', 'pscore-content-approval')),
            'pca_approved' => array('approved', __('Approved', 'pscore-content-approval')),
            'pca_rejected' => array('rejected', __('Rejected', 'pscore-content-approval')),
        );
        $entry = $map[$status] ?? array('pending', (string) $status);
        return sprintf(
            '<span class="pca-badge pca-badge--%s">%s</span>',
            esc_attr($entry[0]),
            esc_html($entry[1])
        );
    }

    private function format_source_label($source) {
        $map = array(
            'elementor' => 'Elementor',
            'gutenberg' => __('Block Editor', 'pscore-content-approval'),
            'classic'   => __('Classic Editor', 'pscore-content-approval'),
            'rest'      => 'REST API',
        );
        return $map[$source] ?? ucfirst($source);
    }

    private function format_meta_value($value) {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (JSON_ERROR_NONE === json_last_error() && (is_array($decoded) || is_object($decoded))) {
                $pretty = wp_json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                return false === $pretty ? $value : $pretty;
            }
            return $value;
        }
        if (is_scalar($value) || null === $value) {
            return (string) $value;
        }

        if (is_array($value) && 1 === count($value) && array_key_exists(0, $value)) {
            return $this->format_meta_value($value[0]);
        }

        $encoded = wp_json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        return false === $encoded ? print_r($value, true) : $encoded;
    }

    public function approve() {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to approve changes.', 'pscore-content-approval'));
        }
        $request_id = absint($_POST['approval_id'] ?? 0);
        check_admin_referer('pca_approve_' . $request_id);
        $result = $this->plugin->approve_request($request_id);
        $message = is_wp_error($result) ? $result->get_error_message() : __('The changes were approved and published.', 'pscore-content-approval');
        set_transient('pca_notice_' . get_current_user_id(), array(
            'type'    => is_wp_error($result) ? 'error' : 'success',
            'message' => $message,
        ), MINUTE_IN_SECONDS);
        wp_safe_redirect(admin_url('admin.php?page=' . PSCORE_Content_Approval::MENU_SLUG . '&status=pca_' . (is_wp_error($result) ? 'pending' : 'approved')));
        exit;
    }

    public function reject() {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to reject changes.', 'pscore-content-approval'));
        }
        $request_id = absint($_POST['approval_id'] ?? 0);
        check_admin_referer('pca_reject_' . $request_id);
        $reason = sanitize_textarea_field(wp_unslash($_POST['rejection_reason'] ?? ''));
        if ('' === trim($reason)) {
            wp_die(esc_html__('A rejection reason is required.', 'pscore-content-approval'));
        }
        $result = $this->plugin->reject_request($request_id, $reason);
        set_transient('pca_notice_' . get_current_user_id(), array(
            'type'    => is_wp_error($result) ? 'error' : 'success',
            'message' => is_wp_error($result) ? $result->get_error_message() : __('The request was rejected and the editor was notified.', 'pscore-content-approval'),
        ), MINUTE_IN_SECONDS);
        wp_safe_redirect(admin_url('admin.php?page=' . PSCORE_Content_Approval::MENU_SLUG . '&status=pca_rejected'));
        exit;
    }

    public function delete_requests() {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to delete approval requests.', 'pscore-content-approval'));
        }
        check_admin_referer('pca_delete_requests');

        $return_status = isset($_POST['return_status']) ? sanitize_key(wp_unslash($_POST['return_status'])) : 'pca_approved';
        if (!in_array($return_status, array('pca_approved', 'pca_rejected'), true)) {
            $return_status = 'pca_approved';
        }

        $ids = array();
        if (!empty($_POST['single_approval_id'])) {
            $ids = array(absint($_POST['single_approval_id']));
        } elseif ('delete' === sanitize_key(wp_unslash($_POST['bulk_action'] ?? '')) && !empty($_POST['approval_ids'])) {
            $ids = array_values(array_filter(array_map('absint', (array) $_POST['approval_ids'])));
        }

        $deleted = 0;
        $skipped = 0;

        foreach ($ids as $request_id) {
            $result = $this->plugin->delete_request($request_id);
            if (is_wp_error($result)) {
                $skipped++;
            } else {
                $deleted++;
            }
        }

        if ($deleted > 0) {
            $message = sprintf(
                _n('%d approval request was permanently deleted.', '%d approval requests were permanently deleted.', $deleted, 'pscore-content-approval'),
                $deleted
            );
            if ($skipped > 0) {
                $message .= ' ' . sprintf(
                    _n('%d request was skipped (only approved or rejected requests can be deleted).', '%d requests were skipped (only approved or rejected requests can be deleted).', $skipped, 'pscore-content-approval'),
                    $skipped
                );
            }
            $type = 'success';
        } else {
            $message = $skipped > 0
                ? __('No requests were deleted. Only approved or rejected requests can be deleted.', 'pscore-content-approval')
                : __('No requests were selected for deletion.', 'pscore-content-approval');
            $type = 'warning';
        }

        set_transient('pca_notice_' . get_current_user_id(), array(
            'type'    => $type,
            'message' => $message,
        ), MINUTE_IN_SECONDS);

        wp_safe_redirect(admin_url('admin.php?page=' . PSCORE_Content_Approval::MENU_SLUG . '&status=' . $return_status));
        exit;
    }

    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to manage these settings.', 'pscore-content-approval'));
        }
        $settings = $this->plugin->get_settings();
        $post_types = get_post_types(array('show_ui' => true), 'objects');
        unset($post_types[PSCORE_Content_Approval::POST_TYPE], $post_types['attachment']);
        $roles = get_editable_roles();
        unset($roles['administrator']);
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('PSCORE Content Approval Settings', 'pscore-content-approval'); ?></h1>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <?php wp_nonce_field('pca_save_settings'); ?>
                <input type="hidden" name="action" value="pca_save_settings">
                <h2><?php esc_html_e('Moderated content types', 'pscore-content-approval'); ?></h2>
                <fieldset class="pca-checkbox-list">
                    <?php foreach ($post_types as $post_type => $object) : ?>
                        <label><input type="checkbox" name="post_types[]" value="<?php echo esc_attr($post_type); ?>" <?php checked(in_array($post_type, (array) ($settings['post_types'] ?? array()), true)); ?>>
                            <?php echo esc_html($object->labels->name . ' (' . $post_type . ')'); ?></label>
                    <?php endforeach; ?>
                </fieldset>
                <h2><?php esc_html_e('Roles requiring approval', 'pscore-content-approval'); ?></h2>
                <fieldset class="pca-checkbox-list">
                    <?php foreach ($roles as $role => $details) : ?>
                        <label><input type="checkbox" name="roles[]" value="<?php echo esc_attr($role); ?>" <?php checked(in_array($role, (array) ($settings['roles'] ?? array()), true)); ?>>
                            <?php echo esc_html($details['name']); ?></label>
                    <?php endforeach; ?>
                </fieldset>
                <h2><?php esc_html_e('Notification emails', 'pscore-content-approval'); ?></h2>
                <p><label for="pca-emails"><?php esc_html_e('Comma-separated administrator email addresses. Leave empty to email every administrator.', 'pscore-content-approval'); ?></label></p>
                <input type="text" id="pca-emails" name="emails" class="regular-text" value="<?php echo esc_attr($settings['emails'] ?? get_option('admin_email')); ?>">
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    public function save_settings() {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to save these settings.', 'pscore-content-approval'));
        }
        check_admin_referer('pca_save_settings');

        $post_types = array_map('sanitize_key', (array) ($_POST['post_types'] ?? array()));
        $roles = array_map('sanitize_key', (array) ($_POST['roles'] ?? array()));
        $emails = sanitize_text_field(wp_unslash($_POST['emails'] ?? ''));

        update_option('pscore_content_approval_settings', array(
            'post_types' => array_values(array_filter($post_types, 'post_type_exists')),
            'roles'      => array_values(array_filter($roles, 'get_role')),
            'emails'     => $emails,
        ));
        set_transient('pca_notice_' . get_current_user_id(), array(
            'type'    => 'success',
            'message' => __('Content approval settings were saved.', 'pscore-content-approval'),
        ), MINUTE_IN_SECONDS);
        wp_safe_redirect(admin_url('admin.php?page=pscore-content-approval-settings'));
        exit;
    }
}
