<?php
// ticket : MOBAPP-30 | Nom : Ivan asegning
// Partial FAQ page — même accordéon que la section FAQ accueil.
// Variables : $faq_index (int), $faq_question (string), $faq_answer (string HTML), $is_first (bool).
$is_first = !empty($is_first);
?>
<article class="ulif_faq_item card"
    data-faq-search-text="<?= htmlspecialchars(strip_tags($faq_question . ' ' . $faq_answer), ENT_QUOTES, 'UTF-8') ?>">
    <div class="card-header ulif_faq_item_header" id="ulif_faq_page_heading_<?= (int) $faq_index ?>">
        <h3 class="mb-0">
            <button type="button"
                class="ulif_faq_toggle btn btn-link <?= $is_first ? '' : 'collapsed' ?>"
                data-toggle="collapse"
                data-target="#ulif_faq_page_collapse_<?= (int) $faq_index ?>"
                aria-expanded="<?= $is_first ? 'true' : 'false' ?>"
                aria-controls="ulif_faq_page_collapse_<?= (int) $faq_index ?>">
                <span class="ulif_faq_question_text"><?= htmlspecialchars($faq_question, ENT_QUOTES, 'UTF-8') ?></span>
                <i class="fa fa-chevron-down ulif_faq_chevron" aria-hidden="true"></i>
            </button>
        </h3>
    </div>
    <div id="ulif_faq_page_collapse_<?= (int) $faq_index ?>"
        class="collapse<?= $is_first ? ' show' : '' ?>"
        aria-labelledby="ulif_faq_page_heading_<?= (int) $faq_index ?>"
        data-parent="#ulif_faq_page_list">
        <div class="card-body ulif_faq_answer">
            <?= $faq_answer ?>
        </div>
    </div>
</article>
