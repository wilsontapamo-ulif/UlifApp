<?php
$ulif_citation_img = (!empty($citation) && !empty($citation->img_c))
    ? $citation->img_c
    : base_url() . 'importations/assets/img/citation_2.jpg';
$ulif_citation_link = (isset($footer) && !empty($footer->lien_f)) ? $footer->lien_f : '#';
$ulif_citation_bg = base_url() . 'importations/assets/img/ulif/citation-corporate-bg.jpg';

$ulif_citation_slides = [
    [
        'title' => t('sub_title_citation'),
        'body'  => t('description_citation'),
        'img'   => $ulif_citation_img,
        'theme' => 'gold',
    ],
    [
        'title' => t('sub_title_citation_2'),
        'body'  => t('description_citation_2'),
        'img'   => base_url() . 'importations/assets/img/ulif/1.jpg',
        'theme' => 'dark',
    ],
    [
        'title' => t('sub_title_citation_3'),
        'body'  => t('description_citation_3'),
        'img'   => base_url() . 'importations/assets/img/ulif/2.jpg',
        'theme' => 'light',
    ],
];
?>
<!-- suzy tache mobapp 45 — Citation v4 : fond entreprise, overlay noir, palette orange/blanc/noir. -->
<section class="section_cours citation section_citation_v2 section_citation_v4"
    aria-labelledby="ulif_citation_title"
    data-ulif-citation-carousel
    data-theme="<?= htmlspecialchars($ulif_citation_slides[0]['theme'], ENT_QUOTES, 'UTF-8') ?>">

    <div class="ulif_citation_bg" aria-hidden="true">
        <div class="ulif_citation_bg__image" style="background-image: url('<?= htmlspecialchars($ulif_citation_bg, ENT_QUOTES, 'UTF-8') ?>')"></div>
        <div class="ulif_citation_bg__overlay"></div>
    </div>

    <div class="container section_citation_v2__inner">
        <div class="ulif-coverflow-header ulif-coverflow-header--inverse ulif-coverflow-header--glass">
            <div class="ulif-coverflow-header__badge"><?= t('badge_citation') ?></div>
            <h2 id="ulif_citation_title" class="ulif-coverflow-header__title ulif-coverflow-header__title--shimmer"><?= t('titre_citation') ?></h2>
            <p class="ulif-coverflow-header__text"><?= t('desc_citation_section') ?></p>
            <div class="ulif-coverflow-header__separator" aria-hidden="true">
                <span></span>
                <i class="fa fa-star"></i>
                <span></span>
            </div>
        </div>

        <div class="ulif_citation_stage">
            <div class="ulif_citation_slides" aria-live="polite">
                <?php foreach ($ulif_citation_slides as $index => $slide) : ?>
                    <article class="ulif_citation_slide<?= $index === 0 ? ' is-active' : '' ?>"
                        data-theme="<?= htmlspecialchars($slide['theme'], ENT_QUOTES, 'UTF-8') ?>"
                        data-slide-index="<?= (int) $index ?>"
                        aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>">

                        <div class="ulif_citation_panel">
                            <div class="ulif_citation_panel__overlay" aria-hidden="true"></div>
                            <div class="ulif_citation_panel__body">
                                <figure class="ulif_citation_media_col">
                                    <div class="ulif_citation_figure__mask" data-ulif-citation-mask>
                                        <img class="ulif_citation_image"
                                            src="<?= htmlspecialchars($slide['img'], ENT_QUOTES, 'UTF-8') ?>"
                                            alt="<?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?>"
                                            loading="<?= $index === 0 ? 'eager' : 'lazy' ?>">
                                    </div>
                                </figure>

                                <div class="ulif_citation_text_col">
                                    <span class="ulif_citation_index" aria-hidden="true">
                                        <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?>
                                    </span>
                                    <blockquote class="ulif_citation_blockquote">
                                        <h3 class="ulif_citation_subtitle"
                                            data-ulif-citation-title><?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                        <p class="ulif_citation_description"
                                            data-ulif-citation-body><?= htmlspecialchars($slide['body'], ENT_QUOTES, 'UTF-8') ?></p>
                                    </blockquote>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <nav class="ulif_citation_controls" aria-label="<?= htmlspecialchars(t('titre_citation'), ENT_QUOTES, 'UTF-8') ?>">
                <button type="button"
                    class="ulif_citation_nav_btn ulif_citation_nav_btn--prev"
                    data-ulif-citation-prev
                    aria-label="Citation précédente">
                    <span aria-hidden="true">&larr;</span>
                </button>
                <div class="ulif_citation_dots" role="tablist">
                    <?php foreach ($ulif_citation_slides as $index => $slide) : ?>
                        <button type="button"
                            class="ulif_citation_dot<?= $index === 0 ? ' is-active' : '' ?>"
                            role="tab"
                            data-ulif-citation-dot="<?= (int) $index ?>"
                            aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"
                            aria-label="Citation <?= (int) ($index + 1) ?>">
                        </button>
                    <?php endforeach; ?>
                </div>
                <button type="button"
                    class="ulif_citation_nav_btn ulif_citation_nav_btn--next"
                    data-ulif-citation-next
                    aria-label="Citation suivante">
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </nav>

            <div class="ulif_citation_footer text-center">
                <a href="<?= htmlspecialchars($ulif_citation_link, ENT_QUOTES, 'UTF-8') ?>"
                    target="_blank"
                    rel="noopener"
                    class="btn ulif_citation_btn"><?= t('check_citation') ?></a>
            </div>
        </div>
    </div>
</section>
