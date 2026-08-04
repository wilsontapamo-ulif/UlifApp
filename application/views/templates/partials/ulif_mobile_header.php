<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$mobile_header_profile = isset($mobile_header_profile) ? $mobile_header_profile : 'user';
$this->config->load('mobile_header', TRUE);
$mobile_header_profiles = $this->config->item('mobile_header_profiles', 'mobile_header');
$mobile_header_pages = isset($mobile_header_profiles[$mobile_header_profile]) ? $mobile_header_profiles[$mobile_header_profile] : array();
$mobile_header_current_page = isset($page) ? $page : '';
$lg = $this->config->item('language_abbr');
$mobile_header_unread = isset($unread_messages_count) ? (int) $unread_messages_count : 0;
$mobile_header_notifications = isset($header_notifications) && is_array($header_notifications) ? $header_notifications : array();

$mobile_header_actions_config = $this->config->item('mobile_header_actions', 'mobile_header');
$mobile_header_actions = isset($mobile_header_actions_config[$mobile_header_profile]) ? $mobile_header_actions_config[$mobile_header_profile] : array();
$mobile_header_messages_routes = $this->config->item('mobile_header_messages_routes', 'mobile_header');
$mobile_header_messages_route = isset($mobile_header_messages_routes[$mobile_header_profile]) ? $mobile_header_messages_routes[$mobile_header_profile] : 'u/messages';
$mobile_header_options_config = $this->config->item('mobile_header_options', 'mobile_header');
$mobile_header_options = isset($mobile_header_options_config[$mobile_header_profile])
    ? $mobile_header_options_config[$mobile_header_profile]
    : array('show_logo' => TRUE, 'show_arc' => TRUE, 'modifier' => '');
$mobile_header_show_logo = !empty($mobile_header_options['show_logo']);
$mobile_header_show_arc = !empty($mobile_header_options['show_arc']);
$mobile_header_modifier = isset($mobile_header_options['modifier']) ? trim($mobile_header_options['modifier']) : '';

$mobile_header_title_key = isset($mobile_header_pages[$mobile_header_current_page]['label'])
    ? $mobile_header_pages[$mobile_header_current_page]['label']
    : '';
$mobile_header_title_full = $mobile_header_title_key !== '' ? t($mobile_header_title_key) : ucfirst($mobile_header_current_page);
$mobile_header_title_part1 = '';
$mobile_header_title_part2 = $mobile_header_title_full;
$mobile_header_title_space = strpos($mobile_header_title_full, ' ');
if ($mobile_header_title_space !== false) {
    $mobile_header_title_part1 = substr($mobile_header_title_full, 0, $mobile_header_title_space);
    $mobile_header_title_part2 = substr($mobile_header_title_full, $mobile_header_title_space + 1);
}
?>

<?php if (!empty($mobile_header_profile)): ?>
<?php if ($mobile_header_profile === 'user'): ?>
<header class="ulif_mobile_header_bar ulif_mobile_header_bar--user" role="banner" aria-label="<?=htmlspecialchars($mobile_header_title_full, ENT_QUOTES, 'UTF-8')?>">
<?php else: ?>
<header class="ulif_mobile_header d-md-none<?=($mobile_header_modifier !== '') ? ' '.htmlspecialchars($mobile_header_modifier, ENT_QUOTES, 'UTF-8') : ''?>" role="banner" aria-label="<?=htmlspecialchars($mobile_header_title_full, ENT_QUOTES, 'UTF-8')?>">
    <?php if ($mobile_header_show_arc): ?><div class="ulif_mobile_header_arc" aria-hidden="true"></div><?php endif; ?>
    <div class="ulif_mobile_header_bar">
