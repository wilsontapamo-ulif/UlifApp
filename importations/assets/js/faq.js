/**
 * ticket : MOBAPP-30
 * Nom : Ivan asegning
 * Recherche fluide pour la page FAQ publique ulif.app
 */
(function () {
    document.addEventListener('DOMContentLoaded', function () {
        var searchInput = document.getElementById('ulif_faq_page_search_input');
        var searchBtn = document.getElementById('ulif_faq_page_search_btn');
        var faqList = document.getElementById('ulif_faq_page_list');
        var noResults = document.getElementById('ulif_faq_page_no_results');

        if (!searchInput || !faqList) {
            return;
        }

        var faqItems = faqList.querySelectorAll('.ulif_faq_item');

        function filterFaqItems() {
            var query = searchInput.value.trim().toLowerCase();
            var visibleCount = 0;

            faqItems.forEach(function (item) {
                var searchText = (item.getAttribute('data-faq-search-text') || '').toLowerCase();
                var isMatch = query === '' || searchText.indexOf(query) !== -1;
                item.classList.toggle('is-hidden', !isMatch);
                if (isMatch) {
                    visibleCount += 1;
                }
            });

            if (noResults) {
                noResults.classList.toggle('is-visible', query !== '' && visibleCount === 0);
            }
        }

        searchInput.addEventListener('input', filterFaqItems);
        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                filterFaqItems();
            }
        });

        if (searchBtn) {
            searchBtn.addEventListener('click', function () {
                filterFaqItems();
                searchInput.focus();
            });
        }
    });
})();
