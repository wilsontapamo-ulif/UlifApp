<?php
$ulif_citation_img = (!empty($citation) && !empty($citation->img_c))
    ? $citation->img_c
    : base_url() . 'importations/assets/img/citation_2.jpg';
$ulif_citation_link = (isset($footer) && !empty($footer->lien_f)) ? $footer->lien_f : '#';
?>
<!-- suzy tache mobapp 45 — Section citation quotidienne : fils décoratifs, cartes flottantes, image du jour + CTA citations. -->
<section class="section_cours citation section_citation_v2" aria-labelledby="ulif_citation_title">
    <div class="ulif_citation_threads" aria-hidden="true">
        <span class="ulif_citation_thread ulif_citation_thread--1"></span>
        <span class="ulif_citation_thread ulif_citation_thread--2"></span>
        <span class="ulif_citation_thread ulif_citation_thread--3"></span>
        <span class="ulif_citation_orb ulif_citation_orb--1"></span>
        <span class="ulif_citation_orb ulif_citation_orb--2"></span>
    </div>

    <div class="container section_citation_v2__inner">
        <div class="row ulif_citation_header_row text-center">
            <h2 id="ulif_citation_title" class="ulif_citation_main_title w-100"><?= t('titre_citation') ?></h2>
            <div class="trait_long"></div>
        </div>

        <div class="row ulif_citation_content_row align-items-center" data-aos="fade-up" data-aos-duration="900">
            <div class="col-12 col-lg-5">
                <article class="ulif_citation_text_card ulif_citation_float">
                    <h3 class="ulif_citation_subtitle"><?= t('sub_title_citation') ?></h3>
                    <p class="ulif_citation_description"><?= t('description_citation') ?></p>
                    <a href="<?= htmlspecialchars($ulif_citation_link, ENT_QUOTES, 'UTF-8') ?>"
                        target="_blank"
                        rel="noopener"
                        class="btn ulif_citation_btn"><?= t('check_citation') ?></a>
                </article>
            </div>

            <div class="col-12 col-lg-7">
                <figure id="citation" class="ulif_citation_media_frame ulif_citation_float" style="--float-delay: 0.4s">
                    <img class="ulif_citation_image"
                        src="<?= htmlspecialchars($ulif_citation_img, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars(t('titre_citation'), ENT_QUOTES, 'UTF-8') ?>">
                </figure>
            </div>
        </div>
    </div>
</section>
