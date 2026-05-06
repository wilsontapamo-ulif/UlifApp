<div class="menu_principal">

    <!-- Navbar content -->

    <nav class="navbar fixed-top navbar-expand-lg navbar-custom">

        <button class="navbar-toggler box_btn_menu" type="button" data-toggle="collapse" data-target="#navbar5"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">

            <span class="navbar-toggler-icon btn_menu"><i class="fa fa-bars" aria-hidden="true"
                    style="z-index: 1; margin-top: 5px;"></i></span>

        </button>



        <span class="navbar-brand w-100" style="position: relative">

            <a href="<?=base_url().$lg.'/'?>">

                <img src="<?=base_url().'importations/assets/img/logo.png'?>" class="logo_menu" />

            </a>

        </span>

        <div class="navbar-collapse collapse justify-content-center" id="navbar5" style="width: 150%;">

            <ul class="navbar-nav mx-auto align-items-center mr-auto" id="liste_item">

                <li class="nav-item <?=($title == 'home')?'active':''?>">

                    <a class="nav-link" href="<?=base_url().$lg?>"> <?=t("home")?><span
                            class="sr-only">(current)</span></a>

                </li>

                <li class="nav-item <?=($title == 'about')?'active':''?>">

                    <a class="text-nowrap nav-link" href="<?=base_url().$lg.'/about/'?>"><?=t("about")?></a>

                </li>



                <li class="nav-item <?=($title == 'category')?'active':''?>">

                    <a class="nav-link" href="<?=base_url().$lg.'/category/'?>"><?=t("categories")?></a>

                </li>



                <li class="nav-item <?=($title == 'testimony')?'active':''?>">

                    <a class="nav-link" href="<?=base_url().$lg.'/testimony/'?>"><?=t("testi")?></a>

                </li>



                <?php if(isset($_SESSION["id_user"])):?>

                <li class="nav-item">

                    <a href="<?=base_url().$lg.'/myspace/'?>" class="btn btn- btn_connexion"><i
                            class="fa fa-user-circle-o" aria-hidden="true"></i> <?=t("my_space")?></a>

                </li>



                <?php else:?>

                <li class="nav-item">

                    <a href="<?=base_url().$lg.'/connexion/'?>" class="btn btn- btn_connexion"><i class="fa fa-sign-in"
                            aria-hidden="true"></i> <?=t("login")?></a>

                </li>

                <?php endif;?>



                <li class="nav-item dropdown">

                    <a class="text-nowrap nav-link dropdown-toggle" href="#" id="options" role="button"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                        <?=t("more")?>

                    </a>

                    <div class="dropdown-menu" aria-labelledby="options">

                        <a href="<?=base_url().$lg.'/events/'?>" class="dropdown-item"><?=t("seminars")?></a>

                        <a href="<?=base_url().$lg.'/contact/'?>" class="dropdown-item"><?=t("contact_us")?></a>

                        <a href="<?=base_url().$lg.'/faq/'?>" class="dropdown-item">FAQs</a>

                        <a href="<?= $footer->lien_f?>" class="dropdown-item"><?=t("nos_programmes")?></a>

                    </div>

                </li>



                <li class="nav-item dropdown">

                    <a class="text-nowrap nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                        <?=($lg =='en')? 'EN':'FR';?>

                    </a>

                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">

                        <a class="dropdown-item" href="<?=base_url().'change_language/fr'?>">Fr</a>

                        <a class="dropdown-item" href="<?=base_url().'change_language/en'?>">En</a>

                    </div>

                </li>

            </ul>

        </div>

        <div class="w-100">
            <!--spacer-->
        </div>

    </nav>

    <div class="container">

        <div class="row">

            <div class="fixed-bottom col-sm-1" style="width: 100px;">

                <a href="<?='https://wa.me/message/VW2KBTIZRXLXH1?text='.urlencode(t('msg'))?>">

                    <img class="img-fluid img_about mt-0" src="<?=base_url().'importations/assets/img/whatsapp.png'?>"
                        alt="Logo WhatsApp" style="width: 70px; height: 70px;">

                </a>

            </div>

        </div>

    </div>

</div>