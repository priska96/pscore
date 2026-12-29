<?php
/**
 * Plugin Name: PSCORE Content Approval
 * Description: Requires administrator approval before editors can publish or update selected content.
 * Version: 1.4.1
 * Author: PSCORE
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Text Domain: pscore-content-approval
 */

if (!defined('ABSPATH')) {
    exit;
}

define('PSCORE_CONTENT_APPROVAL_VERSION', '1.4.1');
define('PSCORE_CONTENT_APPROVAL_FILE', __FILE__);
define('PSCORE_CONTENT_APPROVAL_DIR', plugin_dir_path(__FILE__));
define('PSCORE_CONTENT_APPROVAL_URL', plugin_dir_url(__FILE__));

require_once PSCORE_CONTENT_APPROVAL_DIR . 'includes/class-pscore-content-approval.php';
require_once PSCORE_CONTENT_APPROVAL_DIR . 'includes/class-pscore-content-approval-admin.php';

function pscore_content_approval() {
    static $plugin = null;

    if (null === $plugin) {
        $plugin = new PSCORE_Content_Approval();
        $plugin->init();
    }

    return $plugin;
}

pscore_content_approval();

register_activation_hook(__FILE__, array('PSCORE_Content_Approval', 'activate'));
register_deactivation_hook(__FILE__, 'flush_rewrite_rules');
