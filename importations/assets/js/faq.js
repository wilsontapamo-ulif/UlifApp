/**
 * ticket : MOBAPP-30
 * Nom : Ivan asegning
 * Interactions fluides pour la page FAQ publique ulif.app
 */
(function () {
    // Attendre que le DOM soit prêt
    document.addEventListener('DOMContentLoaded', function () {
        // Sélectionner le champ de recherche
        var searchInput = document.getElementById('ulif_faq_page_search_input');
        // Sélectionner le bouton de recherche
        var searchBtn = document.getElementById('ulif_faq_page_search_btn');
        // Sélectionner la liste des items FAQ
        var faqList = document.getElementById('ulif_faq_page_list');
        // Sélectionner le message « aucun résultat »
        var noResults = document.getElementById('ulif_faq_page_no_results');
        // Arrêter si la page FAQ n'est pas présente
        if (!searchInput || !faqList) {
            return;
        }
        // Récupérer tous les blocs FAQ
        var faqItems = faqList.querySelectorAll('.ulif_faq_page_item');
        // Fonction de filtrage par texte
        function filterFaqItems() {
            // Normaliser la requête saisie
            var query = searchInput.value.trim().toLowerCase();
            // Compteur de résultats visibles
            var visibleCount = 0;
            // Parcourir chaque item FAQ
            faqItems.forEach(function (item) {
                // Lire le texte indexé pour la recherche
                var searchText = (item.getAttribute('data-faq-search-text') || '').toLowerCase();
                // Déterminer si l'item correspond
                var isMatch = query === '' || searchText.indexOf(query) !== -1;
                // Basculer la classe de visibilité
                item.classList.toggle('is-hidden', !isMatch);
                // Incrémenter si visible
                if (isMatch) {
                    visibleCount += 1;
                }
            });
            // Afficher le message vide si besoin
            if (noResults) {
                noResults.classList.toggle('is-visible', query !== '' && visibleCount === 0);
            }
        }
        // Écouter la saisie en temps réel
        searchInput.addEventListener('input', filterFaqItems);
        // Écouter la touche Entrée
        searchInput.addEventListener('keydown', function (event) {
            // Valider uniquement sur Entrée
            if (event.key === 'Enter') {
                event.preventDefault();
                filterFaqItems();
            }
        });
        // Clic sur le bouton recherche
        if (searchBtn) {
            searchBtn.addEventListener('click', function () {
                filterFaqItems();
                searchInput.focus();
            });
        }
    });
})();
