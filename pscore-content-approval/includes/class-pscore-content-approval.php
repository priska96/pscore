<?php

if (!defined('ABSPATH')) {
    exit;
}

class PSCORE_Content_Approval {
    const POST_TYPE = 'pscore_approval';
    const REASON_KEY = 'pscore_approval_reason';
    const REASON_HEADER = 'HTTP_X_PSCORE_APPROVAL_REASON';
    const MENU_SLUG = 'pscore-content-approvals';

    private $states = array();
    private $pending_new_state = null;
    private $current_reason = '';
    private $applying = false;
    private $restoring_terms = false;
    private $previewing = false;
    private $preview_context = null;
    private $created_request_ids = array();
    private $elementor_save_active = array();
    private $active_source = '';

    private $core_fields = array(
        'post_title',
        'post_content',
        'post_excerpt',
        'post_status',
        'post_password',
        'post_name',
        'post_parent',
        'menu_order',
        'comment_status',
        'ping_status',
        'post_mime_type',
        'post_date',
        'post_date_gmt',
    );

    private $ignored_meta_keys = array(
        '_edit_lock',
        '_edit_last',
        '_wp_old_slug',
        '_wp_old_date',
        '_elementor_css',
        '_elementor_element_cache',
        '_elementor_page_assets',
        '_elementor_controls_usage',
        '_elementor_inline_svg',
        '_elementor_screenshot',
        '_elementor_local_google_fonts',
        '_elementor_atomic_cache',
    );

    public static function activate() {
        if (!get_option('pscore_content_approval_settings')) {
            add_option('pscore_content_approval_settings', array(
                'post_types' => array('post', 'page'),
                'roles'      => array('editor'),
                'emails'     => get_option('admin_email'),
            ));
        }

        self::register_types_and_statuses();
        flush_rewrite_rules();
    }

    public static function register_types_and_statuses() {
        register_post_type(self::POST_TYPE, array(
            'labels' => array(
                'name'          => __('Content Approvals', 'pscore-content-approval'),
                'singular_name' => __('Content Approval', 'pscore-content-approval'),
            ),
            'public'              => false,
            'show_ui'             => false,
            'show_in_menu'        => false,
            'exclude_from_search' => true,
            'publicly_queryable'  => false,
            'rewrite'             => false,
            'supports'            => array('title', 'editor', 'author'),
            'capability_type'     => 'post',
            'map_meta_cap'        => true,
        ));

        register_post_status('pca_pending', array(
            'label'                     => __('Pending review', 'pscore-content-approval'),
            'internal'                  => true,
            'exclude_from_search'       => true,
            'show_in_admin_all_list'    => false,
            'show_in_admin_status_list' => true,
        ));
        register_post_status('pca_approved', array(
            'label'                     => __('Approved', 'pscore-content-approval'),
            'internal'                  => true,
            'exclude_from_search'       => true,
            'show_in_admin_all_list'    => false,
            'show_in_admin_status_list' => true,
        ));
        register_post_status('pca_rejected', array(
            'label'                     => __('Rejected', 'pscore-content-approval'),
            'internal'                  => true,
            'exclude_from_search'       => true,
            'show_in_admin_all_list'    => false,
            'show_in_admin_status_list' => true,
        ));
    }

    public function init() {
        add_action('init', array($this, 'register_content_types'));
        add_action('init', array($this, 'register_rest_fields'));
        add_filter('wp_insert_post_data', array($this, 'intercept_post_write'), 1, 3);
        add_action('save_post', array($this, 'associate_new_post'), 1, 3);
        add_filter('update_post_metadata', array($this, 'intercept_meta_update'), 1, 5);
        add_filter('add_post_metadata', array($this, 'intercept_meta_add'), 1, 5);
        add_filter('delete_post_metadata', array($this, 'intercept_meta_delete'), 1, 5);
        add_action('set_object_terms', array($this, 'intercept_terms'), 999, 6);
        add_action('elementor/document/before_save', array($this, 'start_elementor_save'), 1, 2);
        add_action('elementor/document/after_save', array($this, 'finalize_elementor_save'), 999, 2);
        add_filter('rest_post_dispatch', array($this, 'attach_rest_submission_header'), 10, 3);
        add_action('template_redirect', array($this, 'maybe_render_frontend_preview'), 1);
        add_action('shutdown', array($this, 'create_requests'));

        new PSCORE_Content_Approval_Admin($this);
    }

    public function register_content_types() {
        self::register_types_and_statuses();
    }

    public function register_rest_fields() {
        foreach ($this->get_moderated_post_types() as $post_type) {
            register_post_meta($post_type, self::REASON_KEY, array(
                'single'            => true,
                'type'              => 'string',
                'show_in_rest'      => true,
                'sanitize_callback' => array($this, 'sanitize_reason'),
                'auth_callback'     => function ($allowed, $meta_key, $post_id) {
                    unset($allowed, $meta_key);
                    return $post_id
                        ? current_user_can('edit_post', $post_id)
                        : current_user_can('edit_posts');
                },
            ));

            add_filter('rest_pre_insert_' . $post_type, array($this, 'capture_rest_reason'), 1, 2);
            add_action('rest_after_insert_' . $post_type, array($this, 'after_rest_insert'), 1, 3);
        }
    }

    public function capture_rest_reason($prepared_post, $request) {
        if (is_wp_error($prepared_post) || !$this->current_user_is_moderated()) {
            return $prepared_post;
        }

        if (false !== strpos($request->get_route(), '/autosaves')) {
            return $prepared_post;
        }

        $this->active_source = 'rest';
        $reason = '';

        $meta = $request->get_param('meta');
        if (is_array($meta) && array_key_exists(self::REASON_KEY, $meta)) {
            $reason = $this->sanitize_reason($meta[self::REASON_KEY]);
        }

        if ('' === $reason) {
            $header_reason = $request->get_header('x_pscore_approval_reason');
            if (is_string($header_reason) && '' !== $header_reason) {
                $reason = $this->sanitize_reason(rawurldecode($header_reason));
            }
        }

        if ('' !== $reason) {
            $this->current_reason = $reason;
        }

        $post = $request->get_param('id') ? get_post(absint($request->get_param('id'))) : null;

        if (!$post || 'publish' !== $post->post_status) {
            $wanted_status = is_object($prepared_post) && isset($prepared_post->post_status)
                ? (string) $prepared_post->post_status
                : '';
            if (!in_array($wanted_status, array('publish', 'future'), true)) {
                return $prepared_post;
            }
        }

        if ('' === $this->get_current_reason()) {
            return new WP_Error(
                'pscore_approval_reason_required',
                __('A reason is required before these changes can be submitted for approval.', 'pscore-content-approval'),
                array('status' => 400)
            );
        }

        return $prepared_post;
    }

