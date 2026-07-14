<?php
$ulif_home_faqs = isset($faqs) ? array_slice($faqs, 0, 5) : array();
$ulif_faq_lg = isset($lg) ? $lg : 'fr';
?>
<!-- suzy tache mobapp 45 — Section FAQ accueil : affiche les 5 premières questions/réponses de la base, accordéon Bootstrap. -->
<section class="section_faq_home section_faq_v2" data-ulif-faq-reveal aria-labelledby="ulif_home_faq_title">
    <div class="ulif_faq_stars" aria-hidden="true">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>
    <div class="container section_faq_home__inner">
        <div class="ulif-coverflow-header ulif-coverflow-header--glass">
            <div class="ulif-coverflow-header__badge"><?= t('faq') ?></div>
            <h2 id="ulif_home_faq_title" class="ulif-coverflow-header__title"><?= t('freqaq') ?></h2>
            <p class="ulif-coverflow-header__text"><?= t('desc_faq') ?></p>
            <div class="ulif-coverflow-header__separator" aria-hidden="true">
                <span></span>
                <i class="fa fa-star"></i>
                <span></span>
            </div>
        </div>

        <?php if (count($ulif_home_faqs) > 0): ?>
        <div class="row">
            <div class="col-12 col-lg-10 offset-lg-1">
                <div id="ulif_home_faq_accordion" class="ulif_faq_accordion">
                    <?php $i = 1; foreach ($ulif_home_faqs as $faq_item): ?>
                    <?php
                        $faq_question = localized_db_field($faq_item, 'libelle', $ulif_faq_lg);
                        $faq_answer = localized_db_text($faq_item->description, $ulif_faq_lg);
                        $is_first = ($i === 1);
                    ?>
                    <article class="ulif_faq_item card">
                        <div class="card-header ulif_faq_item_header" id="ulif_home_faq_heading_<?= (int) $i ?>">
                            <h3 class="mb-0">
                                <button type="button"
                                    class="ulif_faq_toggle btn btn-link <?= $is_first ? '' : 'collapsed' ?>"
                                    data-toggle="collapse"
                                    data-target="#ulif_home_faq_collapse_<?= (int) $i ?>"
                                    aria-expanded="<?= $is_first ? 'true' : 'false' ?>"
                                    aria-controls="ulif_home_faq_collapse_<?= (int) $i ?>">
                                    <span class="ulif_faq_question_text"><?= htmlspecialchars($faq_question, ENT_QUOTES, 'UTF-8') ?></span>
                                    <i class="fa fa-chevron-down ulif_faq_chevron" aria-hidden="true"></i>
                                </button>
                            </h3>
                        </div>
                        <div id="ulif_home_faq_collapse_<?= (int) $i ?>"
                            class="collapse<?= $is_first ? ' show' : '' ?>"
                            aria-labelledby="ulif_home_faq_heading_<?= (int) $i ?>"
                            data-parent="#ulif_home_faq_accordion">
                            <div class="card-body ulif_faq_answer">
                                <?= $faq_answer ?>
                            </div>
                        </div>
                    </article>
                    <?php $i++; endforeach; ?>
                </div>

                <p class="ulif_faq_more_wrap text-center">
                    <a href="<?= base_url() . $ulif_faq_lg . '/faq/' ?>" class="btn ulif_faq_more_btn"><?= t('home_faq_see_all') ?></a>
                </p>
            </div>
        </div>
        <?php else: ?>
        <div class="row">
            <div class="col-12">
                <p class="ulif_faq_empty text-center"><?= t('no_messages') ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
