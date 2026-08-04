<?php
$ulif_auth_message = isset($_SESSION['message']) ? trim((string) $_SESSION['message']) : '';

if ($ulif_auth_message !== ''):
    $ulif_auth_type = isset($_SESSION['message_type']) ? strtolower((string) $_SESSION['message_type']) : '';
    $ulif_auth_allowed_types = ['success', 'info', 'warning', 'error'];

    if (!in_array($ulif_auth_type, $ulif_auth_allowed_types, true)) {
        $ulif_auth_success_messages = [
            t('succes'),
            t('created_account'),
            t('compte_active'),
            t('paiement_message_connect'),
            t('youre_disconnect'),
            t('reset_pass_mail'),
            t('message_sent'),
        ];
        $ulif_auth_info_messages = [
            t('not_activated'),
            t('contact_admin_activation'),
            t('update_pass'),
            t('connect_yourself'),
            t('register_to_subscribe'),
            t('choose_plan'),
            t('connect_to_buy'),
        ];
        $ulif_auth_warning_messages = [
            t('existing_account'),
            t('admin_dont_need_plan'),
        ];

        if (in_array($ulif_auth_message, $ulif_auth_success_messages, true)) {
            $ulif_auth_type = 'success';
        } elseif (in_array($ulif_auth_message, $ulif_auth_info_messages, true)) {
            $ulif_auth_type = 'info';
        } elseif (in_array($ulif_auth_message, $ulif_auth_warning_messages, true)) {
            $ulif_auth_type = 'warning';
        } else {
            $ulif_auth_type = 'error';
        }
    }

    $ulif_auth_icons = [
        'success' => 'fa-check-circle',
        'info' => 'fa-info-circle',
        'warning' => 'fa-exclamation-triangle',
        'error' => 'fa-times-circle',
    ];
    $ulif_auth_role = $ulif_auth_type === 'error' ? 'alert' : 'status';
    $ulif_auth_close_label = isset($lg) && $lg === 'fr' ? 'Fermer' : 'Close';
?>
<div class="ulif-auth-toast-region" aria-live="polite" aria-atomic="true">
    <aside class="ulif-auth-toast ulif-auth-toast--<?=htmlspecialchars($ulif_auth_type, ENT_QUOTES, 'UTF-8')?>"
        role="<?=htmlspecialchars($ulif_auth_role, ENT_QUOTES, 'UTF-8')?>"
        data-auth-toast
        data-duration="7000">
        <span class="ulif-auth-toast__icon" aria-hidden="true">
            <i class="fa <?=htmlspecialchars($ulif_auth_icons[$ulif_auth_type], ENT_QUOTES, 'UTF-8')?>"></i>
        </span>
        <div class="ulif-auth-toast__content">
            <p><?=htmlspecialchars($ulif_auth_message, ENT_QUOTES, 'UTF-8')?></p>
            <?php if (isset($_SESSION['user_tmp'])): ?>
                <a href="<?=base_url().$lg.'/rl/1'?>"><?=t('resend_link')?></a>
            <?php endif; ?>
        </div>
        <button type="button" class="ulif-auth-toast__close" data-auth-toast-close aria-label="<?=htmlspecialchars($ulif_auth_close_label, ENT_QUOTES, 'UTF-8')?>">
            <i class="fa fa-times" aria-hidden="true"></i>
        </button>
        <span class="ulif-auth-toast__progress" aria-hidden="true"></span>
    </aside>
</div>
<?php
    unset($_SESSION['message'], $_SESSION['message_type']);
endif;
?>