    public function after_rest_insert($post, $request, $creating) {
        unset($creating);

        if (!$post || !isset($this->states[$post->ID])) {
            return;
        }

        $state = &$this->states[$post->ID];
        if ('' === $state['reason']) {
            $meta = $request->get_param('meta');
            if (is_array($meta) && isset($meta[self::REASON_KEY])) {
                $state['reason'] = $this->sanitize_reason($meta[self::REASON_KEY]);
            }
            if ('' === $state['reason']) {
                $state['reason'] = $this->get_current_reason();
            }
        }
        unset($state);
    }

    public function attach_rest_submission_header($response, $server, $request) {
        unset($server, $request);

        if ($response instanceof WP_REST_Response && !empty($this->created_request_ids)) {
            $response->header('X-PSCORE-Approval-Submitted', implode(',', array_map('intval', $this->created_request_ids)));
        }

        return $response;
    }

    public function intercept_post_write($data, $postarr, $raw_postarr) {
        unset($raw_postarr);

        $post_id = absint($postarr['ID'] ?? 0);
        if ($this->applying || ($post_id && ($this->is_revision_or_autosave($post_id)))) {
            return $data;
        }

        $post_type = (string) ($postarr['post_type'] ?? ($data['post_type'] ?? ''));
        if (!$this->should_moderate_post($post_id, $post_type)) {
            return $data;
        }

        $original = $post_id ? get_post($post_id) : null;
        $will_publish = in_array((string) ($data['post_status'] ?? ''), array('publish', 'future'), true);
        $updates_published_post = $original && 'publish' === $original->post_status;

        if (!$will_publish && !$updates_published_post) {
            return $data;
        }

        $reason = $this->get_current_reason();
        if ($post_id && isset($this->states[$post_id])) {
            $state = &$this->states[$post_id];
            $state['proposed'] = $this->normalize_post_data($data);
            if ('' !== $reason) {
                $state['reason'] = $reason;
            }
            return $this->restore_core_data($data, $state['original']);
        }

        $source = $this->detect_request_source();
        $state = array(
            'post_id'         => $post_id,
            'post_type'       => $post_type,
            'source'          => $source,
            'original'        => $this->snapshot_post($post_id),
            'proposed'        => $this->normalize_post_data($data),
            'reason'          => $reason,
            'meta_operations' => array(),
            'terms'           => array(),
            'created'         => false,
            'is_new'          => 0 === $post_id,
        );

        if ($post_id) {
            $this->states[$post_id] = $state;
            return $this->restore_core_data($data, $state['original']);
        }

        $this->pending_new_state = $state;
        $data['post_status'] = 'draft';
        return $data;
    }

    public function associate_new_post($post_id, $post, $update) {
        unset($update);

        if (!$this->pending_new_state || self::POST_TYPE === $post->post_type) {
            return;
        }

        $state = $this->pending_new_state;
        $state['post_id'] = $post_id;
        $state['original'] = array(
            'core'       => array('post_status' => 'draft'),
            'meta'       => array(),
            'taxonomies' => array(),
        );
        $this->states[$post_id] = $state;
        $this->pending_new_state = null;
    }

    /**
     * Intercepts Elementor document saves (Elementor 3.x & 4.x).
     *
     * @param mixed      $document Elementor document instance or post ID.
     * @param array|null $data     Incoming document save payload.
     * @throws \RuntimeException When a moderated user saves without providing an approval reason.
     */
    public function start_elementor_save($document, $data = null) {
        if (!is_object($document) && !is_numeric($document)) {
            return;
        }

        $doc_id = 0;
        $main_id = 0;

        if (is_numeric($document)) {
            $doc_id = absint($document);
            $main_id = $doc_id;
        } else {
            if (method_exists($document, 'get_id')) {
                $doc_id = absint($document->get_id());
            }
            if (method_exists($document, 'get_main_id')) {
                $main_id = absint($document->get_main_id());
            } elseif (method_exists($document, 'get_post')) {
                $doc_post = $document->get_post();
                $main_id = $doc_post ? absint($doc_post->ID) : 0;
            }
            if (!$main_id) {
                $main_id = $doc_id;
            }
        }

        if (!$main_id) {
            return;
        }

        // Never treat Elementor autosaves or revisions as publish/update approval requests.
        $target_status = is_array($data) && isset($data['settings']['post_status'])
            ? (string) $data['settings']['post_status']
            : '';

        if ('autosave' === $target_status) {
            return;
        }
        if (is_object($document) && method_exists($document, 'is_autosave') && $document->is_autosave()) {
            return;
        }
        if ($doc_id && $doc_id !== $main_id && $this->is_revision_or_autosave($doc_id)) {
            return;
        }

        $post = get_post($main_id);
        if (!$post || !$this->should_moderate_post($main_id, $post->post_type)) {
            return;
        }

        $is_published = ('publish' === $post->post_status);
        $will_publish = in_array($target_status, array('publish', 'future'), true);

        // Allow ordinary draft saves to remain drafts without approval.
        if (!$is_published && !$will_publish) {
            return;
        }

        $this->active_source = 'elementor';
        $reason = $this->get_current_reason($data);

        // Fail loudly inside Elementor AJAX instead of silently discarding the editor's work.
        if ('' === $reason) {
            $message = __('A reason is required before these changes can be submitted for approval.', 'pscore-content-approval');
            if ($this->is_elementor_ajax_request()) {
                throw new \RuntimeException($message);
            }
            $this->add_notice('error', $message);
            return;
        }

        $this->current_reason = $reason;
        $this->elementor_save_active[$main_id] = true;

        if (!isset($this->states[$main_id])) {
            $original = $this->snapshot_post($main_id);
            $proposed = (array) ($original['core'] ?? array());
            if ('' !== $target_status) {
                $proposed['post_status'] = $target_status;
            }
            if (is_array($data) && isset($data['settings']['post_title'])) {
                $proposed['post_title'] = (string) $data['settings']['post_title'];
            }

            $this->states[$main_id] = array(
                'post_id'         => $main_id,
                'post_type'       => $post->post_type,
                'source'          => 'elementor',
                'original'        => $original,
                'proposed'        => $proposed,
                'reason'          => $reason,
                'meta_operations' => array(),
                'terms'           => array(),
                'created'         => false,
                'is_new'          => !$is_published,
            );
        } else {
            $this->states[$main_id]['source'] = 'elementor';
            $this->states[$main_id]['reason'] = $reason;
            if ('' !== $target_status) {
                $this->states[$main_id]['proposed']['post_status'] = $target_status;
            }
        }
    }

