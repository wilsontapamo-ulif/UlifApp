<?php
// ticket : MOBAPP-30 | Nom : Ivan asegning
// Partial réutilisable : un bloc question + carte réponse pour la page FAQ publique.
// Variables attendues : $faq_index (int), $faq_question (string), $faq_answer (string HTML).
?>
<!-- Article FAQ modulaire — index <?= (int) $faq_index ?> -->
<article class="ulif_faq_page_item"
    data-aos="fade-up"
    data-aos-duration="700"
    data-aos-delay="<?= min(((int) $faq_index - 1) * 80, 400) ?>"
    data-faq-search-text="<?= htmlspecialchars(strip_tags($faq_question . ' ' . $faq_answer), ENT_QUOTES, 'UTF-8') ?>">
    <!-- Question affichée en italique, style maquette -->
    <h3 class="ulif_faq_page_item__question">
        <em class="ulif_faq_page_item__question_em"><?= htmlspecialchars($faq_question, ENT_QUOTES, 'UTF-8') ?></em>
    </h3>
    <!-- Carte réponse surélevée avec ombre -->
    <div class="ulif_faq_page_item__card" role="region" aria-labelledby="ulif_faq_page_q_<?= (int) $faq_index ?>">
        <div id="ulif_faq_page_q_<?= (int) $faq_index ?>" class="ulif_faq_page_item__answer">
            <?= $faq_answer ?>
        </div>
    </div>
</article>
