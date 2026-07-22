<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Profil du menu bottom à afficher (ex. user, admin).
$bottom_nav_profile = isset($bottom_nav_profile) ? $bottom_nav_profile : 'user';

$this->config->load('bottom_nav', TRUE);
$bottom_nav_profiles = $this->config->item('bottom_nav_profiles', 'bottom_nav');
$bottom_nav_items = (isset($bottom_nav_profiles[$bottom_nav_profile]))
    ? $bottom_nav_profiles[$bottom_nav_profile]
    : array();

$bottom_nav_current_page = isset($page) ? $page : '';
$bottom_nav_page_aliases = $this->config->item('bottom_nav_page_aliases', 'bottom_nav');
if (isset($bottom_nav_page_aliases[$bottom_nav_profile][$bottom_nav_current_page])) {
    $bottom_nav_current_page = $bottom_nav_page_aliases[$bottom_nav_profile][$bottom_nav_current_page];
}
$bottom_nav_unread = isset($unread_messages_count) ? (int) $unread_messages_count : 0;

// Libellé aria-label selon le profil (accessibilité).
$bottom_nav_aria_labels = $this->config->item('bottom_nav_aria_labels', 'bottom_nav');
$bottom_nav_aria_label = (isset($bottom_nav_aria_labels[$bottom_nav_profile]))
    ? $bottom_nav_aria_labels[$bottom_nav_profile]
    : 'Navigation';

// Entrées du hub « + » admin (panneau notification, sans page amore).
$ulif_admin_hub_items = array();
if ($bottom_nav_profile === 'admin') {
    $this->config->load('admin_more_menu', TRUE);
    $ulif_admin_more_profiles = $this->config->item('admin_more_menu_profiles', 'admin_more_menu');
    $ulif_admin_hub_items = (isset($ulif_admin_more_profiles['admin']) && is_array($ulif_admin_more_profiles['admin']))
        ? $ulif_admin_more_profiles['admin']
        : array();
}
?>

<?php if (!empty($bottom_nav_items)): ?>
<!-- Menu bottom mobile modulaire (profil : <?=$bottom_nav_profile?>). -->
<nav class="ulif_bottom_nav ulif_bottom_nav--<?=htmlspecialchars($bottom_nav_profile, ENT_QUOTES, 'UTF-8')?> d-md-none" aria-label="<?=htmlspecialchars($bottom_nav_aria_label, ENT_QUOTES, 'UTF-8')?>">
    <div class="ulif_bottom_nav_track">
        <?php foreach ($bottom_nav_items as $bottom_nav_item): ?>
            <?php
            $bottom_nav_is_active = ($bottom_nav_current_page === $bottom_nav_item['page']);
            $bottom_nav_show_badge = (
                !empty($bottom_nav_item['badge'])
                && $bottom_nav_item['badge'] === 'messages'
                && $bottom_nav_unread > 0
            );
            // Type hub : bouton central « + » surélevé (profil admin).
            $bottom_nav_is_hub = (!empty($bottom_nav_item['type']) && $bottom_nav_item['type'] === 'hub');
            ?>
            <?php if ($bottom_nav_is_hub): ?>
            <!-- Hub « + » : ouvre un panneau toast (pas de navigation vers amore). -->
            <button type="button"
                class="ulif_bottom_nav_item ulif_bottom_nav_item--hub<?=$bottom_nav_is_active ? ' is-active' : ''?>"
                data-ulif-admin-hub-trigger
                aria-expanded="false"
                aria-controls="ulif_admin_hub_sheet"
                aria-label="<?=htmlspecialchars(t($bottom_nav_item['label']), ENT_QUOTES, 'UTF-8')?>">
                <span class="ulif_bottom_nav_hub_btn">
                    <i class="fa <?=$bottom_nav_item['icon']?>" aria-hidden="true"></i>
                </span>
                <span class="ulif_bottom_nav_label">+</span>
            </button>
            <?php else: ?>
            <a href="<?=site_url($bottom_nav_item['route'])?>"
                class="ulif_bottom_nav_item<?=$bottom_nav_is_active ? ' is-active' : ''?>">
                <span class="ulif_bottom_nav_icon_wrap">
                    <?php if (!empty($bottom_nav_item['icon_svg'])): ?>
                        <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => $bottom_nav_item['icon_svg'])); ?>
                    <?php else: ?>
                        <i class="fa <?=$bottom_nav_item['icon']?>" aria-hidden="true"></i>
                    <?php endif; ?>
                    <?php if ($bottom_nav_show_badge): ?>
                    <span class="ulif_bottom_nav_badge"><?=$bottom_nav_unread?></span>
                    <?php endif; ?>
                </span>
                <span class="ulif_bottom_nav_label"><?=t($bottom_nav_item['label'])?></span>
            </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</nav>

<?php if ($bottom_nav_profile === 'admin' && !empty($ulif_admin_hub_items)): ?>
<!-- Panneau hub admin : style notification, bordure animée, auto-fermeture. -->
<div id="ulif_admin_hub_sheet"
    class="ulif_admin_hub_sheet"
    hidden
    aria-hidden="true"
    role="dialog"
    aria-label="<?=htmlspecialchars(t('admin_menu_more_title'), ENT_QUOTES, 'UTF-8')?>">
    <div class="ulif_admin_hub_sheet__inner">
        <div class="ulif_admin_hub_sheet__head">
            <span class="ulif_admin_hub_sheet__icon"><i class="fa fa-th-large" aria-hidden="true"></i></span>
            <div class="ulif_admin_hub_sheet__titles">
                <strong><?=t('admin_menu_more_title')?></strong>
                <span><?=t('admin_menu_more')?></span>
            </div>
        </div>
        <div class="ulif_admin_hub_sheet__grid">
            <?php foreach ($ulif_admin_hub_items as $ulif_hub_item): ?>
                <?php $ulif_hub_is_logout = (!empty($ulif_hub_item['type']) && $ulif_hub_item['type'] === 'logout'); ?>
                <a href="<?=site_url($ulif_hub_item['route'])?>"
                    class="ulif_admin_hub_sheet__link<?=$ulif_hub_is_logout ? ' ulif_admin_hub_sheet__link--logout' : ''?>">
                    <i class="fa <?=htmlspecialchars($ulif_hub_item['icon'], ENT_QUOTES, 'UTF-8')?>" aria-hidden="true"></i>
                    <span><?=t($ulif_hub_item['label'])?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <!-- Barre bas = même comportement que les notifications toast. -->
        <div class="ulif_admin_hub_sheet__progress" aria-hidden="true"></div>
    </div>
    <!-- Bordure orange du formulaire qui se consomme autour (style notification). -->
    <svg class="ulif_admin_hub_sheet__trace" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
        <rect x="1" y="1" width="98" height="98" rx="5" ry="5" pathLength="100"></rect>
    </svg>
</div>
<?php endif; ?>
<?php endif; ?>
