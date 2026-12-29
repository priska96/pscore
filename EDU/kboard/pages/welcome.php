<?php if (!defined('ABSPATH')) exit; ?>
<div class="welcome-panel-content">
    <p><strong>KBoard</strong> <?php echo esc_html(KBOARD_VERSION); ?>
    <?php if (defined('KBOARD_COMMNETS_VERSION')): ?>
        · <strong>KBoard Comments</strong> <?php echo esc_html(KBOARD_COMMNETS_VERSION); ?>
    <?php endif; ?>
    </p>
</div>