    /**
     * Finalizes an intercepted Elementor save immediately after save completes
     * so Elementor receives a confirmation header without corrupting its JSON response.
     *
     * @param mixed      $document Elementor document instance.
     * @param array|null $data     Document save payload.
     */
    public function finalize_elementor_save($document, $data = null) {
        unset($data);

        if (!is_object($document)) {
            return;
        }

        $main_id = 0;
        if (method_exists($document, 'get_main_id')) {
            $main_id = absint($document->get_main_id());
        } elseif (method_exists($document, 'get_post')) {
            $doc_post = $document->get_post();
            $main_id = $doc_post ? absint($doc_post->ID) : 0;
        }

        if (!$main_id || empty($this->elementor_save_active[$main_id])) {
            return;
        }

        unset($this->elementor_save_active[$main_id]);

        if (!isset($this->states[$main_id]) || $this->states[$main_id]['created']) {
            return;
        }

        $state = &$this->states[$main_id];
        if (!$this->state_has_changes($state)) {
            unset($state);
            return;
        }

        if ('' === $state['reason']) {
            $state['reason'] = $this->get_current_reason();
        }

        if ('' === $state['reason']) {
            unset($state);
            return;
        }

        $request_id = $this->create_request($state, !$this->is_elementor_ajax_request());
        if ($request_id && !is_wp_error($request_id)) {
            $state['created'] = true;
            $this->created_request_ids[] = (int) $request_id;
            if (!headers_sent()) {
                header('X-PSCORE-Approval-Submitted: ' . implode(',', array_map('intval', $this->created_request_ids)));
            }
        }
        unset($state);
    }

    public function intercept_meta_update($check, $post_id, $meta_key, $meta_value, $previous) {
        return $this->capture_meta_operation($check, $post_id, $meta_key, array(
            'action'   => 'update',
            'value'    => $meta_value,
            'previous' => $previous,
        ));
    }

    public function intercept_meta_add($check, $post_id, $meta_key, $meta_value, $unique) {
        return $this->capture_meta_operation($check, $post_id, $meta_key, array(
            'action' => 'add',
            'value'  => $meta_value,
            'unique' => (bool) $unique,
        ));
    }

    public function intercept_meta_delete($check, $post_id, $meta_key, $meta_value, $delete_all) {
        return $this->capture_meta_operation($check, $post_id, $meta_key, array(
            'action'     => 'delete',
            'value'      => $meta_value,
            'delete_all' => (bool) $delete_all,
        ));
    }

    public function intercept_terms($post_id, $terms, $tt_ids, $taxonomy, $append, $old_tt_ids) {
        unset($terms, $tt_ids, $append);

        if ($this->applying || $this->restoring_terms || !isset($this->states[$post_id])) {
            return;
        }

        $desired = wp_get_object_terms($post_id, $taxonomy, array('fields' => 'all'));
        $hierarchical = is_taxonomy_hierarchical($taxonomy);

        $desired_values = array();
        if (!is_wp_error($desired)) {
            $desired_values = wp_list_pluck($desired, $hierarchical ? 'term_id' : 'slug');
        }

        $old_terms = array();
        foreach ((array) $old_tt_ids as $term_taxonomy_id) {
            $term = get_term_by('term_taxonomy_id', (int) $term_taxonomy_id, $taxonomy);
            if ($term && !is_wp_error($term)) {
                $old_terms[] = $hierarchical ? (int) $term->term_id : $term->slug;
            }
        }

        $normalized_desired = $desired_values;
        $normalized_old = $old_terms;
        sort($normalized_desired);
        sort($normalized_old);

        if ($normalized_desired !== $normalized_old) {
            $this->states[$post_id]['terms'][$taxonomy] = array(
                'values'       => $desired_values,
                'hierarchical' => $hierarchical,
            );
        } else {
            unset($this->states[$post_id]['terms'][$taxonomy]);
        }

        $this->restoring_terms = true;
        wp_set_object_terms($post_id, $old_terms, $taxonomy, false);
        $this->restoring_terms = false;
    }

    public function create_requests() {
        foreach ($this->states as $post_id => &$state) {
            if ($state['created'] || !$this->state_has_changes($state)) {
                continue;
            }

            if ('' === $state['reason']) {
                $state['reason'] = $this->get_current_reason();
            }

            if ('' === $state['reason']) {
                if (!$this->is_elementor_ajax_request() && !$this->is_rest_request()) {
                    $this->add_notice(
                        'error',
                        __('No changes were published because an approval reason is required. Please enter a reason and save again.', 'pscore-content-approval')
                    );
                }
                continue;
            }

            $request_id = $this->create_request($state, !$this->is_elementor_ajax_request());
            if ($request_id && !is_wp_error($request_id)) {
                $state['created'] = true;
                $this->created_request_ids[] = (int) $request_id;
            }
        }
        unset($state);
    }

