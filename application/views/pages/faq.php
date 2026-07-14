<?php
// ticket : MOBAPP-30 | Nom : Ivan asegning
// Page FAQ publique — même design que la section FAQ accueil + barre de recherche.
$ulif_faq_lg = isset($lg) ? $lg : 'fr';
$ulif_faq_search_placeholder = ($ulif_faq_lg === 'en') ? 'What is...' : 'Qu\'est-ce que...';
$ulif_faq_no_results_text = ($ulif_faq_lg === 'en') ? 'No questions match your search.' : 'Aucune question ne correspond à votre recherche.';
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/faq.css' ?>?v=20260713f">
<section class="ulif_faq_page section_faq_home section_faq_v2" data-ulif-faq-reveal aria-labelledby="ulif_faq_page_title">
    <div class="ulif_faq_stars" aria-hidden="true">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>
    <div class="container section_faq_home__inner ulif_faq_page__inner">
        <div class="ulif-coverflow-header">
            <div class="ulif-coverflow-header__badge"><?= t('faq') ?></div>
            <h1 id="ulif_faq_page_title" class="ulif-coverflow-header__title"><?= t('freqaq') ?></h1>
            <p class="ulif-coverflow-header__text"><?= t('desc_faq') ?></p>
            <div class="ulif-coverflow-header__separator" aria-hidden="true">
                <span></span>
                <i class="fa fa-star"></i>
                <span></span>
            </div>
        </div>

        <form class="ulif_faq_page__search" role="search" aria-label="<?= htmlspecialchars(t('faq'), ENT_QUOTES, 'UTF-8') ?>" onsubmit="return false;">
            <i class="fa fa-search ulif_faq_page__search_icon" aria-hidden="true"></i>
            <input
                type="search"
                id="ulif_faq_page_search_input"
                class="ulif_faq_page__search_input"
                placeholder="<?= htmlspecialchars($ulif_faq_search_placeholder, ENT_QUOTES, 'UTF-8') ?>"
                autocomplete="off"
                aria-label="<?= htmlspecialchars($ulif_faq_search_placeholder, ENT_QUOTES, 'UTF-8') ?>">
            <button type="button" id="ulif_faq_page_search_btn" class="ulif_faq_page__search_btn" aria-label="<?= ($ulif_faq_lg === 'en') ? 'Search' : 'Rechercher' ?>">
                <span class="sr-only"><?= ($ulif_faq_lg === 'en') ? 'Search' : 'Rechercher' ?></span>
            </button>
        </form>

        <?php if (count($faqs) > 0): ?>
        <div class="row">
            <div class="col-12 col-lg-10 offset-lg-1">
                <div id="ulif_faq_page_list" class="ulif_faq_accordion">
                    <?php $ulif_faq_index = 1; foreach ($faqs as $ulif_faq_message): ?>
                    <?php
                        $faq_question = localized_db_field($ulif_faq_message, 'libelle', $ulif_faq_lg);
                        $faq_answer = localized_db_text($ulif_faq_message->description, $ulif_faq_lg);
                        $faq_index = $ulif_faq_index;
                        $is_first = ($ulif_faq_index === 1);
                    ?>
                    <?php $this->load->view('templates/partials/ulif_faq_page_item', compact('faq_index', 'faq_question', 'faq_answer', 'is_first')); ?>
                    <?php $ulif_faq_index++; endforeach; ?>
                </div>
                <p id="ulif_faq_page_no_results" class="ulif_faq_page__no_results" role="status" aria-live="polite">
                    <?= htmlspecialchars($ulif_faq_no_results_text, ENT_QUOTES, 'UTF-8') ?>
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
<script src="<?= base_url() . 'importations/assets/js/faq.js' ?>"></script>
