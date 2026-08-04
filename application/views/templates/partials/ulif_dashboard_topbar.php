<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$topbar_first_name = !empty($user->prenom) ? $user->prenom : (!empty($_SESSION['prenom']) ? $_SESSION['prenom'] : t('topbar_user_fallback'));
$topbar_last_name = !empty($user->nom) ? $user->nom : (!empty($_SESSION['nom']) ? $_SESSION['nom'] : '');
$topbar_initials = strtoupper(substr($topbar_first_name, 0, 1) . substr($topbar_last_name, 0, 1));
$topbar_profile_photo = '';
foreach (array('photo', 'photo_profil', 'avatar', 'img_user') as $topbar_photo_field) {
    if (!empty($user->{$topbar_photo_field})) {
        $topbar_profile_photo = $user->{$topbar_photo_field};
        break;
    }
}

$topbar_membership_level = isset($_SESSION['niveau_adhesion']) ? (int) $_SESSION['niveau_adhesion'] : 1;
$topbar_profile_label = $topbar_membership_level === 3
    ? t('topbar_member_annual')
    : ($topbar_membership_level === 2 ? t('topbar_member_monthly') : t('topbar_member_ulif'));
$topbar_unread = !empty($unread_messages_count) ? (int) $unread_messages_count : 0;
$topbar_notifications = isset($header_notifications) && is_array($header_notifications)
    ? $header_notifications
    : (isset($dashboard_announcements) && is_array($dashboard_announcements) ? array_slice($dashboard_announcements, 0, 3) : array());
$topbar_show_course_search = !in_array(isset($page) ? $page : '', array('stats', 'messages', 'settings', 'paiements'), true);
?>