<?php endif; ?>
        <div class="ulif_mobile_header_brand">
            <?php if ($mobile_header_show_logo): ?>
            <a href="<?=base_url().$lg.'/'?>" class="ulif_mobile_header_logo_link"><img src="<?=base_url().'importations/assets/img/logo.png'?>" alt="ulif.app" class="ulif_mobile_header_logo"></a>
            <?php endif; ?>
            <p class="ulif_mobile_header_title"><span class="ulif_mobile_header_title_line"><?php if ($mobile_header_title_part1 !== ''): ?><span class="ulif_mobile_header_title_part1"><?=htmlspecialchars($mobile_header_title_part1, ENT_QUOTES, 'UTF-8')?></span><?php endif; ?><?php if ($mobile_header_title_part2 !== ''): ?><span class="ulif_mobile_header_title_part2"><?=($mobile_header_title_part1 !== '' ? ' ' : '')?><?=htmlspecialchars($mobile_header_title_part2, ENT_QUOTES, 'UTF-8')?></span><?php endif; ?></span></p>
        </div>

        <div class="ulif_mobile_header_actions">
            <?php if ($mobile_header_profile === 'user'): ?>
            <div class="ulif_mobile_header_dropdown">
                <button type="button" class="ulif_mobile_header_action ulif_mobile_header_icon_link ulif_mobile_header_dropdown_toggle" aria-label="<?=htmlspecialchars(t('topbar_notifications'), ENT_QUOTES, 'UTF-8')?>" aria-haspopup="true" aria-expanded="false" aria-controls="mobile-notifications-menu">
                    <span class="ulif_mobile_header_icon_wrap"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'bell-solid')); ?><?php if ($mobile_header_unread > 0): ?><span class="ulif_mobile_header_badge"><?=$mobile_header_unread?></span><?php endif; ?></span>
                </button>
                <div id="mobile-notifications-menu" class="ulif_mobile_header_dropdown_menu ulif_mobile_notifications_menu" role="menu" hidden>
                    <div class="ulif_mobile_dropdown_title"><div><small><?=htmlspecialchars(t('topbar_notifications'), ENT_QUOTES, 'UTF-8')?></small><strong><?=htmlspecialchars(t('topbar_latest_messages'), ENT_QUOTES, 'UTF-8')?></strong></div><?php if ($mobile_header_unread > 0): ?><span><?=$mobile_header_unread?> <?=htmlspecialchars($mobile_header_unread > 1 ? t('topbar_unread_plural') : t('topbar_unread_singular'), ENT_QUOTES, 'UTF-8')?></span><?php endif; ?></div>
                    <div class="ulif_mobile_notification_list">
                        <?php if (!empty($mobile_header_notifications)): foreach ($mobile_header_notifications as $mobile_notification): ?>
                        <a href="<?=site_url($mobile_header_messages_route)?>" role="menuitem" class="ulif_mobile_notification_item">
                            <span><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'messages-solid')); ?></span>
                            <div><strong><?=htmlspecialchars(localized_db_field($mobile_notification, 'libelle'), ENT_QUOTES, 'UTF-8')?></strong><small><?=!empty($mobile_notification->date_envoi) ? date('d/m/Y', strtotime($mobile_notification->date_envoi)) : 'ulif.app'?></small></div>
                        </a>
                        <?php endforeach; else: ?>
                        <p class="ulif_mobile_notification_empty"><?=htmlspecialchars(t('topbar_no_messages'), ENT_QUOTES, 'UTF-8')?></p>
                        <?php endif; ?>
                    </div>
                    <a href="<?=site_url($mobile_header_messages_route)?>" role="menuitem" class="ulif_mobile_dropdown_all"><?=htmlspecialchars(t('topbar_view_all'), ENT_QUOTES, 'UTF-8')?> <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?></a>
                </div>
            </div>
            <?php else: ?>
            <a href="<?=site_url($mobile_header_messages_route)?>" class="ulif_mobile_header_action ulif_mobile_header_icon_link" aria-label="<?=t('Messages')?>"><span class="ulif_mobile_header_icon_wrap"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'bell-solid')); ?><?php if ($mobile_header_unread > 0): ?><span class="ulif_mobile_header_badge"><?=$mobile_header_unread?></span><?php endif; ?></span></a>
            <?php endif; ?>

            <?php foreach ($mobile_header_actions as $mobile_header_action_item): ?>
                <?php $mobile_header_action_is_active = ($mobile_header_current_page === $mobile_header_action_item['page']); ?>
                <?php if ($mobile_header_profile === 'user' && $mobile_header_action_item['route'] === 'u/settings'): ?>
                <div class="ulif_mobile_header_dropdown">
                    <button type="button" class="ulif_mobile_header_action ulif_mobile_header_icon_link ulif_mobile_header_dropdown_toggle<?=$mobile_header_action_is_active ? ' is-active' : ''?>" aria-label="<?=htmlspecialchars(t('profil'), ENT_QUOTES, 'UTF-8')?>" aria-haspopup="true" aria-expanded="false" aria-controls="mobile-profile-menu"><span class="ulif_mobile_header_icon_wrap"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'user-solid')); ?></span></button>
                    <div id="mobile-profile-menu" class="ulif_mobile_header_dropdown_menu ulif_mobile_profile_menu" role="menu" hidden>
                        <a href="<?=site_url('u/settings')?>" role="menuitem"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'user-solid')); ?><span><?=htmlspecialchars(t('profil'), ENT_QUOTES, 'UTF-8')?></span></a>
                        <a href="<?=site_url('u/settings')?>#account-settings" role="menuitem"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'settings')); ?><span><?=htmlspecialchars(t('settings_page_badge'), ENT_QUOTES, 'UTF-8')?></span></a>
                        <?php if (isset($user) && !empty($user->affiliated_code)): ?>
                        <a href="<?=site_url('u/affiliation')?>" role="menuitem"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'users-solid')); ?><span><?=htmlspecialchars(t('Mon Affiliation'), ENT_QUOTES, 'UTF-8')?></span></a>
                        <?php endif; ?>
                        <a href="<?=site_url('deconnexion')?>" role="menuitem" class="is-danger"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'logout')); ?><span><?=htmlspecialchars(t('Déconnexion'), ENT_QUOTES, 'UTF-8')?></span></a>
                    </div>
                </div>
                <?php else: ?>
                <a href="<?=site_url($mobile_header_action_item['route'])?>" class="ulif_mobile_header_action ulif_mobile_header_icon_link<?=$mobile_header_action_is_active ? ' is-active' : ''?>" aria-label="<?=t($mobile_header_action_item['label'])?>"><span class="ulif_mobile_header_icon_wrap"><?php if (!empty($mobile_header_action_item['icon_svg'])): ?><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => $mobile_header_action_item['icon_svg'])); ?><?php else: ?><i class="fa <?=$mobile_header_action_item['icon']?>" aria-hidden="true"></i><?php endif; ?></span></a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
