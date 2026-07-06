<?php
// Langue active lue depuis MY_Lang pour que le switch reflète toujours l'URL courante.
$lg = $this->config->item('language_abbr');
$ulif_target_lang = ($lg === 'en') ? 'fr' : 'en';
?>
<div class="menu_principal">

    <!-- Navbar content -->

    <nav class="navbar fixed-top navbar-expand-lg navbar-custom">

        <!-- Conserve w-100 pour le centrage desktop ; le mobile le surcharge en CSS. -->
        <span class="navbar-brand w-100" style="position: relative">

            <a href="<?=base_url().$lg.'/'?>">

                <img src="<?=base_url().'importations/assets/img/logo.png'?>" class="logo_menu" />

            </a>

        </span>

        <!-- Regroupe les actions mobiles affichées à droite du logo dans le header. -->
        <div class="mobile_header_actions">
            <!-- Interrupteur pill FR/EN mobile identique au desktop. -->
            <div class="mobile_header_action mobile_lang_action">
                <a class="ulif_lang_toggle <?=($lg === 'en') ? 'is-en' : 'is-fr'?>"
                    href="<?=base_url().$lg.'/change_language/'.$ulif_target_lang?>">
                    <span class="ulif_lang_toggle_track">
                        <span class="ulif_lang_toggle_thumb" aria-hidden="true"></span>
                        <span class="ulif_lang_toggle_label ulif_lang_toggle_label-fr">FR</span>
                        <span class="ulif_lang_toggle_label ulif_lang_toggle_label-en">EN</span>
                    </span>
                </a>
            </div>
            <?php if(isset($_SESSION["id_user"])):?>
            <!-- Affiche un raccourci mobile vers l'espace utilisateur connecté. -->
            <a href="<?=base_url().$lg.'/myspace/'?>" class="btn btn- btn_connexion mobile_header_icon_link mobile_login_link">
                <!-- Remplace le libellé par l'icône utilisateur seule sur mobile. -->
                <i class="fa fa-user-circle-o" aria-hidden="true"></i>
            </a>
            <?php else:?>
            <!-- Affiche un raccourci mobile vers la connexion quand l'utilisateur n'est pas connecté. -->
            <a href="<?=base_url().$lg.'/connexion/'?>" class="btn btn- btn_connexion mobile_header_icon_link mobile_login_link">
                <!-- Remplace le libellé par l'icône de connexion seule sur mobile. -->
                <i class="fa fa-sign-in" aria-hidden="true"></i>
            </a>
            <?php endif;?>
        </div>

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

                <li class="nav-item desktop_only_nav_item">

                    <a href="<?=base_url().$lg.'/myspace/'?>" class="btn btn- btn_connexion"><i
                            class="fa fa-user-circle-o" aria-hidden="true"></i> <?=t("my_space")?></a>

                </li>



                <?php else:?>

                <li class="nav-item desktop_only_nav_item">

                    <a href="<?=base_url().$lg.'/connexion/'?>" class="btn btn- btn_connexion"><i class="fa fa-sign-in"
                            aria-hidden="true"></i> <?=t("login")?></a>

                </li>

                <?php endif;?>



                <!-- Affiche les anciens liens du menu Plus comme tags visibles uniquement en mobile. -->
                <li class="nav-item mobile_only_nav_item <?=($title == 'events')?'active':''?>">

                    <a class="nav-link" href="<?=base_url().$lg.'/events/'?>"><?=t("seminars")?></a>

                </li>

                <li class="nav-item mobile_only_nav_item <?=($title == 'contact')?'active':''?>">

                    <a class="nav-link" href="<?=base_url().$lg.'/contact/'?>"><?=t("contact_us")?></a>

                </li>

                <li class="nav-item mobile_only_nav_item <?=($title == 'faq')?'active':''?>">

                    <a class="nav-link" href="<?=base_url().$lg.'/faq/'?>">FAQs</a>

                </li>

                <li class="nav-item mobile_only_nav_item">

                    <a class="nav-link" href="<?= $footer->lien_f?>"><?=t("nos_programmes")?></a>

                </li>



                <li class="nav-item dropdown desktop_only_nav_item">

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



                <!-- Interrupteur pill FR/EN desktop : un clic bascule directement la langue active. -->
                <li class="nav-item desktop_only_nav_item desktop_lang_item">

                    <a class="ulif_lang_toggle <?=($lg === 'en') ? 'is-en' : 'is-fr'?>"
                        href="<?=base_url().$lg.'/change_language/'.$ulif_target_lang?>">

                        <span class="ulif_lang_toggle_track">
                            <span class="ulif_lang_toggle_thumb" aria-hidden="true"></span>
                            <span class="ulif_lang_toggle_label ulif_lang_toggle_label-fr">FR</span>
                            <span class="ulif_lang_toggle_label ulif_lang_toggle_label-en">EN</span>
                        </span>

                    </a>

                </li>

            </ul>

        </div>

        <!-- Espaceur desktop d'origine ; masqué uniquement en mobile via CSS. -->
        <div class="w-100">
            <!--spacer-->
        </div>

    </nav>

    <!-- Réserve l'espace du header mobile fixe sans bande blanche entre le menu et le contenu. -->
    <div class="ulif_header_flow_spacer" aria-hidden="true"></div>

    <!-- Bouton WhatsApp flottant : visible sur desktop uniquement (mobile → footer). -->
    <div class="container ulif_whatsapp_float">

        <div class="row">

            <div class="fixed-bottom col-sm-1" style="width: 100px;">

                <a href="<?='https://wa.me/237690462829?text='.urlencode(t('msg'))?>">

                    <img class="img-fluid img_about mt-0" src="<?=base_url().'importations/assets/img/whatsapp.png'?>"
                        alt="Logo WhatsApp" style="width: 70px; height: 70px;">

                </a>

            </div>

        </div>

    </div>

</div>