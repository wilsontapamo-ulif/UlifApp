    <?php // Header mobile modulaire (profil admin) : affiché uniquement sur petit écran. ?>
    <!-- Habillage admin moderne (fonds / titres / boutons / forms) + tableaux. -->
    <link rel="stylesheet" href="<?= import_url('css/admin-ui.css'); ?>?v=20260720c">
    <link rel="stylesheet" href="<?= import_url('css/admin-tables.css'); ?>?v=20260720c">
    <script src="<?= import_url('js/admin_tables_enhance.js'); ?>?v=20260720a" defer></script>
    <?php $this->load->view('templates/partials/ulif_mobile_header', array('mobile_header_profile' => 'admin')); ?>

<div class="menu_droite d-none d-md-block col-sm-12 col-md-2" style="position: fixed; overflow-y: scroll; top: 0; bottom: 0;">
    <div class="mx-auto">
        <a href="<?=base_url()?>">
            <img src="<?=base_url().'importations/assets/img/logo.png'?>" class="logo_user_space" />
        </a>
    </div>

    <div id="menu_user">
        <li class="nav-item <?=($page == 'adashboard')?'active':''?>"><?=anchor('a/adashboard', '<i class="fa fa-home"></i> '.t('admin_menu_home'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'acategories')?'active':''?>"><?=anchor('a/acategories', '<i class="fa fa-list"></i> '.t('admin_menu_categories'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'atesti')?'active':''?>"><?=anchor('a/atesti', '<i class="fa fa-quote-left"></i> '.t('admin_menu_testimonials'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'apartner')?'active':''?>"><?=anchor('a/apartner', '<i class="fa fa-user"></i> '.t('admin_menu_partners'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=(in_array($page, array('acourses', 'product'), true))?'active':''?>"><?=anchor('a/acourses', '<i class="fa fa-graduation-cap"></i> '.t('cours'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'aeval')?'active':''?>"><?=anchor('a/aeval', '<i class="fa fa-bar-chart"></i> '.t('admin_menu_evaluations'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'agadgets')?'active':''?>"><?=anchor('a/agadgets', '<i class="fa fa-certificate"></i> '.t('admin_menu_gadgets'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'aseminars')?'active':''?>"><?=anchor('a/aseminars', '<i class="fa fa-calendar"></i> '.t('admin_menu_seminars'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'amessages')?'active':''?>"><?=anchor('a/amessages', '<i class="fa fa-envelope-o"></i> '.t('Messages'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'afaq')?'active':''?>"><?=anchor('a/afaq', '<i class="fa fa-question"></i> '.t('Faq'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'admin')?'active':''?>"><?=anchor('a/admin', '<i class="fa fa-user"></i> '.t('admin_menu_admin_info'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'alist')?'active':''?>"><?=anchor('a/alist', '<i class="fa fa-user"></i> '.t('admin_menu_all_users'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'apaiements')?'active':''?>"><?=anchor('a/apaiements', '<i class="fa fa-money"></i> '.t('Transactions'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'acitation')?'active':''?>"><?=anchor('a/acitation', '<i class="fa fa-quote-left"></i> '.t('Citations'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'comptable')?'active':''?>"><?=anchor('u/comptable', '<i class="fa fa-university"></i> '.t('comptable_menu_label'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'asetting')?'active':''?>"><?=anchor('a/asettings', '<i class="fa fa-cogs"></i> '.t('admin_menu_settings'), ['class'=> "nav-link"]);?></li>
        <li class="nav-item <?=($page == 'logout')?'active':''?>"><?=anchor('deconnexion', '<i class="fa fa-sign-out"></i> '.t('admin_menu_logout'), ['class'=> "fixed-bottom position-relative nav-link"]);?></li>
    </div>
</div>

<?php // Ancien menu FAB mobile retiré : remplacé par le bottom nav modulaire admin. ?>

<?php // Bottom menu mobile modulaire (profil admin). ?>
<?php $this->load->view('templates/partials/ulif_bottom_nav', array('bottom_nav_profile' => 'admin')); ?>
