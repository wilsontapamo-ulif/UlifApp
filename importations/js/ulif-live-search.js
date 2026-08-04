(function () {
    'use strict';

    function initializeLiveSearch(liveSearchForm) {
        if (!liveSearchForm || liveSearchForm.getAttribute('data-live-search-ready') === 'true') { return; }
        liveSearchForm.setAttribute('data-live-search-ready', 'true');

        var searchInput = liveSearchForm.querySelector('input[type="search"]');
        var searchPanel = liveSearchForm.querySelector('.ulif-search-panel');
        var searchList = liveSearchForm.querySelector('.ulif-search-list');
        var searchStatus = liveSearchForm.querySelector('.ulif-search-status');
        var searchCount = liveSearchForm.querySelector('.ulif-search-count');
        var searchAllButton = liveSearchForm.querySelector('.ulif-search-all');
        var searchEndpoint = liveSearchForm.getAttribute('data-search-endpoint');
        var fallbackImage = liveSearchForm.getAttribute('data-fallback-image');

        if (!searchInput || !searchPanel || !searchList || !searchStatus || !searchCount || !searchAllButton || !searchEndpoint) { return; }

        var searchTimer = null;
        var searchController = null;
        var searchRequestId = 0;
        var searchOptions = [];
        var activeSearchIndex = -1;

        function setSearchOpen(isOpen) {
            searchPanel.hidden = !isOpen;
            searchInput.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (!isOpen) {
                searchInput.removeAttribute('aria-activedescendant');
                activeSearchIndex = -1;
            }
        }

        function renderSearchFeedback(message, isLoading) {
            searchList.textContent = '';
            searchOptions = [];
            activeSearchIndex = -1;
            var feedback = document.createElement('div');
            feedback.className = 'ulif-search-feedback';
            if (isLoading) {
                var loader = document.createElement('span');
                loader.className = 'ulif-search-loader';
                loader.setAttribute('aria-hidden', 'true');
                feedback.appendChild(loader);
            }
            var copy = document.createElement('span');
            copy.textContent = message;
            feedback.appendChild(copy);
            searchList.appendChild(feedback);
        }

        function appendHighlightedText(host, value, query) {
            var textValue = String(value || '');
            var position = textValue.toLocaleLowerCase().indexOf(query.toLocaleLowerCase());
            if (position < 0) {
                host.textContent = textValue;
                return;
            }
            host.appendChild(document.createTextNode(textValue.slice(0, position)));
            var mark = document.createElement('mark');
            mark.textContent = textValue.slice(position, position + query.length);
            host.appendChild(mark);
            host.appendChild(document.createTextNode(textValue.slice(position + query.length)));
        }

        function renderSearchResults(results, query) {
            searchList.textContent = '';
            searchOptions = [];
            activeSearchIndex = -1;

            if (!results.length) {
                searchStatus.textContent = 'Aucun module trouvé pour « ' + query + ' »';
                searchCount.textContent = '0 résultat';
                renderSearchFeedback('Essayez un autre nom de module ou une catégorie.', false);
                searchAllButton.hidden = true;
                return;
            }

            searchStatus.textContent = 'Suggestions pour « ' + query + ' »';
            searchCount.textContent = results.length + (results.length === 1 ? ' résultat' : ' résultats');
            searchAllButton.hidden = false;

            results.forEach(function (result, index) {
                var link = document.createElement('a');
                link.className = 'ulif-search-item';
                link.href = result.url;
                link.id = searchPanel.id + '-option-' + index;
                link.setAttribute('role', 'option');
                link.setAttribute('aria-selected', 'false');

                var picture = document.createElement('img');
                picture.src = result.image || fallbackImage;
                picture.alt = '';
                picture.loading = 'lazy';
                picture.addEventListener('error', function () {
                    if (fallbackImage && picture.src !== fallbackImage) { picture.src = fallbackImage; }
                });

                var copy = document.createElement('span');
                copy.className = 'ulif-search-item-copy';
                var title = document.createElement('strong');
                appendHighlightedText(title, result.title, query);
                var categories = document.createElement('small');
                appendHighlightedText(categories, (result.categories || []).join(' · ') || 'Formation ulif.app', query);
                var access = document.createElement('span');
                access.className = 'ulif-search-item-access';
                access.textContent = result.access || 'Formation';
                copy.appendChild(title);
                copy.appendChild(categories);
                copy.appendChild(access);

                var arrow = document.createElement('span');
                arrow.className = 'ulif-search-item-arrow';
                arrow.setAttribute('aria-hidden', 'true');
                arrow.textContent = '→';

                link.appendChild(picture);
                link.appendChild(copy);
                link.appendChild(arrow);
                searchList.appendChild(link);
                searchOptions.push(link);
            });
        }

        function selectSearchOption(index) {
            if (!searchOptions.length) { return; }
            activeSearchIndex = (index + searchOptions.length) % searchOptions.length;
            searchOptions.forEach(function (option, optionIndex) {
                var isActive = optionIndex === activeSearchIndex;
                option.classList.toggle('is-active', isActive);
                option.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });
            searchInput.setAttribute('aria-activedescendant', searchOptions[activeSearchIndex].id);
            searchOptions[activeSearchIndex].scrollIntoView({ block: 'nearest' });
        }

        function runLiveSearch() {
            var query = searchInput.value.trim();
            window.clearTimeout(searchTimer);
            if (searchController) { searchController.abort(); }

            if (!query) {
                setSearchOpen(false);
                searchAllButton.hidden = true;
                return;
            }

            setSearchOpen(true);
            searchStatus.textContent = 'Recherche en cours…';
            searchCount.textContent = '';
            searchAllButton.hidden = true;
            renderSearchFeedback('Nous cherchons les modules les plus proches.', true);

            searchTimer = window.setTimeout(function () {
                var requestId = ++searchRequestId;
                searchController = window.AbortController ? new AbortController() : null;
                fetch(searchEndpoint + '?q=' + encodeURIComponent(query), {
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json' },
                    signal: searchController ? searchController.signal : undefined
                })
                    .then(function (response) {
                        if (!response.ok) { throw new Error('Search request failed'); }
                        return response.json();
                    })
                    .then(function (payload) {
                        if (requestId !== searchRequestId || searchInput.value.trim() !== query) { return; }
                        renderSearchResults(Array.isArray(payload.results) ? payload.results : [], query);
                    })
                    .catch(function (error) {
                        if (error.name === 'AbortError' || requestId !== searchRequestId) { return; }
                        searchStatus.textContent = 'La recherche instantanée est indisponible';
                        searchCount.textContent = '';
                        renderSearchFeedback('Validez avec Entrée pour lancer la recherche complète.', false);
                        searchAllButton.hidden = false;
                    });
            }, 220);
        }

        searchInput.addEventListener('input', runLiveSearch);
        searchInput.addEventListener('focus', function () {
            if (searchInput.value.trim()) { runLiveSearch(); }
        });
        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                selectSearchOption(activeSearchIndex + 1);
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                selectSearchOption(activeSearchIndex < 0 ? searchOptions.length - 1 : activeSearchIndex - 1);
            } else if (event.key === 'Enter' && activeSearchIndex >= 0) {
                event.preventDefault();
                searchOptions[activeSearchIndex].click();
            } else if (event.key === 'Escape') {
                setSearchOpen(false);
            }
        });
        liveSearchForm.addEventListener('submit', function (event) {
            if (!searchInput.value.trim()) { event.preventDefault(); }
        });
        document.addEventListener('click', function (event) {
            if (!liveSearchForm.contains(event.target)) { setSearchOpen(false); }
        });
    }

    function bootLiveSearch() {
        var liveSearchForms = document.querySelectorAll('[data-live-search]');
        Array.prototype.forEach.call(liveSearchForms, initializeLiveSearch);

        document.addEventListener('keydown', function (event) {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                var visibleSearchInput = Array.prototype.find.call(liveSearchForms, function (form) {
                    return form.offsetParent !== null;
                });
                if (visibleSearchInput) {
                    event.preventDefault();
                    visibleSearchInput.querySelector('input[type="search"]').focus();
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootLiveSearch, { once: true });
    } else {
        bootLiveSearch();
    }
}());