    public function approve_request($request_id, $admin_id = 0) {
        $request = get_post($request_id);
        if (!$request || self::POST_TYPE !== $request->post_type || 'pca_pending' !== $request->post_status) {
            return new WP_Error('invalid_request', __('This approval request is not pending.', 'pscore-content-approval'));
        }

        $target_id = absint(get_post_meta($request_id, '_pca_target_id', true));
        $target = get_post($target_id);
        $payload = get_post_meta($request_id, '_pca_payload', true);
        if (!$target || !is_array($payload)) {
            return new WP_Error('missing_target', __('The target content no longer exists.', 'pscore-content-approval'));
        }

        $this->applying = true;
        $core_changes = isset($payload['core_changes']) ? (array) $payload['core_changes'] : array();
        $result = $target_id;

        if (!empty($core_changes)) {
            $result = wp_update_post(wp_slash(array_merge(
                array('ID' => $target_id),
                $core_changes
            )), true);
        }

        if (!is_wp_error($result)) {
            foreach ((array) ($payload['meta_operations'] ?? array()) as $operation) {
                $this->apply_meta_operation($target_id, $operation);
            }

            foreach ((array) ($payload['terms'] ?? array()) as $taxonomy => $term_data) {
                $values = (array) ($term_data['values'] ?? array());
                if ('language' === $taxonomy && function_exists('pll_set_post_language') && !empty($values)) {
                    pll_set_post_language($target_id, (string) reset($values));
                    continue;
                }
                wp_set_object_terms($target_id, $values, $taxonomy, false);
            }

            clean_post_cache($target_id);
            $this->clear_editor_caches($target_id);
        }
        $this->applying = false;

        if (is_wp_error($result)) {
            return $result;
        }

        $approver_id = $admin_id ? absint($admin_id) : get_current_user_id();
        $approver = $approver_id ? get_user_by('id', $approver_id) : null;
        $approver_name = $approver ? $approver->display_name : __('Administrator', 'pscore-content-approval');

        update_post_meta($request_id, '_pca_decided_by', $approver_id);
        update_post_meta($request_id, '_pca_decided_at', current_time('mysql'));
        wp_update_post(array(
            'ID'          => $request_id,
            'post_status' => 'pca_approved',
        ));

        $this->notify_editor(
            $request,
            'approved',
            sprintf(
                __('Your content changes were approved by %s.', 'pscore-content-approval'),
                $approver_name
            )
        );

        return $target_id;
    }

    public function reject_request($request_id, $message, $admin_id = 0) {
        $request = get_post($request_id);
        if (!$request || self::POST_TYPE !== $request->post_type || 'pca_pending' !== $request->post_status) {
            return new WP_Error('invalid_request', __('This approval request is not pending.', 'pscore-content-approval'));
        }

        $clean_message = sanitize_textarea_field($message);
        $approver_id = $admin_id ? absint($admin_id) : get_current_user_id();
        update_post_meta($request_id, '_pca_decision_reason', $clean_message);
        update_post_meta($request_id, '_pca_decided_by', $approver_id);
        update_post_meta($request_id, '_pca_decided_at', current_time('mysql'));
        wp_update_post(array(
            'ID'          => $request_id,
            'post_status' => 'pca_rejected',
        ));

        $this->notify_editor($request, 'rejected', $clean_message);
        return true;
    }

    /**
     * Permanently deletes an approved or rejected approval request and its metadata.
     * Pending requests cannot be deleted.
     *
     * @param int $request_id Approval request post ID.
     * @return true|WP_Error
     */
    public function delete_request($request_id) {
        $request_id = absint($request_id);
        $request = $request_id ? get_post($request_id) : null;

        if (!$request || self::POST_TYPE !== $request->post_type) {
            return new WP_Error('invalid_request', __('Approval request not found.', 'pscore-content-approval'));
        }

        if (!in_array($request->post_status, array('pca_approved', 'pca_rejected'), true)) {
            return new WP_Error(
                'cannot_delete_pending',
                __('Only approved or rejected requests can be deleted.', 'pscore-content-approval')
            );
        }

        $deleted = wp_delete_post($request_id, true);
        if (!$deleted) {
            return new WP_Error('delete_failed', __('The approval request could not be deleted.', 'pscore-content-approval'));
        }

        return true;
    }

    /**
     * Renders a read-only frontend preview with proposed core fields and metadata
     * applied in memory only (no database writes).
     */
    public function maybe_render_frontend_preview() {
        if (!isset($_GET['pca_preview'])) {
            return;
        }

        $request_id = absint($_GET['pca_preview']);
        if (!$request_id || !is_user_logged_in()) {
            wp_die(esc_html__('You do not have permission to preview this request.', 'pscore-content-approval'), 403);
        }

        $nonce = isset($_GET['_wpnonce']) ? sanitize_text_field(wp_unslash($_GET['_wpnonce'])) : '';
        if (!wp_verify_nonce($nonce, 'pca_preview_' . $request_id)) {
            wp_die(esc_html__('Preview link has expired or is invalid.', 'pscore-content-approval'), 403);
        }

        $request = get_post($request_id);
        if (!$request || self::POST_TYPE !== $request->post_type) {
            wp_die(esc_html__('Approval request not found.', 'pscore-content-approval'), 404);
        }

        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to preview this request.', 'pscore-content-approval'), 403);
        }

        $target_id = absint(get_post_meta($request_id, '_pca_target_id', true));
        $target = get_post($target_id);
        $payload = get_post_meta($request_id, '_pca_payload', true);
        if (!$target || !is_array($payload)) {
            wp_die(esc_html__('The target content no longer exists.', 'pscore-content-approval'), 404);
        }

        $side = isset($_GET['pca_side']) ? sanitize_key(wp_unslash($_GET['pca_side'])) : 'proposed';
        if (!in_array($side, array('current', 'proposed'), true)) {
            $side = 'proposed';
        }
        $is_embed = isset($_GET['pca_embed']) && '1' === (string) $_GET['pca_embed'];

        $original_core = isset($payload['original']['core']) && is_array($payload['original']['core'])
            ? $payload['original']['core']
            : array();
        $original_meta = isset($payload['original']['meta']) && is_array($payload['original']['meta'])
            ? $payload['original']['meta']
            : array();
        $core_changes = isset($payload['core_changes']) ? (array) $payload['core_changes'] : array();

        $preview_core = array();
        $meta_overrides = array(
            '_elementor_element_cache' => null,
        );

        if ('current' === $side) {
            $preview_core = $original_core;
            foreach ($original_meta as $meta_key => $values) {
                if (in_array($meta_key, $this->ignored_meta_keys, true)) {
                    continue;
                }
                if (is_array($values) && !empty($values)) {
                    // get_post_meta($id) returns raw serialized strings; unserialize so
                    // WordPress/Elementor receive native arrays when short-circuiting.
                    $meta_overrides[$meta_key] = array(
                        '__pca_rows' => array_map('maybe_unserialize', array_values($values)),
                    );
                }
            }
        } else {
            $preview_core = array_merge($original_core, $core_changes);
            $raw_overrides = $this->build_meta_override_map($target_id, (array) ($payload['meta_operations'] ?? array()));
            foreach ($raw_overrides as $meta_key => $val) {
                $meta_overrides[$meta_key] = null === $val
                    ? null
                    : array('__pca_rows' => array(maybe_unserialize($val)));
            }
        }

        // Prevent Elementor/WordPress from writing regenerated caches during preview.
        $block_meta_writes = function ($check) {
            unset($check);
            return true;
        };

