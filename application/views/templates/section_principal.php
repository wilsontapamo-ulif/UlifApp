<!-- suzy et ivan tache mobapp 45 — Refonte complète de la première section accueil : layout hero deux colonnes (inspiré design enlango), citation défilante, sous-titre, stats, cartes flottantes sur la vidéo. -->
<div class="bg_principal section_accueil_hero section_accueil_hero_v2">

    <!-- suzy et ivan tache mobapp 45 — Bandeau citation liberté financière défilant droite → gauche, remplace l'ancien badge « ulif.app — Université de la Liberté Financière ». -->
    <div class="hero_quote_ticker" role="marquee" aria-label="<?=htmlspecialchars(t('hero_quote_marquee'), ENT_QUOTES, 'UTF-8')?>">

        <div class="hero_quote_ticker_track">

            <span class="hero_quote_ticker_item"><i class="fa fa-quote-left" aria-hidden="true"></i> <?=t("hero_quote_marquee")?></span>

            <span class="hero_quote_ticker_item" aria-hidden="true"><i class="fa fa-quote-left" aria-hidden="true"></i> <?=t("hero_quote_marquee")?></span>

        </div>

    </div>

    <div class="container">

        <?php if(isset($_SESSION["message"])):?>

            <div class="row">

                <div class="mt-3 text-center bg-danger text-white col-sm-12 col-md-8 offset-md-2 rounded shadow-sm p-1" style="font-size: medium;">

                    <?=$_SESSION["message"]?>

                </div>

            </div>

        <?php endif;?>

        <?php

        if(isset($_SESSION["message"]))

            unset($_SESSION["message"]);

        ?>

        <div class="row align-items-center hero_enlango_row">

            <!-- suzy et ivan tache mobapp 45 — Colonne gauche : badge, titre, sous-titre, CTA pill et statistiques (contenu ULiF existant). -->
            <div class="col-sm-12 col-lg-5 hero_enlango_content">

                <div class="zone_titre hero_enlango_zone" data-aos-duration="1000" data-aos="fade-up">

                    <h1 class="hero_enlango_title d-md-none">

                        <?=t("hero_title_part1")?><br>

                        <span class="hero_avatar_stack" aria-hidden="true">

                            <span class="hero_avatar_item hero_avatar_item_1"><i class="fa fa-user" aria-hidden="true"></i></span>

                            <span class="hero_avatar_item hero_avatar_item_2"><i class="fa fa-graduation-cap" aria-hidden="true"></i></span>

                            <span class="hero_avatar_item hero_avatar_item_3"><i class="fa fa-line-chart" aria-hidden="true"></i></span>

                        </span>

                        <span class="hero_title_accent"><?=t("hero_title_accent")?></span>

                    </h1>

                    <h1 class="hero_enlango_title d-none d-md-block">

                        <?=t("hero_title_part1")?>

                        <span class="hero_avatar_stack" aria-hidden="true">

                            <span class="hero_avatar_item hero_avatar_item_1"><i class="fa fa-user" aria-hidden="true"></i></span>

                            <span class="hero_avatar_item hero_avatar_item_2"><i class="fa fa-graduation-cap" aria-hidden="true"></i></span>

                            <span class="hero_avatar_item hero_avatar_item_3"><i class="fa fa-line-chart" aria-hidden="true"></i></span>

                        </span>

                        <span class="hero_title_accent"><?=t("hero_title_accent")?></span>

                    </h1>

                    <p class="hero_enlango_subtitle"><?=t("hero_subtitle")?></p>

                    <?php if (!isset($_SESSION["id_user"])): ?>

                    <div class="hero_cta_wrap">

                        <a href="<?=base_url().$lg.'/inscription/'?>" class="btn btn-lg hero_btn_cta"><?=t("hero_btn_start")?></a>

                    </div>

                    <?php endif; ?>

                    <!-- suzy et ivan tache mobapp 45 — Ajout d'une rangée de statistiques pour reproduire la section metrics du design de référence. -->
                    <div class="hero_stats_row">

                        <div class="hero_stat_item">

                            <span class="hero_stat_value"><?=t("hero_stat_1_value")?></span>

                            <span class="hero_stat_label"><?=t("hero_stat_1_label")?></span>

                        </div>

                        <div class="hero_stat_item">

                            <span class="hero_stat_value"><?=t("hero_stat_2_value")?></span>

                            <span class="hero_stat_label"><?=t("hero_stat_2_label")?></span>

                        </div>

                        <div class="hero_stat_item">

                            <span class="hero_stat_value"><?=t("hero_stat_3_value")?></span>

                            <span class="hero_stat_label"><?=t("hero_stat_3_label")?></span>

                        </div>

                    </div>

                    <!-- suzy et ivan tache mobapp 45 — Suppression de la flèche décorative img_fleche : absente du nouveau design hero. -->

                </div>

            </div>

            <!-- suzy et ivan tache mobapp 45 — Colonne droite : vidéo YouTube réduite + cartes flottantes (badges formations, formats, compétences, cours gratuits). -->
            <div class="col-sm-12 col-lg-7 hero_enlango_visual" data-aos-duration="1000" data-aos="fade-bottom">

                <div class="hero_visual_wrapper">

                    <div class="hero_float_badges_top">

                        <span class="hero_float_pill"><i class="fa fa-check-circle" aria-hidden="true"></i> <?=t("hero_badge_1")?></span>

                        <span class="hero_float_pill"><i class="fa fa-check-circle" aria-hidden="true"></i> <?=t("hero_badge_2")?></span>

                    </div>

                    <!-- suzy et ivan tache mobapp 45 — Suppression carte flottante gauche « 5 formats — PDF, audio, vidéo, ePub & PPT » (hero_float_card_left) : demande UX. -->

                    <!-- suzy et ivan tache mobapp 45 — Vidéo YouTube hero avec cartes flottantes (badges + cours gratuits). -->
                    <div class="embed-responsive embed-responsive-16by9 image_accueil hero_video_frame">

                        <iframe class="embed-responsive-item cadre_video hero_cadre_video" src="https://www.youtube.com/embed/rbR_hhP7QX4" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>

                    </div>

                    <!-- suzy et ivan tache mobapp 45 — Suppression carte « Développez vos compétences » : remplacée par le bandeau citation défilant en haut de section. -->

                    <div class="hero_float_card hero_float_card_accent hero_float_card_bottom">

                        <?=t("hero_card_free")?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
