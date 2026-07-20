<?php
$ulif_works_lg = isset($lg) ? $lg : 'fr';
/* Landing : icônes alignées sur le sens de chaque étape (compte → plan → formations → liberté). */
$ulif_works_steps = [
    ['icon' => 'fa-user-plus', 'text' => t('w_1')],       /* Créer un compte / se connecter */
    ['icon' => 'fa-list-alt', 'text' => t('w_2')],        /* Choisir un plan d’abonnement */
    ['icon' => 'fa-graduation-cap', 'text' => t('w_3')],  /* Accéder aux formations */
    ['icon' => 'fa-trophy', 'text' => t('w_4')],          /* Devenir financièrement libre */
];
?>

<!-- suzy tache mobapp 45 — Section « Comment fonctionne » v3 : fond grillage, vidéo centrée, timeline icônes. -->
<section class="section_works section_works_v2 section_works_v3" data-ulif-home-reveal aria-labelledby="ulif_works_title">
    <div class="ulif_works_grid" aria-hidden="true"></div>

    <div class="container section_works_v2__inner">
        <div class="ulif-coverflow-header ulif-coverflow-header--glass" data-ulif-home-reveal-item>
            <div class="ulif-coverflow-header__badge"><?= t('titre_works') ?></div>
            <h2 id="ulif_works_title" class="ulif-coverflow-header__title ulif-coverflow-header__title--shimmer"><?= t('badge_works') ?></h2>
            <p class="ulif-coverflow-header__text"><?= t('description_works') ?></p>
            <div class="ulif-coverflow-header__separator" aria-hidden="true">
                <span></span>
                <i class="fa fa-star"></i>
                <span></span>
            </div>
        </div>

        <div class="ulif_works_video_block" data-ulif-home-reveal-item>
            <div class="ulif_works_video_frame">
                <iframe class="ulif_works_video"
                    data-ulif-works-video="rbR_hhP7QX4"
                    src="about:blank"
                    title="<?= htmlspecialchars(strip_tags(t('titre_works')), ENT_QUOTES, 'UTF-8') ?>"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>
        </div>

        <div class="ulif_works_timeline" data-ulif-home-reveal-item>
            <div class="ulif_works_timeline__track" aria-hidden="true"></div>
            <?php foreach ($ulif_works_steps as $ulif_step_index => $ulif_step) : ?>
            <article class="ulif_works_timeline__node ulif_works_timeline__node--<?= (int) ($ulif_step_index + 1) ?>">
                <div class="ulif_works_timeline__icon-wrap">
                    <i class="fa <?= htmlspecialchars($ulif_step['icon'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
                </div>
                <p class="ulif_works_timeline__text"><?= htmlspecialchars($ulif_step['text'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="row ulif_works_cta_row" data-ulif-home-reveal-item>
            <div class="col-12 text-center">
                <a href="<?= base_url() . $ulif_works_lg . '/inscription/' ?>" class="btn btn-lg btn_join_us ulif_works_btn_register"><?= t('btn_inscription') ?></a>
                <a href="<?= base_url() . $ulif_works_lg . '/faq/' ?>" class="btn btn-lg ulif_works_btn_more"><?= t('works_see_more') ?></a>
            </div>
        </div>
    </div>
</section>
