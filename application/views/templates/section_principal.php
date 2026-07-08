<!-- suzy et ivan tache mobapp 45 — Refonte hero accueil v2 : layout deux colonnes, sous-titre, stats, cartes flottantes sur la vidéo. -->
<div class="bg_principal section_accueil_hero section_accueil_hero_v2">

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

        /* suzy et ivan tache mobapp 45 — Mots du titre hero pour animation intro mot par mot (bas → haut). */
        $hero_words_part1 = preg_split('/\s+/u', trim(t('hero_title_part1')), -1, PREG_SPLIT_NO_EMPTY);
        $hero_words_accent = preg_split('/\s+/u', trim(t('hero_title_accent')), -1, PREG_SPLIT_NO_EMPTY);
        $hero_cycle_slot = t('hero_cycle_slot');
        $hero_cycle_words_list = array_values(array_filter(array_map('trim', explode('|', t('hero_cycle_words')))));

        ?>

        <div class="row align-items-center hero_enlango_row">

            <!-- suzy et ivan tache mobapp 45 — Colonne gauche : badge, titre, sous-titre, CTA pill et statistiques (contenu ULiF existant). -->
            <div class="col-sm-12 col-lg-5 hero_enlango_content">

                <div class="zone_titre hero_enlango_zone">

                    <h1 class="hero_enlango_title d-md-none">

                        <?php foreach ($hero_words_part1 as $word_index => $hero_word): ?>

                        <span class="ulif_home_intro_word"><?=htmlspecialchars($hero_word, ENT_QUOTES, 'UTF-8')?></span><?php if ($word_index === 1): ?><br><?php endif; ?>

                        <?php endforeach; ?>

                        <span class="hero_avatar_stack ulif_home_intro_avatars" aria-hidden="true">

                            <span class="hero_avatar_item hero_avatar_item_1"><i class="fa fa-user" aria-hidden="true"></i></span>

                            <span class="hero_avatar_item hero_avatar_item_2"><i class="fa fa-graduation-cap" aria-hidden="true"></i></span>

                            <span class="hero_avatar_item hero_avatar_item_3"><i class="fa fa-line-chart" aria-hidden="true"></i></span>

                        </span>

                        <?php foreach ($hero_words_accent as $hero_word): ?>

                        <?php if ($hero_word === $hero_cycle_slot && !empty($hero_cycle_words_list)): ?>

                        <span class="ulif_home_intro_word hero_title_accent_word hero_typewriter_word hero_typewriter_cycle" data-typewriter-words="<?=htmlspecialchars(json_encode($hero_cycle_words_list, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars($hero_cycle_words_list[0], ENT_QUOTES, 'UTF-8')?></span>

                        <?php else: ?>

                        <span class="ulif_home_intro_word hero_title_accent_word"><?=htmlspecialchars($hero_word, ENT_QUOTES, 'UTF-8')?></span>

                        <?php endif; ?>

                        <?php endforeach; ?>

                    </h1>

                    <h1 class="hero_enlango_title d-none d-md-block">

                        <?php foreach ($hero_words_part1 as $hero_word): ?>

                        <span class="ulif_home_intro_word"><?=htmlspecialchars($hero_word, ENT_QUOTES, 'UTF-8')?></span>

                        <?php endforeach; ?>

                        <span class="hero_avatar_stack ulif_home_intro_avatars" aria-hidden="true">

                            <span class="hero_avatar_item hero_avatar_item_1"><i class="fa fa-user" aria-hidden="true"></i></span>

                            <span class="hero_avatar_item hero_avatar_item_2"><i class="fa fa-graduation-cap" aria-hidden="true"></i></span>

                            <span class="hero_avatar_item hero_avatar_item_3"><i class="fa fa-line-chart" aria-hidden="true"></i></span>

                        </span>

                        <?php foreach ($hero_words_accent as $hero_word): ?>

                        <?php if ($hero_word === $hero_cycle_slot && !empty($hero_cycle_words_list)): ?>

                        <span class="ulif_home_intro_word hero_title_accent_word hero_typewriter_word hero_typewriter_cycle" data-typewriter-words="<?=htmlspecialchars(json_encode($hero_cycle_words_list, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars($hero_cycle_words_list[0], ENT_QUOTES, 'UTF-8')?></span>

                        <?php else: ?>

                        <span class="ulif_home_intro_word hero_title_accent_word"><?=htmlspecialchars($hero_word, ENT_QUOTES, 'UTF-8')?></span>

                        <?php endif; ?>

                        <?php endforeach; ?>

                    </h1>

                    <p class="hero_enlango_subtitle"><?=t("hero_subtitle")?></p>

                    <?php if (!isset($_SESSION["id_user"])): ?>

                    <div class="hero_cta_wrap">

                        <a href="<?=base_url().$lg.'/inscription/'?>" class="btn btn-lg hero_btn_cta">
                            <?=t("hero_btn_start")?>
                            <span class="hero_btn_cta_arrow" aria-hidden="true"><i class="fa fa-arrow-right"></i></span>
                        </a>

                    </div>

                    <?php endif; ?>

                    <!-- suzy et ivan tache mobapp 45 — Ajout d'une rangée de statistiques pour reproduire la section metrics du design de référence. -->
                    <div class="hero_stats_row">

                        <div class="hero_stat_item">

                            <span class="hero_stat_value" data-count-target="<?=htmlspecialchars(preg_replace('/[^0-9.]/', '', t('hero_stat_1_value')), ENT_QUOTES, 'UTF-8')?>" data-count-suffix="<?=htmlspecialchars(preg_replace('/[0-9.]/', '', t('hero_stat_1_value')), ENT_QUOTES, 'UTF-8')?>">0</span>

                            <span class="hero_stat_label"><?=t("hero_stat_1_label")?></span>

                        </div>

                        <div class="hero_stat_item">

                            <span class="hero_stat_value" data-count-target="<?=htmlspecialchars(preg_replace('/[^0-9.]/', '', t('hero_stat_2_value')), ENT_QUOTES, 'UTF-8')?>" data-count-suffix="<?=htmlspecialchars(preg_replace('/[0-9.]/', '', t('hero_stat_2_value')), ENT_QUOTES, 'UTF-8')?>">0</span>

                            <span class="hero_stat_label"><?=t("hero_stat_2_label")?></span>

                        </div>

                        <div class="hero_stat_item">

                            <span class="hero_stat_value" data-count-target="<?=htmlspecialchars(preg_replace('/[^0-9.]/', '', t('hero_stat_3_value')), ENT_QUOTES, 'UTF-8')?>" data-count-suffix="<?=htmlspecialchars(preg_replace('/[0-9.]/', '', t('hero_stat_3_value')), ENT_QUOTES, 'UTF-8')?>">0</span>

                            <span class="hero_stat_label"><?=t("hero_stat_3_label")?></span>

                        </div>

                    </div>

                    <!-- suzy et ivan tache mobapp 45 — Suppression de la flèche décorative img_fleche : absente du nouveau design hero. -->

                </div>

            </div>

            <!-- suzy et ivan tache mobapp 45 — Colonne droite : vidéo YouTube réduite + cartes flottantes (badges formations, formats, compétences, cours gratuits). -->
            <div class="col-sm-12 col-lg-7 hero_enlango_visual">

                <div class="hero_visual_wrapper">

                    <div class="hero_float_badges_top">

                        <span class="hero_float_pill"><i class="fa fa-check-circle" aria-hidden="true"></i> <?=t("hero_badge_1")?></span>

                        <span class="hero_float_pill"><i class="fa fa-check-circle" aria-hidden="true"></i> <?=t("hero_badge_2")?></span>

                    </div>

                    <!-- suzy et ivan tache mobapp 45 — Suppression carte flottante gauche « 5 formats — PDF, audio, vidéo, ePub & PPT » (hero_float_card_left) : demande UX. -->

                    <!-- suzy et ivan tache mobapp 45 — Vidéo YouTube hero avec cartes flottantes (badges + cours gratuits). -->
                    <div class="embed-responsive embed-responsive-16by9 image_accueil hero_video_frame">

                        <iframe class="embed-responsive-item cadre_video hero_cadre_video" src="https://www.youtube.com/embed/rbR_hhP7QX4?autoplay=1&mute=1&playsinline=1&rel=0&enablejsapi=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>

                    </div>

                    <!-- suzy et ivan tache mobapp 45 — Suppression carte « Développez vos compétences » (demande UX). -->

                    <div class="hero_float_card hero_float_card_accent hero_float_card_bottom">

                        <?=t("hero_card_free")?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
