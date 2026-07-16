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
            <a href="<?=site_url($bottom_nav_item['route'])?>"
                class="ulif_bottom_nav_item<?=$bottom_nav_is_active ? ' is-active' : ''?><?=$bottom_nav_is_hub ? ' ulif_bottom_nav_item--hub' : ''?>">
                <?php if ($bottom_nav_is_hub): ?>
                <!-- Bouton central « + » : style surélevé orange ULiF. -->
                <span class="ulif_bottom_nav_hub_btn">
                    <i class="fa <?=$bottom_nav_item['icon']?>" aria-hidden="true"></i>
                </span>
                <span class="ulif_bottom_nav_label">+</span>
                <?php else: ?>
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
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
</nav>
<?php endif; ?>
