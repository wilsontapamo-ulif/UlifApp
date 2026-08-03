<?php
$lg = $this->config->item('language_abbr');
$ulif_target_lang = ($lg === 'en') ? 'fr' : 'en';
$ulif_is_logged_in = isset($_SESSION['id_user']);
$ulif_user_name = $ulif_is_logged_in
    ? trim((isset($_SESSION['prenom']) ? $_SESSION['prenom'] : '') . ' ' . (isset($_SESSION['nom']) ? $_SESSION['nom'] : ''))
    : 'ulif.app';
$ulif_user_email = ($ulif_is_logged_in && !empty($_SESSION['email'])) ? $_SESSION['email'] : '';
$ulif_user_href = $ulif_is_logged_in ? base_url() . $lg . '/myspace/' : base_url() . $lg . '/connexion/';
$ulif_logout_href = base_url() . $lg . '/deconnexion/';
$ulif_has_affiliate_code = false;
if ($ulif_is_logged_in) {
    $ulif_current_user = $this->admin_model->get_user((int) $_SESSION['id_user']);
    $ulif_has_affiliate_code = $ulif_current_user
        && trim((string) $ulif_current_user->affiliated_code) !== '';
}
$ulif_affiliation_href = base_url() . $lg . '/u/affiliation/';

$ulif_nav_items = [
    ['title' => 'home', 'href' => base_url() . $lg, 'active' => ($title == 'home'), 'icon' => 'fa-home'],
    ['title' => 'about', 'href' => base_url() . $lg . '/about/', 'active' => ($title == 'about'), 'icon' => 'fa-info-circle'],
    ['title' => 'categories', 'href' => base_url() . $lg . '/category/', 'active' => ($title == 'category'), 'icon' => 'fa-th-large'],
    ['title' => 'contact_us', 'label' => 'Contact', 'href' => base_url() . $lg . '/contact/', 'active' => ($title == 'contact'), 'icon' => 'fa-envelope-o'],
];
?>
<div class="menu_principal">
    <nav class="navbar fixed-top navbar-expand-lg navbar-custom ulif-navbar-at-top">
        <span class="navbar-brand">
            <a href="<?= base_url() . $lg . '/' ?>">
                <img src="<?= base_url() . 'importations/assets/img/logo.png' ?>" class="logo_menu" alt="ulif.app" />
            </a>
        </span>

        <div class="mobile_header_actions">
            <button type="button"
                class="ulif_mobile_menu_btn mobile_header_icon_link"
                id="ulif_mobile_menu_btn"
                aria-controls="ulif_mobile_drawer"
                aria-expanded="false"
                aria-label="Menu">
                <i class="fa fa-bars" aria-hidden="true"></i>
            </button>
        </div>

        <div class="navbar-collapse collapse" id="navbar5">
            <ul class="navbar-nav align-items-center" id="liste_item">
                <?php foreach ($ulif_nav_items as $ulif_nav_item): ?>
                <li class="nav-item <?= !empty($ulif_nav_item['active']) ? 'active' : '' ?>">
                    <a class="nav-link<?= ($ulif_nav_item['title'] === 'about') ? ' text-nowrap' : '' ?>"
                        href="<?= htmlspecialchars($ulif_nav_item['href'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= !empty($ulif_nav_item['label']) ? $ulif_nav_item['label'] : t($ulif_nav_item['title']) ?>
                        <?php if (!empty($ulif_nav_item['active']) && $ulif_nav_item['title'] === 'home'): ?>
                        <span class="sr-only">(current)</span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="desktop_header_actions">
            <?php if ($ulif_is_logged_in): ?>
            <a href="<?= base_url() . $lg . '/myspace/' ?>" class="btn btn- btn_connexion">
                <i class="fa fa-user-circle-o" aria-hidden="true"></i> <?= t('my_space') ?>
            </a>
                <?php if ($ulif_has_affiliate_code): ?>
                <a href="<?= htmlspecialchars($ulif_affiliation_href, ENT_QUOTES, 'UTF-8') ?>" class="btn btn- btn_connexion">
                    <i class="fa fa-users" aria-hidden="true"></i> <?= t('Mon Affiliation') ?>
                </a>
                <?php endif; ?>
            <?php else: ?>
            <a href="<?= base_url() . $lg . '/connexion/' ?>" class="btn btn- btn_connexion">
                <i class="fa fa-user" aria-hidden="true"></i> <?= t('login') ?>
            </a>
            <?php endif; ?>

            <a class="ulif_lang_toggle <?= ($lg === 'en') ? 'is-en' : 'is-fr' ?>"
                href="<?= base_url() . $lg . '/change_language/' . $ulif_target_lang ?>">
                <span class="ulif_lang_toggle_track">
                    <span class="ulif_lang_toggle_thumb" aria-hidden="true"></span>
                    <span class="ulif_lang_toggle_label ulif_lang_toggle_label-fr">FR</span>
                    <span class="ulif_lang_toggle_label ulif_lang_toggle_label-en">EN</span>
                </span>
            </a>
        </div>
    </nav>

    <div class="ulif_header_flow_spacer" aria-hidden="true"></div>

    <!-- Drawer mobile — navigation latérale -->
    <div class="ulif_mobile_drawer" id="ulif_mobile_drawer" aria-hidden="true">
        <button type="button" class="ulif_mobile_drawer__backdrop" aria-label="Fermer le menu" tabindex="-1"></button>
        <aside class="ulif_mobile_drawer__panel" role="dialog" aria-modal="true" aria-labelledby="ulif_mobile_drawer_title">
            <div class="ulif_mobile_drawer__glow" aria-hidden="true"></div>
            <div class="ulif_mobile_drawer__header">
                <a href="<?= htmlspecialchars($ulif_user_href, ENT_QUOTES, 'UTF-8') ?>" class="ulif_mobile_drawer__profile">
                    <span class="ulif_mobile_drawer__avatar ulif_mobile_drawer__avatar--colorful">
                        <i class="fa <?= $ulif_is_logged_in ? 'fa-user-circle' : 'fa-user' ?>" aria-hidden="true"></i>
                    </span>
                    <span class="ulif_mobile_drawer__profile_text">
                        <span id="ulif_mobile_drawer_title" class="ulif_mobile_drawer__name"><?= htmlspecialchars($ulif_user_name, ENT_QUOTES, 'UTF-8') ?></span>
                        <?php if ($ulif_user_email !== ''): ?>
                        <span class="ulif_mobile_drawer__email"><?= htmlspecialchars($ulif_user_email, ENT_QUOTES, 'UTF-8') ?></span>
                        <?php else: ?>
                        <span class="ulif_mobile_drawer__email"><?= t('hero_subtitle') ?></span>
                        <?php endif; ?>
                    </span>
                </a>
                <button type="button" class="ulif_mobile_drawer__close" aria-label="Fermer le menu">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </button>
            </div>

            <nav class="ulif_mobile_drawer__nav" aria-label="Navigation principale">
                <?php foreach ($ulif_nav_items as $ulif_nav_item): ?>
                <a href="<?= htmlspecialchars($ulif_nav_item['href'], ENT_QUOTES, 'UTF-8') ?>"
                    class="ulif_mobile_drawer__link<?= !empty($ulif_nav_item['active']) ? ' is-active' : '' ?>">
                    <span class="ulif_mobile_drawer__link_icon">
                        <i class="fa <?= htmlspecialchars($ulif_nav_item['icon'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
                    </span>
                    <span class="ulif_mobile_drawer__link_label">
                        <?= !empty($ulif_nav_item['label']) ? $ulif_nav_item['label'] : t($ulif_nav_item['title']) ?>
                    </span>
                    <?php if (!empty($ulif_nav_item['active'])): ?>
                    <span class="ulif_mobile_drawer__link_badge" aria-hidden="true"></span>
                    <?php endif; ?>
                </a>
                <?php endforeach; ?>
            </nav>

            <div class="ulif_mobile_drawer__utilities">
                <div class="ulif_mobile_drawer__utility_row">
                    <span class="ulif_mobile_drawer__utility_label">
                        <i class="fa fa-globe" aria-hidden="true"></i>
                        <?= t('menu_language') ?>
                    </span>
                    <a class="ulif_lang_toggle ulif_mobile_drawer__lang_toggle <?= ($lg === 'en') ? 'is-en' : 'is-fr' ?>"
                        href="<?= base_url() . $lg . '/change_language/' . $ulif_target_lang ?>">
                        <span class="ulif_lang_toggle_track">
                            <span class="ulif_lang_toggle_thumb" aria-hidden="true"></span>
                            <span class="ulif_lang_toggle_label ulif_lang_toggle_label-fr">FR</span>
                            <span class="ulif_lang_toggle_label ulif_lang_toggle_label-en">EN</span>
                        </span>
                    </a>
                </div>
                <?php if ($ulif_is_logged_in): ?>
                <a href="<?= htmlspecialchars($ulif_logout_href, ENT_QUOTES, 'UTF-8') ?>" class="ulif_mobile_drawer__utility_link ulif_mobile_drawer__utility_link--logout">
                    <span class="ulif_mobile_drawer__link_icon">
                        <i class="fa fa-sign-out" aria-hidden="true"></i>
                    </span>
                    <span class="ulif_mobile_drawer__link_label"><?= t('Déconnexion') ?></span>
                </a>
                <?php endif; ?>
            </div>

            <div class="ulif_mobile_drawer__footer<?= ($ulif_is_logged_in && !$ulif_has_affiliate_code) ? ' ulif_mobile_drawer__footer--single' : '' ?>">
                <?php if ($ulif_is_logged_in): ?>
                    <a href="<?= htmlspecialchars($ulif_user_href, ENT_QUOTES, 'UTF-8') ?>" class="ulif_mobile_drawer__btn ulif_mobile_drawer__btn--primary">
                        <i class="fa fa-user-circle-o" aria-hidden="true"></i>
                        <span><?= t('my_space') ?></span>
                    </a>
                    <?php if ($ulif_has_affiliate_code): ?>
                    <a href="<?= htmlspecialchars($ulif_affiliation_href, ENT_QUOTES, 'UTF-8') ?>" class="ulif_mobile_drawer__btn ulif_mobile_drawer__btn--secondary">
                        <i class="fa fa-users" aria-hidden="true"></i>
                        <span><?= t('Mon Affiliation') ?></span>
                    </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?= htmlspecialchars($ulif_user_href, ENT_QUOTES, 'UTF-8') ?>" class="ulif_mobile_drawer__btn ulif_mobile_drawer__btn--primary">
                        <i class="fa fa-user" aria-hidden="true"></i>
                        <span><?= t('login') ?></span>
                    </a>
                    <a href="<?= base_url() . $lg . '/inscription/' ?>" class="ulif_mobile_drawer__btn ulif_mobile_drawer__btn--secondary">
                        <i class="fa fa-user-plus" aria-hidden="true"></i>
                        <span><?= t('subscribe') ?></span>
                    </a>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</div>
