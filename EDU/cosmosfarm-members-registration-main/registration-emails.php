<?php
defined('ABSPATH') || exit;

// WP-Members sends the receipt at priority 25. Approval may happen in another request.
add_action('user_register', static function ($user_id) {
    if (is_admin() || ($_POST['a'] ?? '') !== 'register' || !isset($_POST['user_type'])) {
        return;
    }
    // Use the language rendered in the form even when the POST uses the site's default locale.
    $language = $_POST['pscore_registration_language'] ?? '';
    if (!$language) {
        $language = function_exists('pll_current_language') ? pll_current_language('slug') : '';
        $language = $language ?: substr(get_locale(), 0, 2);
    }
    if (in_array($language, ['ko', 'en'], true)) {
        update_user_meta($user_id, '_pscore_registration_language', $language);
    }
}, 10);

add_filter('wpmem_email_filter', static function ($mail) {
    $tag = $mail['tag'] ?? '';
    if (!in_array($tag, ['newmod', 'appmod', 'newreg'], true)) {
        return $mail;
    }
    $language = get_user_meta($mail['user_id'], '_pscore_registration_language', true);
    if (!in_array($language, ['ko', 'en'], true)) {
        return $mail;
    }
    $ko = $language === 'ko';
    if ($tag === 'newmod') {
        $mail['subj'] = $ko ? 'PSCORE EDU 회원가입 신청이 접수되었습니다' : 'PSCORE EDU registration received';
        $body = $ko
            ? "안녕하세요, [username]님.\n\nPSCORE EDU에 가입을 신청해 주셔서 감사합니다. 담당자가 신청 내용을 검토한 후 계정을 승인하면 이메일로 알려드립니다. 승인 후 로그인하실 수 있습니다."
            : "Hello [username],\n\nThank you for registering with PSCORE EDU. Our team will review your request and email you when your account is approved. You can sign in after approval.";
    } else {
        // Keep WP-Members' credential setup flow if the site generates passwords.
        if (!wpmem_user_sets_password()) {
            return $mail;
        }
        $login = get_permalink($ko ? 374 : 4649);
        if (!$login) {
            return $mail;
        }
        $approved = $tag === 'appmod';
        $mail['subj'] = $ko
            ? ($approved ? 'PSCORE EDU 회원가입이 승인되었습니다' : 'PSCORE EDU 회원가입이 완료되었습니다')
            : ($approved ? 'Your PSCORE EDU account has been approved' : 'Your PSCORE EDU account is ready');
        $body = $ko
            ? "안녕하세요, [username]님.\n\n{$mail['subj']}. 가입할 때 설정하신 비밀번호로 로그인해 주세요.\n\n로그인\n$login"
            : "Hello [username],\n\n{$mail['subj']}. Sign in with the password you chose when you registered.\n\nSign in\n$login";
    }
    $mail['body'] = str_replace("\n", $mail['line_break'], $body);
    $mail['footer'] = 'PSCORE EDU';
    return $mail;
});