<?php if ($mobile_header_profile !== 'user'): ?>
    </div>
<?php endif; ?>
</header>

<?php if ($mobile_header_profile === 'user'): ?>
<script>
(function () {
    var dropdowns = document.querySelectorAll('.ulif_mobile_header_dropdown');
    function closeMenu(dropdown) {
        var toggle = dropdown.querySelector('.ulif_mobile_header_dropdown_toggle');
        var menu = dropdown.querySelector('.ulif_mobile_header_dropdown_menu');
        if (!toggle || !menu) { return; }
        toggle.setAttribute('aria-expanded', 'false');
        menu.hidden = true;
        dropdown.classList.remove('is-open');
    }
    Array.prototype.forEach.call(dropdowns, function (dropdown) {
        var toggle = dropdown.querySelector('.ulif_mobile_header_dropdown_toggle');
        var menu = dropdown.querySelector('.ulif_mobile_header_dropdown_menu');
        if (!toggle || !menu) { return; }
        toggle.addEventListener('click', function (event) {
            event.stopPropagation();
            var willOpen = menu.hidden;
            Array.prototype.forEach.call(dropdowns, closeMenu);
            if (willOpen) {
                menu.hidden = false;
                toggle.setAttribute('aria-expanded', 'true');
                dropdown.classList.add('is-open');
            }
        });
    });
    document.addEventListener('click', function (event) {
        Array.prototype.forEach.call(dropdowns, function (dropdown) {
            if (!dropdown.contains(event.target)) { closeMenu(dropdown); }
        });
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') { Array.prototype.forEach.call(dropdowns, closeMenu); }
    });
}());
</script>
<?php endif; ?>
<?php endif; ?>