        $this->previewing = true;
        $this->preview_context = array(
            'request_id'     => $request_id,
            'target_id'      => $target_id,
            'side'           => $side,
            'core_changes'   => $preview_core,
            'meta_overrides' => $meta_overrides,
        );

        if ($is_embed) {
            show_admin_bar(false);
        }

        add_filter('get_post_metadata', array($this, 'filter_preview_meta'), 999, 4);
        add_filter('update_post_metadata', $block_meta_writes, 1, 1);
        add_filter('add_post_metadata', $block_meta_writes, 1, 1);
        add_filter('delete_post_metadata', $block_meta_writes, 1, 1);
        add_filter('the_title', array($this, 'filter_preview_title'), 999, 2);
        add_filter('the_content', array($this, 'filter_preview_content'), 1);

        $title = isset($preview_core['post_title']) ? (string) $preview_core['post_title'] : $target->post_title;
        $edit_mode = $this->get_preview_meta_value($target_id, '_elementor_edit_mode');
        $is_elementor = ('builder' === $edit_mode) || !empty($meta_overrides['_elementor_data']);

        $rendered_html = '';
        $render_error = '';
        try {
            if ($is_elementor && class_exists('\\Elementor\\Plugin')) {
                $plugin = \Elementor\Plugin::$instance;
                if (isset($plugin->frontend)) {
                    $rendered_html = (string) $plugin->frontend->get_builder_content_for_display($target_id, true);
                }
            }

            if ('' === $rendered_html) {
                $content = isset($preview_core['post_content']) ? (string) $preview_core['post_content'] : $target->post_content;
                $rendered_html = (string) apply_filters('the_content', $content);
            }
        } catch (\Throwable $e) {
            $render_error = $e->getMessage();
        } finally {
            $this->previewing = false;
            remove_filter('get_post_metadata', array($this, 'filter_preview_meta'), 999);
            remove_filter('update_post_metadata', $block_meta_writes, 1);
            remove_filter('add_post_metadata', $block_meta_writes, 1);
            remove_filter('delete_post_metadata', $block_meta_writes, 1);
            remove_filter('the_title', array($this, 'filter_preview_title'), 999);
            remove_filter('the_content', array($this, 'filter_preview_content'), 1);
        }