<div class="ulif-dashboard-topbar-shell<?=$topbar_show_course_search ? '' : ' is-searchless'?> offset-md-2 col-sm-12 col-md-10">
    <header class="ulif-dashboard-topbar">
        <?php if ($topbar_show_course_search): ?>
        <form class="ulif-global-search" action="<?=site_url('u/search')?>" method="post" role="search" data-live-search data-search-endpoint="<?=site_url('u/search/suggestions')?>" data-fallback-image="<?=base_url('applogo.jpg')?>">
            <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'search')); ?>
            <label class="sr-only" for="ulif-global-search-input"><?=htmlspecialchars(t('topbar_search_label'), ENT_QUOTES, 'UTF-8')?></label>
            <input id="ulif-global-search-input" name="cle" type="search" placeholder="<?=htmlspecialchars(t('topbar_search_placeholder'), ENT_QUOTES, 'UTF-8')?>" autocomplete="off" aria-autocomplete="list" aria-controls="ulif-global-search-results" aria-expanded="false" required>
            <span class="ulif-search-shortcut" aria-hidden="true">Ctrl K</span>
            <input type="hidden" name="web" value="1">
            <div class="ulif-search-panel" id="ulif-global-search-results" hidden>
                <div class="ulif-search-panel-head">
                    <span class="ulif-search-status" role="status" aria-live="polite">Commencez à écrire pour explorer les formations</span>
                    <span class="ulif-search-count" aria-hidden="true"></span>
                </div>
                <div class="ulif-search-list" role="listbox" aria-label="Suggestions de formations"></div>
                <button type="submit" class="ulif-search-all" hidden>
                    <span>Voir tous les résultats</span>
                    <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?>
                </button>
            </div>
        </form>
        <?php endif; ?>
        <div class="ulif-topbar-actions">
            <div class="ulif-topbar-dropdown">
                <button type="button" class="ulif-icon-button ulif-dropdown-toggle" aria-label="<?=htmlspecialchars(t('topbar_notifications'), ENT_QUOTES, 'UTF-8')?>" aria-haspopup="true" aria-expanded="false" aria-controls="ulif-topbar-notifications-menu">
                    <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'bell-solid')); ?>
                    <?php if ($topbar_unread > 0): ?><span class="ulif-notification-dot"><?=min(99, $topbar_unread)?></span><?php endif; ?>
                </button>
                <div id="ulif-topbar-notifications-menu" class="ulif-dropdown-menu ulif-notifications-menu" role="menu" hidden>
                    <div class="ulif-dropdown-header"><div><small><?=htmlspecialchars(t('topbar_notifications'), ENT_QUOTES, 'UTF-8')?></small><strong><?=htmlspecialchars(t('topbar_latest_messages'), ENT_QUOTES, 'UTF-8')?></strong></div><?php if ($topbar_unread > 0): ?><span><?=$topbar_unread?> <?=htmlspecialchars($topbar_unread > 1 ? t('topbar_unread_plural') : t('topbar_unread_singular'), ENT_QUOTES, 'UTF-8')?></span><?php endif; ?></div>
                    <div class="ulif-dropdown-messages">
                        <?php if (!empty($topbar_notifications)): foreach ($topbar_notifications as $topbar_notification): ?>
                            <a href="<?=site_url('u/messages')?>" role="menuitem" class="ulif-dropdown-message">
                                <span><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'messages')); ?></span>
                                <div><strong><?=htmlspecialchars(localized_db_field($topbar_notification, 'libelle'), ENT_QUOTES, 'UTF-8')?></strong><small><?=!empty($topbar_notification->date_envoi) ? date('d/m/Y', strtotime($topbar_notification->date_envoi)) : 'ulif.app'?></small></div>
                            </a>
                        <?php endforeach; else: ?>
                            <div class="ulif-dropdown-empty"><?=htmlspecialchars(t('topbar_no_messages'), ENT_QUOTES, 'UTF-8')?></div>
                        <?php endif; ?>
                    </div>
                    <a href="<?=site_url('u/messages')?>" role="menuitem" class="ulif-dropdown-footer"><?=htmlspecialchars(t('topbar_view_all'), ENT_QUOTES, 'UTF-8')?> <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?></a>
                </div>
            </div>
            <div class="ulif-topbar-dropdown">
                <button type="button" class="ulif-profile-pill ulif-dropdown-toggle" aria-haspopup="true" aria-expanded="false" aria-controls="ulif-topbar-profile-menu">
                    <span class="ulif-avatar"><?php if ($topbar_profile_photo !== ''): ?><img src="<?=htmlspecialchars($topbar_profile_photo, ENT_QUOTES, 'UTF-8')?>" alt=""><?php else: ?><?=htmlspecialchars($topbar_initials, ENT_QUOTES, 'UTF-8')?><?php endif; ?></span>
                    <span class="ulif-profile-copy"><strong><?=htmlspecialchars(trim($topbar_first_name . ' ' . $topbar_last_name), ENT_QUOTES, 'UTF-8')?></strong><small><?=htmlspecialchars($topbar_profile_label, ENT_QUOTES, 'UTF-8')?></small></span>
                    <span class="ulif-profile-chevron"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?></span>
                </button>
                <div id="ulif-topbar-profile-menu" class="ulif-dropdown-menu ulif-profile-menu" role="menu" hidden>
                    <div class="ulif-dropdown-user"><span class="ulif-avatar"><?=htmlspecialchars($topbar_initials, ENT_QUOTES, 'UTF-8')?></span><div><strong><?=htmlspecialchars(trim($topbar_first_name . ' ' . $topbar_last_name), ENT_QUOTES, 'UTF-8')?></strong><small><?=htmlspecialchars($topbar_profile_label, ENT_QUOTES, 'UTF-8')?></small></div></div>
                    <a href="<?=site_url('u/settings')?>" role="menuitem"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'user')); ?><span><?=htmlspecialchars(t('profil'), ENT_QUOTES, 'UTF-8')?></span></a>
                    <a href="<?=site_url('u/settings')?>#account-settings" role="menuitem"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'settings')); ?><span><?=htmlspecialchars(t('settings_page_badge'), ENT_QUOTES, 'UTF-8')?></span></a>
                    <?php if (!empty($user->affiliated_code)): ?>
                        <a href="<?=site_url('u/affiliation')?>" role="menuitem"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'users-solid')); ?><span><?=htmlspecialchars(t('Mon Affiliation'), ENT_QUOTES, 'UTF-8')?></span></a>
                    <?php endif; ?>
                    <a href="<?=site_url('deconnexion')?>" role="menuitem" class="is-danger"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'logout')); ?><span><?=htmlspecialchars(t('Déconnexion'), ENT_QUOTES, 'UTF-8')?></span></a>
                </div>
            </div>
        </div>
    </header>
</div>

<script>
(function () {
    var dropdowns = document.querySelectorAll('.ulif-topbar-dropdown');
    function closeDropdown(dropdown) {
        var toggle = dropdown.querySelector('.ulif-dropdown-toggle');
        var menu = dropdown.querySelector('.ulif-dropdown-menu');
        if (!toggle || !menu) { return; }
        toggle.setAttribute('aria-expanded', 'false');
        menu.hidden = true;
        dropdown.classList.remove('is-open');
    }
    Array.prototype.forEach.call(dropdowns, function (dropdown) {
        var toggle = dropdown.querySelector('.ulif-dropdown-toggle');
        var menu = dropdown.querySelector('.ulif-dropdown-menu');
        if (!toggle || !menu) { return; }
        toggle.addEventListener('click', function (event) {
            event.stopPropagation();
            var willOpen = menu.hidden;
            Array.prototype.forEach.call(dropdowns, closeDropdown);
            if (willOpen) {
                menu.hidden = false;
                toggle.setAttribute('aria-expanded', 'true');
                dropdown.classList.add('is-open');
            }
        });
    });
    document.addEventListener('click', function (event) {
        Array.prototype.forEach.call(dropdowns, function (dropdown) {
            if (!dropdown.contains(event.target)) { closeDropdown(dropdown); }
        });
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') { Array.prototype.forEach.call(dropdowns, closeDropdown); }
    });
}());
</script>
<script src="<?=import_url('js/ulif-live-search.js')?>?v=20260731a" defer></script>
