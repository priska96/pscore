<?php
// Never deliver clone mail externally. Only the isolated EDU instance uses Mailpit.
if (wp_get_environment_type() !== 'local' || !defined('WP_HOME') || WP_HOME !== 'http://localhost:8081') {
    add_filter('pre_wp_mail','__return_false',PHP_INT_MAX);
} else {
    // WordPress derives wordpress@localhost from WP_HOME, which PHPMailer rejects.
    add_filter('wp_mail_from',static function ($from) {
        return is_email($from) ? $from : 'wordpress@edu.test';
    },PHP_INT_MAX);
    add_action('phpmailer_init',static function ($mailer) {
        $mailer->isSMTP();
        $mailer->Host = 'mailpit';
        $mailer->Port = 1025;
        $mailer->SMTPAuth = false;
        $mailer->SMTPAutoTLS = false;
        $mailer->SMTPSecure = '';
        $mailer->clearAllRecipients();
        $mailer->addAddress('it@pscore.org');
    },PHP_INT_MAX);
}
add_filter('pre_option_blog_public',function(){return '0';});
add_filter('option_active_plugins',function($plugins){
 return array_values(preg_grep('~^(wordfence|updraftplus|wp-statistics)/~',$plugins,PREG_GREP_INVERT));
});
