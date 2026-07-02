    <?php // Header mobile modulaire (profil user) : affiché uniquement sur petit écran. ?>
    <?php $this->load->view('templates/partials/ulif_mobile_header', array('mobile_header_profile' => 'user')); ?>

    <style>

.disabled_btn {



    color: currentColor;



    opacity: 0.5;



    text-decoration: none;



    pointer-events: none;



    cursor: default;



}

    </style>



    <div class="menu_droite d-none d-md-block col-sm-12 col-md-2"

        style="position: fixed; overflow-y: scroll; top: 0; bottom: 0;">



        <div class="mx-auto">



            <a href="<?=base_url()?>">



                <img src="<?=base_url().'importations/assets/img/logo.png'?>" class="logo_user_space" />



            </a>



        </div>





        <div id="menu_user">





            <li class="nav-item <?=($page == 'dashboard')?'active':''?>">

                            <?=anchor('u/dashboard', '<i class="fa fa-user"></i> '.t('my_space'), ['class'=> "dropdown-item"]);?></li>









            <li class="nav-item <?=($page == 'courses')?'active':''?>">

                <?=anchor('u/courses', '<i class="fa fa-graduation-cap"></i> '.t('cours'), ['class'=> "nav-link"]);?>

            </li>

            









            <li class="nav-item <?=($page == 'stats')?'active':''?>">

                <?=anchor('u/stats', '<i class="fa fa-bar-chart"></i> '.t('my_stats'), ['class'=> "nav-link"]);?></li>



            <li class="nav-item <?=($page == 'messages')?'active':''?>">

                <?php
                    $messages_badge = '';
                    if (!empty($unread_messages_count) && (int) $unread_messages_count > 0) {
                        $messages_badge = ' <span class="badge badge-pill" style="background-color:#E09620;font-size:11px;">' . (int) $unread_messages_count . '</span>';
                    }
                ?>
                <?=anchor('u/messages', '<i class="fa fa-envelope-o"></i> '.t('Messages').$messages_badge, ['class'=> "nav-link"]);?>

            </li>



            <li class="nav-item <?=($page == 'paiements')?'active':''?>">

                <?=anchor('u/paiements', '<i class="fa fa-money"></i> '.t('Transactions'), ['class'=> "nav-link"]);?>

            </li>



            <li class="nav-item <?=($page == 'settings')?'active':''?>">

                <?=anchor('u/settings', '<i class="fa fa-cogs"></i> '.t('Paramètres'), ['class'=> "nav-link"]);?></li>

            <?php if(!empty($user->affiliated_code)): ?>
            <li class="nav-item <?=($page == 'affiliation')?'active':''?>">
                <?=anchor('u/affiliation', '<i class="fa fa-users"></i> '.t('Mon Affiliation'), ['class'=> "nav-link"]);?>
            </li>
            <?php endif; ?>







            <li class="nav-item <?=($page == 'logout')?'active':''?>">

                <?=anchor('deconnexion', '<i class="fa fa-sign-out"></i> '.t('Déconnexion'), ['class'=> "fixed-bottom position-relative nav-link"]);?>

            </li>



        </div>



    </div>





    <?php $this->load->view('templates/partials/ulif_bottom_nav', array('bottom_nav_profile' => 'user')); ?>
