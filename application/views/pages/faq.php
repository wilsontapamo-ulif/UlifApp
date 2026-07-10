<?php
// ticket : MOBAPP-30 | Nom : Ivan asegning
// Page FAQ publique — design modernisé avec animations fluides et charte ULiF.
$ulif_faq_lg = isset($lg) ? $lg : 'fr';
// Placeholder recherche selon la langue active
$ulif_faq_search_placeholder = ($ulif_faq_lg === 'en') ? 'What is...' : 'Qu\'est-ce que...';
// Message aucun résultat selon la langue active
$ulif_faq_no_results_text = ($ulif_faq_lg === 'en') ? 'No questions match your search.' : 'Aucune question ne correspond à votre recherche.';
?>
<!-- Feuille de style dédiée à la page FAQ -->
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/faq.css' ?>">
<!-- Section principale FAQ — fond orange animé -->
<section class="ulif_faq_page" aria-labelledby="ulif_faq_page_title">
    <!-- Calque SVG des vagues fluides animées -->
    <div class="ulif_faq_page__waves" aria-hidden="true">
        <!-- Vague supérieure -->
        <svg class="ulif_faq_page__wave ulif_faq_page__wave--top" viewBox="0 0 1440 320" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path fill="rgba(0,0,0,0.03)" d="M0,192L48,197.3C96,203,192,213,288,229.3C384,245,480,267,576,250.7C672,235,768,181,864,181.3C960,181,1056,235,1152,234.7C1248,235,1344,181,1392,154.7L1440,128L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path>
        </svg>
        <!-- Vague inférieure -->
        <svg class="ulif_faq_page__wave ulif_faq_page__wave--bottom" viewBox="0 0 1440 320" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path fill="rgba(0,0,0,0.025)" d="M0,64L48,80C96,96,192,128,288,128C384,128,480,96,576,90.7C672,85,768,107,864,128C960,149,1056,171,1152,165.3C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
    <!-- Conteneur centré du contenu -->
    <div class="container ulif_faq_page__inner">
        <!-- En-tête : logo, titres (même structure que la page À propos), recherche -->
        <header class="ulif_faq_page__header" data-aos="fade-down" data-aos-duration="800">
            <!-- Logo ULiF officiel -->
            <a href="<?= base_url() . $ulif_faq_lg . '/' ?>" class="ulif_faq_page__logo_link" aria-label="ULiF">
                <img src="<?= base_url() . 'importations/assets/img/logo.png' ?>" alt="ULiF" class="ulif_faq_page__logo">
            </a>
            <!-- Badge section — même classe que la page À propos -->
            <span class="slogan-badge"><?= t('faq') ?></span>
            <!-- Titre principal — même classe que la page À propos -->
            <h1 id="ulif_faq_page_title" class="slogan-titre"><?= t('freqaq') ?></h1>
            <!-- Barre de recherche capsule -->
            <form class="ulif_faq_page__search" role="search" aria-label="<?= htmlspecialchars(t('faq'), ENT_QUOTES, 'UTF-8') ?>" onsubmit="return false;">
                <!-- Champ de recherche -->
                <input
                    type="search"
                    id="ulif_faq_page_search_input"
                    class="ulif_faq_page__search_input"
                    placeholder="<?= htmlspecialchars($ulif_faq_search_placeholder, ENT_QUOTES, 'UTF-8') ?>"
                    autocomplete="off"
                    aria-label="<?= htmlspecialchars($ulif_faq_search_placeholder, ENT_QUOTES, 'UTF-8') ?>">
                <!-- Bouton recherche avec icône avion -->
                <button type="button" id="ulif_faq_page_search_btn" class="ulif_faq_page__search_btn" aria-label="<?= ($ulif_faq_lg === 'en') ? 'Search' : 'Rechercher' ?>">
                    <i class="fa fa-paper-plane" aria-hidden="true"></i>
                </button>
            </form>
        </header>
        <?php if (count($faqs) > 0): ?>
        <!-- Liste modulaire des questions / réponses -->
        <div id="ulif_faq_page_list" class="ulif_faq_page__list">
            <?php $ulif_faq_index = 1; foreach ($faqs as $ulif_faq_message): ?>
            <?php
                // Question localisée depuis la base
                $faq_question = localized_db_field($ulif_faq_message, 'libelle', $ulif_faq_lg);
                // Réponse localisée depuis la base
                $faq_answer = localized_db_text($ulif_faq_message->description, $ulif_faq_lg);
                // Index courant pour le partial
                $faq_index = $ulif_faq_index;
            ?>
            <!-- Inclusion du partial réutilisable -->
            <?php $this->load->view('templates/partials/ulif_faq_page_item', compact('faq_index', 'faq_question', 'faq_answer')); ?>
            <?php $ulif_faq_index++; endforeach; ?>
        </div>
        <!-- Message affiché quand la recherche ne retourne rien -->
        <p id="ulif_faq_page_no_results" class="ulif_faq_page__no_results" role="status" aria-live="polite">
            <?= htmlspecialchars($ulif_faq_no_results_text, ENT_QUOTES, 'UTF-8') ?>
        </p>
        <?php else: ?>
        <!-- État vide — aucune FAQ en base -->
        <div class="ulif_faq_page__empty" data-aos="fade-up" data-aos-duration="700">
            <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
            <?= t('no_messages') ?>
        </div>
        <?php endif; ?>
        <!-- Pied de page discret -->
        <p class="ulif_faq_page__footer_url">
            <a href="https://ulif.app" target="_blank" rel="noopener noreferrer">ulif.app</a>
        </p>
    </div>
</section>
<!-- Script interactions FAQ (recherche fluide) -->
<script src="<?= base_url() . 'importations/assets/js/faq.js' ?>"></script>
