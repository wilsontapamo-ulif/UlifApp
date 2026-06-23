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



        <div class="fixed-bottom col-sm-2 col-md-1">



            <a href="<?='https://wa.me/237690462829?text='.urlencode(t('msg'))?>">



                <img class="img-fluid img_about mt-0" src="<?=base_url().'importations/assets/img/whatsapp.png'?>"

                    alt="Logo WhatsApp" style="width: 70px; height: 70px;">



            </a>



        </div>



    </div>







    <div class="dropdown show d-sm-block d-md-none" style="position: relative">



        <a style="border-radius: 50%; height: 50px; width: 50px; position: fixed; top: 65%;"

            class="menu_droite btn btn-secondary" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown"

            aria-haspopup="true" aria-expanded="false">



            <span class="navbar-toggler-icon btn_menu" role="button"><i class="fa fa-bars" aria-hidden="true"

                    style="margin-top: 8px;"></i></span>



        </a>







        <div class="dropdown-menu">



            <div align="center">



                <a href="<?=base_url().$lg.'/'?>">



                    <img src="<?=base_url().'importations/assets/img/logo.png'?>" class="logo_user_space"

                        style="height: 50px; width: 50px;" />



                </a>



            </div>





            <?//NV ULIFPHZ2  30-08-2024?>



            <?=anchor('u/dashboard', '<i class="fa fa-user"></i> '.t('my_space'), ['class'=> "dropdown-item"]);?>







            











            <?=anchor('u/courses', '<i class="fa fa-graduation-cap"></i> '.t('cours'), ['class'=> "dropdown-item"]);?>



















            <?=anchor('u/stats', '<i class="fa fa-bar-chart"></i> '.t('my_stats'), ['class'=> "dropdown-item"]);?>



            <?php
                $messages_badge_mobile = '';
                if (!empty($unread_messages_count) && (int) $unread_messages_count > 0) {
                    $messages_badge_mobile = ' <span class="badge badge-pill" style="background-color:#E09620;font-size:11px;">' . (int) $unread_messages_count . '</span>';
                }
            ?>
            <?=anchor('u/messages', '<i class="fa fa-envelope-o"></i> '.t('Messages').$messages_badge_mobile, ['class'=> "dropdown-item"]);?>



            <?=anchor('u/paiements', '<i class="fa fa-money"></i> '.t('Transactions'), ['class'=> "dropdown-item"]);?>



            <?=anchor('u/settings', '<i class="fa fa-cogs"></i> '.t('Paramètres'), ['class'=> "dropdown-item"]);?>

            <?php if(!empty($user->affiliated_code)): ?>
            <?=anchor('u/affiliation', '<i class="fa fa-users"></i> '.t('Mon Affiliation'), ['class'=> "dropdown-item"]);?>
            <?php endif; ?>



            <div class="dropdown-divider"></div>



            <?=anchor('deconnexion', '<i class="fa fa-sign-out"></i> '.t('Déconnexion'), ['class'=> "dropdown-item"]);?>



        </div>



        <div class="fixed-bottom col-sm-1" style="width: 100px;">



            <a href="<?='https://wa.me/237690462829?text='.urlencode(t('msg'))?>">



                <img class="img-fluid img_about mt-0" src="<?=base_url().'importations/assets/img/whatsapp.png'?>"

                    alt="Logo WhatsApp" style="width: 60px; height: 60px; margin-left: -20px;">



            </a>



        </div>



    </div>