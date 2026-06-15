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
        <li class="nav-item <?=($page == 'acourses')?'active':''?>"><?=anchor('a/acourses', '<i class="fa fa-graduation-cap"></i> '.t('cours'), ['class'=> "nav-link"]);?></li>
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

<div class="dropdown show d-sm-block d-md-none" style="position: relative">
    <a style="border-radius: 50%; height: 50px; width: 50px; position: fixed; top: 80%;" class="menu_droite btn btn-secondary" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span class="navbar-toggler-icon btn_menu" role="button" ><i class="fa fa-bars" aria-hidden="true"></i></span>
    </a>

    <div class="dropdown-menu">
        <?=anchor('a/adashboard', '<i class="fa fa-home"></i> '.t('admin_menu_home'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/acategories', '<i class="fa fa-list"></i> '.t('admin_menu_categories'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/atesti', '<i class="fa fa-quote-left"></i> '.t('admin_menu_testimonials'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/apartner', '<i class="fa fa-user"></i> '.t('admin_menu_partners'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/acourses', '<i class="fa fa-graduation-cap"></i> '.t('cours'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/aeval', '<i class="fa fa-bar-chart"></i> '.t('admin_menu_evaluations'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/agadgets', '<i class="fa fa-certificate"></i> '.t('admin_menu_gadgets'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/aseminars', '<i class="fa fa-calendar"></i> '.t('admin_menu_seminars'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/amessages', '<i class="fa fa-envelope-o"></i> '.t('Messages'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/afaq', '<i class="fa fa-question"></i> '.t('Faq'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/admin', '<i class="fa fa-user"></i> '.t('admin_menu_admin_info'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/alist', '<i class="fa fa-user"></i> '.t('admin_menu_all_users'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/apaiements', '<i class="fa fa-money"></i> '.t('Transactions'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/acitation', '<i class="fa fa-quote-left"></i> '.t('Citations'), ['class'=> "dropdown-item"]);?>
        <?=anchor('u/comptable', '<i class="fa fa-university"></i> '.t('comptable_menu_label'), ['class'=> "dropdown-item"]);?>
        <?=anchor('a/asettings', '<i class="fa fa-cogs"></i> '.t('admin_menu_settings'), ['class'=> "dropdown-item"]);?>

        <div class="dropdown-divider"></div>

        <?=anchor('deconnexion', '<i class="fa fa-sign-out"></i> '.t('admin_menu_logout'), ['class'=> "dropdown-item"]);?>
    </div>
</div>
