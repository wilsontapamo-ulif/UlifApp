    <?php // Header mobile modulaire (profil user) : affiché uniquement sur petit écran. ?>
    <link rel="stylesheet" href="<?=import_url('css/user-topbar.css')?>?v=20260715a">
    <link rel="stylesheet" href="<?=import_url('css/user-sidebar.css')?>?v=20260716a">
    <?php $this->load->view('templates/partials/ulif_mobile_header', array('mobile_header_profile' => 'user')); ?>
    <?php if (!in_array($page, array('dashboard', 'follow'), true)) { $this->load->view('templates/partials/ulif_dashboard_topbar'); } ?>

    <style>

.disabled_btn {



    color: currentColor;



    opacity: 0.5;



    text-decoration: none;



    pointer-events: none;



    cursor: default;



}

    </style>



    <aside class="menu_droite ulif-user-sidebar d-none d-md-flex" id="ulif-user-sidebar">



        <div class="ulif-user-sidebar-brand">



            <a href="<?=base_url()?>">



                <img src="<?=base_url().'importations/assets/img/logo.png'?>" class="logo_user_space" />



            </a>



        </div>

        <button type="button" class="ulif-sidebar-toggle" id="ulif-sidebar-toggle" aria-controls="ulif-user-sidebar" aria-expanded="true" title="Réduire le menu">
            <i class="fa fa-chevron-left" aria-hidden="true"></i>
            <span class="sr-only">Réduire le menu</span>
        </button>





        <div id="menu_user">





            <li class="nav-item <?=($page == 'dashboard')?'active':''?>">
                <a href="<?=site_url('u/dashboard')?>" class="dropdown-item">
                    <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'home-solid')); ?>
                    <span><?=t('my_space')?></span>
                </a>
            </li>









            <li class="nav-item <?=(in_array($page, array('courses', 'product', 'follow'), true))?'active':''?>">

                <a href="<?=site_url('u/courses')?>" class="nav-link">
                    <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'courses-solid')); ?>
                    <span><?=t('cours')?></span>
                </a>

            </li>

            









            <li class="nav-item <?=($page == 'stats')?'active':''?>">

                <a href="<?=site_url('u/stats')?>" class="nav-link">
                    <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'stats-solid')); ?>
                    <span><?=t('my_stats')?></span>
                </a>
            </li>



            <li class="nav-item <?=($page == 'messages')?'active':''?>">

                <?php
                    $messages_badge = '';
                    if (!empty($unread_messages_count) && (int) $unread_messages_count > 0) {
                        $messages_badge = ' <span class="badge badge-pill" style="background-color:#E09620;font-size:11px;">' . (int) $unread_messages_count . '</span>';
                    }
                ?>
                <a href="<?=site_url('u/messages')?>" class="nav-link">
                    <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'messages-solid')); ?>
                    <span><?=t('Messages')?><?=$messages_badge?></span>
                </a>

            </li>



            <li class="nav-item <?=($page == 'paiements')?'active':''?>">

                <a href="<?=site_url('u/paiements')?>" class="nav-link">
                    <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'wallet-solid')); ?>
                    <span><?=t('Transactions')?></span>
                </a>

            </li>



            <li class="nav-item <?=($page == 'settings')?'active':''?>">

                <a href="<?=site_url('u/settings')?>" class="nav-link">
                    <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'settings-solid')); ?>
                    <span><?=t('Paramètres')?></span>
                </a>
            </li>

            <?php if(!empty($user->affiliated_code)): ?>
            <li class="nav-item <?=($page == 'affiliation')?'active':''?>">
                <a href="<?=site_url('u/affiliation')?>" class="nav-link">
                    <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'users-solid')); ?>
                    <span><?=t('Mon Affiliation')?></span>
                </a>
            </li>
            <?php endif; ?>







            <li class="nav-item <?=($page == 'logout')?'active':''?>">

                <a href="<?=site_url('deconnexion')?>" class="fixed-bottom position-relative nav-link">
                    <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'logout-solid')); ?>
                    <span><?=t('Déconnexion')?></span>
                </a>

            </li>



        </div>



    </aside>

    <script>
    (function () {
        var storageKey = 'ulif-user-sidebar-collapsed';
        var sidebar = document.getElementById('ulif-user-sidebar');
        var toggle = document.getElementById('ulif-sidebar-toggle');
        if (!sidebar || !toggle) { return; }

        function setCollapsed(collapsed, persist) {
            document.body.classList.toggle('ulif-sidebar-collapsed', collapsed);
            sidebar.classList.toggle('is-collapsed', collapsed);
            toggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            toggle.setAttribute('title', collapsed ? 'Agrandir le menu' : 'Réduire le menu');
            var accessibleLabel = toggle.querySelector('.sr-only');
            if (accessibleLabel) { accessibleLabel.textContent = collapsed ? 'Agrandir le menu' : 'Réduire le menu'; }
            var icon = toggle.querySelector('.fa');
            if (icon) {
                icon.classList.toggle('fa-chevron-left', !collapsed);
                icon.classList.toggle('fa-chevron-right', collapsed);
            }
            if (persist) {
                try { window.localStorage.setItem(storageKey, collapsed ? '1' : '0'); } catch (error) {}
            }
        }

        var initialState = false;
        try { initialState = window.localStorage.getItem(storageKey) === '1'; } catch (error) {}
        setCollapsed(initialState, false);
        toggle.addEventListener('click', function () {
            setCollapsed(!document.body.classList.contains('ulif-sidebar-collapsed'), true);
        });
    }());
    </script>





    <?php $this->load->view('templates/partials/ulif_bottom_nav', array('bottom_nav_profile' => 'user')); ?>
