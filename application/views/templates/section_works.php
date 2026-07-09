<?php
$ulif_works_lg = isset($lg) ? $lg : 'fr';
$ulif_works_steps = array(
    array('num' => 1, 'text' => t('w_1')),
    array('num' => 2, 'text' => t('w_2')),
    array('num' => 3, 'text' => t('w_3')),
    array('num' => 4, 'text' => t('w_4')),
);
?>
<!-- suzy tache mobapp 45 — Section « Comment fonctionne » : fond fils décoratifs, cartes flottantes, vidéo + 4 étapes, CTA inscription + lien FAQs. -->
<section class="section_works section_works_v2" aria-labelledby="ulif_works_title">
    <div class="ulif_works_threads" aria-hidden="true">
        <span class="ulif_works_thread ulif_works_thread--1"></span>
        <span class="ulif_works_thread ulif_works_thread--2"></span>
        <span class="ulif_works_thread ulif_works_thread--3"></span>
        <span class="ulif_works_thread ulif_works_thread--4"></span>
        <span class="ulif_works_orb ulif_works_orb--1"></span>
        <span class="ulif_works_orb ulif_works_orb--2"></span>
    </div>

    <div class="container section_works_v2__inner">
        <div class="row ulif_works_header_row text-center">
            <h2 id="ulif_works_title" class="ulif_works_title w-100"><?= t('titre_works') ?></h2>
            <div class="trait_long"></div>
        </div>

        <div class="row ulif_works_intro_row">
            <div class="col-12 col-lg-10 offset-lg-1">
                <p class="ulif_works_intro text-center"><?= t('description_works') ?></p>
            </div>
        </div>

        <div class="row ulif_works_content_row align-items-center" data-aos="fade-up" data-aos-duration="900">
            <div class="col-12 col-lg-6 ulif_works_video_col">
                <div class="ulif_works_video_frame ulif_works_float">
                    <iframe class="ulif_works_video"
                        data-ulif-works-video="1vyg2VZomtRk6xgsLoLGq9vq8fU1pm1z2"
                        src="about:blank"
                        title="<?= htmlspecialchars(strip_tags(t('titre_works')), ENT_QUOTES, 'UTF-8') ?>"
                        allow="autoplay; encrypted-media"
                        allowfullscreen></iframe>
                </div>
            </div>

            <div class="col-12 col-lg-6 ulif_works_steps_col">
                <div class="ulif_works_steps">
                    <?php foreach ($ulif_works_steps as $ulif_step_index => $ulif_step): ?>
                    <article class="ulif_works_step_card ulif_works_float" style="--float-delay: <?= (int) ($ulif_step_index * 0.35) ?>s">
                        <span class="ulif_works_step_num"><?= (int) $ulif_step['num'] ?></span>
                        <p class="ulif_works_step_text"><?= htmlspecialchars($ulif_step['text'], ENT_QUOTES, 'UTF-8') ?></p>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="row ulif_works_cta_row">
            <div class="col-12 text-center">
                <a href="<?= base_url() . $ulif_works_lg . '/inscription/' ?>" class="btn btn-lg btn_join_us ulif_works_btn_register"><?= t('btn_inscription') ?></a>
                <a href="<?= base_url() . $ulif_works_lg . '/faq/' ?>" class="btn btn-lg ulif_works_btn_more"><?= t('works_see_more') ?></a>
            </div>
        </div>
    </div>
</section>