        nocache_headers();
        if (!headers_sent()) {
            header('X-Frame-Options: SAMEORIGIN');
        }
        $side_label = 'current' === $side
            ? __('Current version', 'pscore-content-approval')
            : __('Proposed version', 'pscore-content-approval');
        $other_side = 'current' === $side ? 'proposed' : 'current';
        $body_classes = array('pca-preview-mode', 'pca-preview-side-' . $side, 'pca-hl-enabled');
        if ($is_embed) {
            $body_classes[] = 'pca-preview-embed';
        }
        ?>
        <!doctype html>
        <html <?php language_attributes(); ?>>
        <head>
            <meta charset="<?php bloginfo('charset'); ?>">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title><?php echo esc_html(sprintf('%s: %s', $side_label, $title)); ?></title>
            <?php wp_head(); ?>
            <style>
                .pca-preview-embed {
                    margin-top: 0 !important;
                }
                .pca-preview-embed #wpadminbar {
                    display: none !important;
                }
                .pca-preview-banner {
                    position: sticky;
                    top: 0;
                    z-index: 99999;
                    background: #1d2327;
                    color: #fff;
                    padding: 10px 18px;
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                    font-size: 13px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    gap: 12px;
                    flex-wrap: wrap;
                }
                .pca-preview-banner a {
                    color: #72aee6;
                    text-decoration: underline;
                    margin-left: 12px;
                }
                .pca-preview-shell {
                    max-width: 1200px;
                    margin: 0 auto;
                    padding: 20px;
                }
                .pca-preview-embed .pca-preview-shell {
                    max-width: 100%;
                    padding: 14px;
                }
                .pca-preview-page-title {
                    margin: 0 0 18px;
                    padding: 0 0 10px;
                    border-bottom: 1px solid #e0e0e0;
                    font-size: 26px;
                    line-height: 1.25;
                }
                .pca-preview-embed a {
                    cursor: default;
                }
                /* Highlight styles toggled via body.pca-hl-enabled */
                body.pca-hl-enabled [data-pca-diff="added"] {
                    outline: 3px solid #00a32a !important;
                    outline-offset: 2px !important;
                    background-color: rgba(0, 163, 42, 0.08) !important;
                    position: relative;
                }
                body.pca-hl-enabled [data-pca-diff="removed"] {
                    outline: 3px solid #d63638 !important;
                    outline-offset: 2px !important;
                    background-color: rgba(214, 54, 56, 0.08) !important;
                    position: relative;
                }
                body.pca-hl-enabled [data-pca-diff="changed"] {
                    outline: 2px dashed #dba617 !important;
                    outline-offset: 2px !important;
                    background-color: rgba(219, 166, 23, 0.08) !important;
                    position: relative;
                }
                body.pca-hl-enabled img[data-pca-img-diff="changed"],
                body.pca-hl-enabled img[data-pca-img-diff="added"] {
                    outline: 4px solid #00a32a !important;
                    outline-offset: 2px !important;
                }
                body.pca-hl-enabled img[data-pca-img-diff="removed"] {
                    outline: 4px solid #d63638 !important;
                    outline-offset: 2px !important;
                }
                body.pca-hl-enabled mark.pca-diff-ins {
                    background: #b7f2c2 !important;
                    color: #0b3d15 !important;
                    padding: 0 2px;
                    border-radius: 2px;
                }
                body.pca-hl-enabled mark.pca-diff-del {
                    background: #f9c2c4 !important;
                    color: #5c0f12 !important;
                    text-decoration: line-through;
                    padding: 0 2px;
                    border-radius: 2px;
                }
                body.pca-hl-enabled .pca-hl-badge {
                    position: absolute;
                    top: -10px;
                    right: 4px;
                    z-index: 9999;
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                    font-size: 10px;
                    font-weight: 700;
                    line-height: 1;
                    letter-spacing: 0.02em;
                    text-transform: uppercase;
                    padding: 3px 6px;
                    border-radius: 3px;
                    color: #fff;
                    pointer-events: none;
                    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
                }
                body.pca-hl-enabled .pca-hl-badge--added { background: #008a20; }
                body.pca-hl-enabled .pca-hl-badge--removed { background: #d63638; }
                body.pca-hl-enabled .pca-hl-badge--changed { background: #996800; }
                body.pca-hl-enabled .pca-hl-focus {
                    box-shadow: 0 0 0 5px rgba(34, 113, 177, 0.45) !important;
                    transition: box-shadow 0.25s ease;
                }
                body:not(.pca-hl-enabled) .pca-hl-badge {
                    display: none !important;
                }
                body:not(.pca-hl-enabled) mark.pca-diff-ins,
                body:not(.pca-hl-enabled) mark.pca-diff-del {
                    background: transparent !important;
                    color: inherit !important;
                    text-decoration: none !important;
                    padding: 0 !important;
                }
                body:not(.pca-hl-enabled) mark.pca-diff-del {
                    text-decoration: none !important;
                }
            </style>
        </head>
        <body <?php body_class($body_classes); ?> data-pca-side="<?php echo esc_attr($side); ?>">
            <?php if (!$is_embed) : ?>
                <div class="pca-preview-banner">
                    <span>
                        <strong><?php echo esc_html($side_label); ?></strong> &mdash;
                        <?php echo esc_html($title); ?>
                        (<?php esc_html_e('live page is unchanged', 'pscore-content-approval'); ?>)
                    </span>
                    <span>
                        <a href="<?php echo esc_url($this->get_preview_url($request_id, $other_side, false)); ?>">
                            <?php echo 'current' === $other_side ? esc_html__('View current version', 'pscore-content-approval') : esc_html__('View proposed version', 'pscore-content-approval'); ?>
                        </a>
                        <a href="<?php echo esc_url(admin_url('admin.php?page=' . self::MENU_SLUG . '&approval_id=' . $request_id)); ?>">
                            <?php esc_html_e('Back to approval review', 'pscore-content-approval'); ?>
                        </a>
                    </span>
                </div>
            <?php endif; ?>
            <main class="pca-preview-shell" id="pca-preview-root"<?php echo '' !== $render_error ? ' data-pca-error="1"' : ''; ?>>
                <?php if ('' !== $render_error) : ?>
                    <div style="padding:16px;border:1px solid #d63638;background:#fcf0f1;color:#8a2424;">
                        <strong><?php esc_html_e('Preview render error:', 'pscore-content-approval'); ?></strong>
                        <?php echo esc_html(current_user_can('manage_options') ? $render_error : __('Unable to render this preview.', 'pscore-content-approval')); ?>
                    </div>
                <?php else : ?>
                    <?php if (!$is_elementor || isset($core_changes['post_title'])) : ?>
                        <h1 class="pca-preview-page-title" data-pca-role="page-title"><?php echo esc_html($title); ?></h1>
                    <?php endif; ?>
                    <?php echo $rendered_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <?php endif; ?>
            </main>
            <?php if ($is_embed) : ?>
                <script>
                    document.addEventListener('click', function (e) {
                        var link = e.target && e.target.closest ? e.target.closest('a') : null;
                        if (link) { e.preventDefault(); }
                    }, true);
                </script>
            <?php endif; ?>
            <?php wp_footer(); ?>
        </body>
        </html>
        <?php
        exit;
    }

    public function filter_preview_meta($value, $object_id, $meta_key, $single) {
        if (!$this->previewing || !$this->preview_context || (int) $object_id !== (int) $this->preview_context['target_id']) {
            return $value;
        }

        $overrides = $this->preview_context['meta_overrides'];
        if (!array_key_exists($meta_key, $overrides)) {
            return $value;
        }

        $override = $overrides[$meta_key];
        if (null === $override) {
            return $single ? '' : array();
        }

        if (is_array($override) && array_key_exists('__pca_rows', $override)) {
            $rows = $override['__pca_rows'];
            return $single ? array($rows[0] ?? '') : $rows;
        }

        return $single ? array($override) : array($override);
    }

    public function filter_preview_title($title, $post_id = 0) {
        if (!$this->previewing || !$this->preview_context || (int) $post_id !== (int) $this->preview_context['target_id']) {
            return $title;
        }

        if (isset($this->preview_context['core_changes']['post_title'])) {
            return (string) $this->preview_context['core_changes']['post_title'];
        }

        return $title;
    }

    public function filter_preview_content($content) {
        if (!$this->previewing || !$this->preview_context) {
            return $content;
        }

        if (isset($this->preview_context['core_changes']['post_content'])) {
            return (string) $this->preview_context['core_changes']['post_content'];
        }

        return $content;
    }

    public function get_moderated_post_types() {
        $settings = $this->get_settings();
        $post_types = array_values(array_filter((array) ($settings['post_types'] ?? array('post', 'page')), 'post_type_exists'));
        return array_values(array_unique($post_types));
    }

    public function get_settings() {
        $settings = get_option('pscore_content_approval_settings', array());
        return is_array($settings) ? $settings : array();
    }

    public function sanitize_reason($reason) {
        return trim(sanitize_textarea_field((string) $reason));
    }

    public function current_user_is_moderated($user_id = 0) {
        $user = $user_id ? get_user_by('id', $user_id) : wp_get_current_user();
        if (!$user || !$user->exists() || user_can($user, 'manage_options')) {
            return false;
        }

        $roles = (array) ($this->get_settings()['roles'] ?? array('editor'));
        return (bool) array_intersect($roles, (array) $user->roles);
    }

    public function get_post_language_label($post_id) {
        if (!$post_id) {
            return '';
        }

        if (function_exists('pll_get_post_language')) {
            $name = pll_get_post_language($post_id, 'name');
            return is_string($name) ? $name : '';
        }

        return '';
    }

    public function get_preview_url($request_id, $side = 'proposed', $embed = false) {
        $args = array(
            'pca_preview' => absint($request_id),
            'pca_side'    => in_array($side, array('current', 'proposed'), true) ? $side : 'proposed',
        );
        if ($embed) {
            $args['pca_embed'] = '1';
        }
        return wp_nonce_url(
            add_query_arg($args, home_url('/')),
            'pca_preview_' . absint($request_id)
        );
    }

    private function should_moderate_post($post_id, $post_type) {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return false;
        }
        if ($this->applying || $this->previewing || self::POST_TYPE === $post_type || !$this->current_user_is_moderated()) {
            return false;
        }
        if (!$post_type && $post_id) {
            $post_type = get_post_type($post_id);
        }
        return in_array($post_type, $this->get_moderated_post_types(), true);
    }

    private function is_revision_or_autosave($post_id) {
        if (!$post_id) {
            return false;
        }
        return (bool) (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id));
    }

    private function is_elementor_ajax_request() {
        if (!wp_doing_ajax()) {
            return false;
        }
        $action = isset($_REQUEST['action']) ? sanitize_key(wp_unslash($_REQUEST['action'])) : '';
        return 'elementor_ajax' === $action;
    }

    private function is_rest_request() {
        return defined('REST_REQUEST') && REST_REQUEST;
    }

    private function detect_request_source() {
        if ('' !== $this->active_source) {
            return $this->active_source;
        }
        if ($this->is_elementor_ajax_request()) {
            return 'elementor';
        }
        if ($this->is_rest_request()) {
            return 'gutenberg';
        }
        return 'classic';
    }

    private function get_current_reason($elementor_data = null) {
        if (isset($_POST[self::REASON_KEY])) {
            $posted_reason = $this->sanitize_reason(wp_unslash($_POST[self::REASON_KEY]));
            if ('' !== $posted_reason) {
                return $posted_reason;
            }
        }

        if (isset($_REQUEST[self::REASON_KEY])) {
            $req_reason = $this->sanitize_reason(wp_unslash($_REQUEST[self::REASON_KEY]));
            if ('' !== $req_reason) {
                return $req_reason;
            }
        }

        if (!empty($_SERVER[self::REASON_HEADER])) {
            $header_value = rawurldecode((string) wp_unslash($_SERVER[self::REASON_HEADER]));
            $header_reason = $this->sanitize_reason($header_value);
            if ('' !== $header_reason) {
                return $header_reason;
            }
        }

        if (is_array($elementor_data)) {
            $nested = $elementor_data[self::REASON_KEY]
                ?? ($elementor_data['settings'][self::REASON_KEY] ?? '');
            if (is_string($nested) && '' !== $nested) {
                $nested_reason = $this->sanitize_reason($nested);
                if ('' !== $nested_reason) {
                    return $nested_reason;
                }
            }
        }

        return $this->current_reason;
    }

    private function normalize_post_data($data) {
        $normalized = array();
        foreach ($this->core_fields as $field) {
            if (array_key_exists($field, $data)) {
                $normalized[$field] = wp_unslash($data[$field]);
            }
        }
        return $normalized;
    }

    private function snapshot_post($post_id) {
        if (!$post_id || !($post = get_post($post_id))) {
            return array();
        }

        $core = array();
        foreach ($this->core_fields as $field) {
            $core[$field] = $post->$field;
        }

        $taxonomies = array();
        foreach (get_object_taxonomies($post->post_type, 'objects') as $taxonomy => $object) {
            if (empty($object->show_ui) && empty($object->show_in_rest) && !in_array($taxonomy, array('language', 'post_translations'), true)) {
                continue;
            }
            $terms = wp_get_object_terms($post_id, $taxonomy, array('fields' => 'all'));
            $taxonomies[$taxonomy] = is_wp_error($terms) ? array() : wp_list_pluck($terms, $object->hierarchical ? 'term_id' : 'slug');
        }

        return array(
            'core'       => $core,
            'meta'       => get_post_meta($post_id),
            'taxonomies' => $taxonomies,
        );
    }

    private function restore_core_data($data, $original) {
        if (empty($original['core'])) {
            return $data;
        }

        foreach ($original['core'] as $field => $value) {
            $data[$field] = is_string($value) ? wp_slash($value) : $value;
        }
        return $data;
    }

    private function capture_meta_operation($check, $post_id, $meta_key, $operation) {
        if ($this->applying || $this->previewing || $this->is_revision_or_autosave($post_id) || !isset($this->states[$post_id])) {
            return $check;
        }

        $key = (string) $meta_key;

        if (self::REASON_KEY === $key) {
            $reason = $this->sanitize_reason($operation['value'] ?? '');
            if ('' !== $reason) {
                $this->states[$post_id]['reason'] = $reason;
            }
            return true;
        }

        if (in_array($key, $this->ignored_meta_keys, true)) {
            return $check;
        }

        // Ignore meta updates that do not actually change the stored value.
        if ('update' === ($operation['action'] ?? '') && empty($operation['previous'])) {
            $existing_raw = $this->states[$post_id]['original']['meta'][$key][0] ?? null;
            $new_raw = maybe_serialize($operation['value']);
            if (null !== $existing_raw && $this->meta_values_equal($existing_raw, $new_raw)) {
                $this->remove_pending_update_for_key($post_id, $key);
                return true;
            }
        }

        $operation['key'] = $key;

        // Deduplicate repeated single-key updates within the same save request.
        if ('update' === ($operation['action'] ?? '') && empty($operation['previous'])) {
            $this->remove_pending_update_for_key($post_id, $key);
        }

        $this->states[$post_id]['meta_operations'][] = $operation;
        return true;
    }

    private function remove_pending_update_for_key($post_id, $key) {
        if (empty($this->states[$post_id]['meta_operations'])) {
            return;
        }
        $this->states[$post_id]['meta_operations'] = array_values(array_filter(
            $this->states[$post_id]['meta_operations'],
            function ($op) use ($key) {
                return !(($op['key'] ?? '') === $key && ($op['action'] ?? '') === 'update' && empty($op['previous']));
            }
        ));
    }

    private function meta_values_equal($existing_serialized, $new_serialized) {
        if ((string) $existing_serialized === (string) $new_serialized) {
            return true;
        }

        if (is_string($existing_serialized) && is_string($new_serialized)) {
            $old_json = json_decode($existing_serialized, true);
            $old_err = json_last_error();
            $new_json = json_decode($new_serialized, true);
            $new_err = json_last_error();
            if (JSON_ERROR_NONE === $old_err && JSON_ERROR_NONE === $new_err && $old_json === $new_json) {
                return true;
            }
        }

        return false;
    }

    private function build_meta_override_map($target_id, $operations) {
        $overrides = array();
        foreach ($operations as $operation) {
            $key = (string) ($operation['key'] ?? '');
            if ('' === $key) {
                continue;
            }
            if ('delete' === ($operation['action'] ?? '')) {
                $overrides[$key] = null;
            } else {
                $overrides[$key] = $operation['value'] ?? '';
            }
        }
        unset($target_id);
        return $overrides;
    }

    private function get_preview_meta_value($target_id, $meta_key) {
        if ($this->preview_context && array_key_exists($meta_key, $this->preview_context['meta_overrides'])) {
            $override = $this->preview_context['meta_overrides'][$meta_key];
            if (null === $override) {
                return '';
            }
            if (is_array($override) && array_key_exists('__pca_rows', $override)) {
                return $override['__pca_rows'][0] ?? '';
            }
            return $override;
        }
        return get_post_meta($target_id, $meta_key, true);
    }

    private function state_has_changes($state) {
        $original_core = (array) ($state['original']['core'] ?? array());
        foreach ((array) $state['proposed'] as $field => $value) {
            if ((string) ($original_core[$field] ?? '') !== (string) $value) {
                return true;
            }
        }
        return !empty($state['meta_operations']) || !empty($state['terms']);
    }

    private function create_request($state, $add_admin_notice = true) {
        $core_changes = array();
        $original_core = (array) ($state['original']['core'] ?? array());
        foreach ((array) $state['proposed'] as $field => $value) {
            if ((string) ($original_core[$field] ?? '') !== (string) $value) {
                $core_changes[$field] = $value;
            }
        }

        $payload = array(
            'core_changes'    => $core_changes,
            'meta_operations' => $state['meta_operations'],
            'terms'           => $state['terms'],
            'original'        => $state['original'],
            'proposed'        => $state['proposed'],
        );

        $target = get_post($state['post_id']);
        $target_name = $target ? $target->post_title : ($state['proposed']['post_title'] ?? __('Untitled', 'pscore-content-approval'));
        $request_id = wp_insert_post(array(
            'post_type'    => self::POST_TYPE,
            'post_status'  => 'pca_pending',
            'post_title'   => sprintf(
                __('Approval request for %s', 'pscore-content-approval'),
                $target_name
            ),
            'post_content' => $state['reason'],
            'post_author'  => get_current_user_id(),
        ), true);

        if (is_wp_error($request_id)) {
            return $request_id;
        }

        update_post_meta($request_id, '_pca_target_id', (int) $state['post_id']);
        update_post_meta($request_id, '_pca_payload', $this->slash_meta_value($payload));
        update_post_meta($request_id, '_pca_submitted_at', current_time('mysql'));
        update_post_meta($request_id, '_pca_request_source', sanitize_key($state['source'] ?? 'unknown'));
        $this->notify_administrators($request_id, $state['post_id'], $state['reason']);

        if ($add_admin_notice) {
            $this->add_notice(
                'success',
                __('Your changes were submitted for administrator approval. The currently published version remains unchanged.', 'pscore-content-approval')
            );
        }

        return $request_id;
    }

    private function apply_meta_operation($post_id, $operation) {
        $key = (string) ($operation['key'] ?? '');
        if ('' === $key) {
            return;
        }

        // Meta values captured from *_post_metadata filters are already unslashed;
        // re-slash before writing so JSON strings like _elementor_data keep valid backslashes.
        switch ($operation['action'] ?? '') {
            case 'add':
                add_post_meta(
                    $post_id,
                    $key,
                    $this->slash_meta_value($operation['value'] ?? ''),
                    !empty($operation['unique'])
                );
                break;
            case 'delete':
                if (!empty($operation['delete_all'])) {
                    delete_post_meta($post_id, $key);
                } else {
                    delete_post_meta($post_id, $key, $this->slash_meta_value($operation['value'] ?? ''));
                }
                break;
            case 'update':
                $previous = $operation['previous'] ?? '';
                update_post_meta(
                    $post_id,
                    $key,
                    $this->slash_meta_value($operation['value'] ?? ''),
                    '' === $previous ? '' : $this->slash_meta_value($previous)
                );
                break;
        }
    }

    private function slash_meta_value($value) {
        if (is_string($value)) {
            return wp_slash($value);
        }
        if (is_array($value)) {
            $slashed = array();
            foreach ($value as $k => $v) {
                $slashed[is_string($k) ? wp_slash($k) : $k] = $this->slash_meta_value($v);
            }
            return $slashed;
        }
        return $value;
    }

    private function clear_editor_caches($post_id) {
        delete_post_meta($post_id, '_elementor_element_cache');

        if (class_exists('\\Elementor\\Core\\Files\\CSS\\Post')) {
            $css_file = new \Elementor\Core\Files\CSS\Post($post_id);
            $css_file->delete();
        }

        if (class_exists('\\Elementor\\Plugin')) {
            $plugin = \Elementor\Plugin::$instance;
            if (isset($plugin->files_manager)) {
                $plugin->files_manager->clear_cache();
            }
        }

        wp_save_post_revision($post_id);
        do_action('pscore_content_approval_applied', $post_id);
    }

    private function notify_administrators($request_id, $target_id, $reason) {
        $settings = $this->get_settings();
        $recipients = preg_split('/[\s,;]+/', (string) ($settings['emails'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);
        if (empty($recipients)) {
            $recipients = wp_list_pluck(get_users(array('role' => 'administrator', 'fields' => array('user_email'))), 'user_email');
        }

        $url = admin_url('admin.php?page=' . self::MENU_SLUG . '&approval_id=' . $request_id);
        $target = get_post($target_id);
        $subject = sprintf(__('[%s] Content approval required', 'pscore-content-approval'), wp_specialchars_decode(get_bloginfo('name')));
        $message = sprintf(
            "%s\n\n%s\n%s\n\n%s",
            sprintf(__('A change to "%s" was submitted by %s.', 'pscore-content-approval'), $target ? $target->post_title : $target_id, wp_get_current_user()->display_name),
            __('Reason:', 'pscore-content-approval'),
            $reason,
            $url
        );
        wp_mail($recipients, $subject, $message);
    }

    private function notify_editor($request, $status, $message) {
        $editor = get_user_by('id', (int) $request->post_author);
        if (!$editor || !is_email($editor->user_email)) {
            return;
        }

        $subject = sprintf(
            __('Your content change was %s', 'pscore-content-approval'),
            'approved' === $status ? __('approved', 'pscore-content-approval') : __('rejected', 'pscore-content-approval')
        );
        $target_id = absint(get_post_meta($request->ID, '_pca_target_id', true));
        $target_url = $target_id ? get_permalink($target_id) : '';
        $body = $message;
        if ($target_url) {
            $body .= "\n\n" . $target_url;
        }

        wp_mail(
            $editor->user_email,
            sprintf('[%s] %s', wp_specialchars_decode(get_bloginfo('name')), $subject),
            $body
        );
    }

    private function add_notice($type, $message) {
        $user_id = get_current_user_id();
        if (!$user_id) {
            return;
        }
        set_transient('pca_notice_' . $user_id, array(
            'type'    => $type,
            'message' => $message,
        ), MINUTE_IN_SECONDS);
    }
}
