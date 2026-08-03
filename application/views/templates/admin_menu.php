    <?php // Header mobile modulaire (profil admin) : affiché uniquement sur petit écran. ?>
    <!-- Habillage admin moderne (fonds / titres / boutons / forms) + tableaux. -->
    <link rel="stylesheet" href="<?= import_url('css/admin-ui.css'); ?>?v=20260728a">
    <link rel="stylesheet" href="<?= import_url('css/admin-tables.css'); ?>?v=20260722f">
    <script src="<?= import_url('js/admin_tables_enhance.js'); ?>?v=20260720a" defer></script>
    <script src="<?= import_url('js/admin_hub_sheet.js'); ?>?v=20260722e" defer></script>
    <script src="<?= import_url('js/admin_sidebar_toggle.js'); ?>?v=20260722f" defer></script>
    <?php $this->load->view('templates/partials/ulif_mobile_header', array('mobile_header_profile' => 'admin')); ?>

<?php
/* Menu latéral admin desktop : réductible (icônes seules) via flèche haut-droite. */
?>
<div class="menu_droite ulif-admin-sidebar d-none d-md-block col-sm-12 col-md-2"
    id="ulif_admin_sidebar"
    data-ulif-admin-sidebar>
    <div class="ulif-admin-sidebar__top">
        <div class="ulif-admin-sidebar__brand">
            <a href="<?=base_url()?>" title="ulif.app">
                <img src="<?=base_url().'importations/assets/img/logo.png'?>" class="logo_user_space" alt="ulif.app" />
            </a>
        </div>
        <button type="button"
            class="ulif-admin-sidebar__toggle"
            data-ulif-admin-sidebar-toggle
            aria-expanded="true"
            aria-controls="menu_user"
            title="Réduire le menu"
            aria-label="Réduire le menu">
            <i class="fa fa-angle-left" aria-hidden="true"></i>
        </button>
    </div>

    <div id="menu_user">
        <li class="nav-item <?=($page == 'adashboard')?'active':''?>"><?=anchor('a/adashboard', '<i class="fa fa-home" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('admin_menu_home').'</span>', ['class'=> 'nav-link', 'title' => t('admin_menu_home')]);?></li>
        <li class="nav-item <?=($page == 'acategories')?'active':''?>"><?=anchor('a/acategories', '<i class="fa fa-list" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('admin_menu_categories').'</span>', ['class'=> 'nav-link', 'title' => t('admin_menu_categories')]);?></li>
        <li class="nav-item <?=($page == 'atesti')?'active':''?>"><?=anchor('a/atesti', '<i class="fa fa-quote-left" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('admin_menu_testimonials').'</span>', ['class'=> 'nav-link', 'title' => t('admin_menu_testimonials')]);?></li>
        <li class="nav-item <?=($page == 'apartner')?'active':''?>"><?=anchor('a/apartner', '<i class="fa fa-user" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('admin_menu_partners').'</span>', ['class'=> 'nav-link', 'title' => t('admin_menu_partners')]);?></li>
        <li class="nav-item <?=(in_array($page, array('acourses', 'product'), true))?'active':''?>"><?=anchor('a/acourses', '<i class="fa fa-graduation-cap" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('cours').'</span>', ['class'=> 'nav-link', 'title' => t('cours')]);?></li>
        <li class="nav-item <?=($page == 'aeval')?'active':''?>"><?=anchor('a/aeval', '<i class="fa fa-bar-chart" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('admin_menu_evaluations').'</span>', ['class'=> 'nav-link', 'title' => t('admin_menu_evaluations')]);?></li>
        <li class="nav-item <?=($page == 'agadgets')?'active':''?>"><?=anchor('a/agadgets', '<i class="fa fa-certificate" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('admin_menu_gadgets').'</span>', ['class'=> 'nav-link', 'title' => t('admin_menu_gadgets')]);?></li>
        <li class="nav-item <?=($page == 'aseminars')?'active':''?>"><?=anchor('a/aseminars', '<i class="fa fa-calendar" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('admin_menu_seminars').'</span>', ['class'=> 'nav-link', 'title' => t('admin_menu_seminars')]);?></li>
        <li class="nav-item <?=($page == 'amessages')?'active':''?>"><?=anchor('a/amessages', '<i class="fa fa-envelope-o" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('Messages').'</span>', ['class'=> 'nav-link', 'title' => t('Messages')]);?></li>
        <li class="nav-item <?=($page == 'afaq')?'active':''?>"><?=anchor('a/afaq', '<i class="fa fa-question" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('Faq').'</span>', ['class'=> 'nav-link', 'title' => t('Faq')]);?></li>
        <li class="nav-item <?=($page == 'admin')?'active':''?>"><?=anchor('a/admin', '<i class="fa fa-user" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('admin_menu_admin_info').'</span>', ['class'=> 'nav-link', 'title' => t('admin_menu_admin_info')]);?></li>
        <li class="nav-item <?=($page == 'alist')?'active':''?>"><?=anchor('a/alist', '<i class="fa fa-user" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('admin_menu_all_users').'</span>', ['class'=> 'nav-link', 'title' => t('admin_menu_all_users')]);?></li>
        <li class="nav-item <?=($page == 'apaiements')?'active':''?>"><?=anchor('a/apaiements', '<i class="fa fa-money" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('Transactions').'</span>', ['class'=> 'nav-link', 'title' => t('Transactions')]);?></li>
        <li class="nav-item <?=($page == 'acitation')?'active':''?>"><?=anchor('a/acitation', '<i class="fa fa-quote-left" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('Citations').'</span>', ['class'=> 'nav-link', 'title' => t('Citations')]);?></li>
        <li class="nav-item <?=($page == 'comptable')?'active':''?>"><?=anchor('u/comptable', '<i class="fa fa-university" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('comptable_menu_label').'</span>', ['class'=> 'nav-link', 'title' => t('comptable_menu_label')]);?></li>
        <li class="nav-item <?=($page == 'asetting')?'active':''?>"><?=anchor('a/asettings', '<i class="fa fa-cogs" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('admin_menu_settings').'</span>', ['class'=> 'nav-link', 'title' => t('admin_menu_settings')]);?></li>
        <li class="nav-item <?=($page == 'logout')?'active':''?>"><?=anchor('deconnexion', '<i class="fa fa-sign-out" aria-hidden="true"></i><span class="ulif-admin-menu__label">'.t('admin_menu_logout').'</span>', ['class'=> 'fixed-bottom position-relative nav-link', 'title' => t('admin_menu_logout')]);?></li>
    </div>
</div>

<?php // Ancien menu FAB mobile retiré : remplacé par le bottom nav modulaire admin. ?>

<?php // Bottom menu mobile modulaire (profil admin). ?>
<?php $this->load->view('templates/partials/ulif_bottom_nav', array('bottom_nav_profile' => 'admin')); ?>