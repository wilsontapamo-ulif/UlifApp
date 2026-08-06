<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$ulif_toast_message = isset($flash_message) ? trim((string) $flash_message) : '';
if ($ulif_toast_message !== ''):
    $ulif_toast_type = isset($_SESSION['message_type']) ? strtolower((string) $_SESSION['message_type']) : '';
    $ulif_toast_allowed_types = array('success', 'info', 'warning', 'error');

    if (!in_array($ulif_toast_type, $ulif_toast_allowed_types, true)) {
        $ulif_toast_message_lower = function_exists('mb_strtolower')
            ? mb_strtolower($ulif_toast_message, 'UTF-8')
            : strtolower($ulif_toast_message);
        if (strpos($ulif_toast_message_lower, 'succ') !== false || strpos($ulif_toast_message_lower, 'félicitation') !== false || strpos($ulif_toast_message_lower, 'bravo') !== false || strpos($ulif_toast_message_lower, 'confirmé') !== false || strpos($ulif_toast_message_lower, 'envoyé') !== false || strpos($ulif_toast_message_lower, 'réinitialis') !== false) {
            $ulif_toast_type = 'success';
        } elseif (strpos($ulif_toast_message_lower, 'erreur') !== false || strpos($ulif_toast_message_lower, 'échou') !== false || strpos($ulif_toast_message_lower, 'introuvable') !== false || strpos($ulif_toast_message_lower, 'échoué') !== false || strpos($ulif_toast_message_lower, 'no data') !== false) {
            $ulif_toast_type = 'error';
        } elseif (strpos($ulif_toast_message_lower, 'abonnement') !== false || strpos($ulif_toast_message_lower, 'souscri') !== false || strpos($ulif_toast_message_lower, 'expir') !== false) {
            $ulif_toast_type = 'warning';
        } else {
            $ulif_toast_type = 'info';
        }
    }

    $ulif_toast_icons = array(
        'success' => 'fa-check-circle',
        'info' => 'fa-info-circle',
        'warning' => 'fa-exclamation-triangle',
        'error' => 'fa-times-circle',
    );
?>
<div class="ulif-app-toast-region" aria-live="polite" aria-atomic="true">
    <aside class="ulif-app-toast ulif-app-toast--<?=$ulif_toast_type?>" role="<?=$ulif_toast_type === 'error' ? 'alert' : 'status'?>" data-app-toast data-duration="6000">
        <span class="ulif-app-toast__icon" aria-hidden="true"><i class="fa <?=$ulif_toast_icons[$ulif_toast_type]?>"></i></span>
        <div class="ulif-app-toast__content"><p><?=htmlspecialchars($ulif_toast_message, ENT_QUOTES, 'UTF-8')?></p></div>
        <button type="button" class="ulif-app-toast__close" data-app-toast-close aria-label="Fermer"><i class="fa fa-times" aria-hidden="true"></i></button>
        <span class="ulif-app-toast__progress" aria-hidden="true"></span>
    </aside>
</div>
<script>
(function () {
    var toast = document.querySelector('[data-app-toast]');
    if (!toast) { return; }
    var duration = parseInt(toast.getAttribute('data-duration'), 10) || 6000;
    var closeButton = toast.querySelector('[data-app-toast-close]');
    var dismissed = false;
    var timer;
    toast.style.setProperty('--ulif-app-toast-duration', duration + 'ms');

    function dismissToast() {
        if (dismissed) { return; }
        dismissed = true;
        window.clearTimeout(timer);
        toast.classList.remove('is-visible');
        toast.classList.add('is-leaving');
        window.setTimeout(function () {
            var region = toast.closest('.ulif-app-toast-region');
            if (region && region.parentNode) { region.parentNode.removeChild(region); }
        }, 480);
    }

    if (closeButton) { closeButton.addEventListener('click', dismissToast); }
    window.requestAnimationFrame(function () {
        window.requestAnimationFrame(function () {
            toast.classList.add('is-visible');
            timer = window.setTimeout(dismissToast, duration);
        });
    });
}());
</script>
<?php unset($_SESSION['message_type']); endif; ?>
