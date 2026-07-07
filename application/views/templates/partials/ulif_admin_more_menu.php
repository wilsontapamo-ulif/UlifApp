<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Profil du menu hub à afficher (ex. admin).
$admin_more_menu_profile = isset($admin_more_menu_profile) ? $admin_more_menu_profile : 'admin';

// Charge la configuration des entrées du menu « + ».
$this->config->load('admin_more_menu', TRUE);
$admin_more_menu_profiles = $this->config->item('admin_more_menu_profiles', 'admin_more_menu');
$admin_more_menu_items = (isset($admin_more_menu_profiles[$admin_more_menu_profile]))
    ? $admin_more_menu_profiles[$admin_more_menu_profile]
    : array();
?>

<?php if (!empty($admin_more_menu_items)): ?>
<!-- Grille modulaire du menu hub « + » (profil : <?=$admin_more_menu_profile?>). -->
<div class="ulif_admin_more_grid">
    <?php foreach ($admin_more_menu_items as $admin_more_menu_item): ?>
        <?php
        // Style déconnexion distinct si type « logout ».
        $admin_more_menu_is_logout = (!empty($admin_more_menu_item['type']) && $admin_more_menu_item['type'] === 'logout');
        ?>
    <a href="<?=site_url($admin_more_menu_item['route'])?>"
        class="ulif_admin_more_item<?=$admin_more_menu_is_logout ? ' ulif_admin_more_item--logout' : ''?>">
        <span class="ulif_admin_more_icon_wrap">
            <i class="fa <?=$admin_more_menu_item['icon']?>" aria-hidden="true"></i>
        </span>
        <span class="ulif_admin_more_label"><?=t($admin_more_menu_item['label'])?></span>
    </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>
