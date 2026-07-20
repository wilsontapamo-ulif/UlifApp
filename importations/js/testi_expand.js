/**
 * Landing — Témoignages : déroule / replie le texte inline (sans modale).
 * Le texte complet scroll dans une hauteur fixe (.is-open) pour ne pas agrandir la section.
 */
(function () {
    'use strict';

    function toggleTestimonialText(button) {
        var bubbleText = button.closest('.ulif_testi_timeline__bubble-text');
        if (!bubbleText) {
            return;
        }

        var excerpt = bubbleText.querySelector('.ulif_testi_timeline__excerpt');
        var full = bubbleText.querySelector('.ulif_testi_timeline__full');
        if (!excerpt || !full) {
            return;
        }

        var isExpanded = button.getAttribute('aria-expanded') === 'true';

        if (isExpanded) {
            full.setAttribute('hidden', 'hidden');
            excerpt.removeAttribute('hidden');
            button.setAttribute('aria-expanded', 'false');
            button.classList.remove('is-expanded');
            bubbleText.classList.remove('is-open');
            button.setAttribute('aria-label', 'Lire la suite');
            return;
        }

        excerpt.setAttribute('hidden', 'hidden');
        full.removeAttribute('hidden');
        button.setAttribute('aria-expanded', 'true');
        button.classList.add('is-expanded');
        bubbleText.classList.add('is-open');
        button.setAttribute('aria-label', 'Réduire');
    }

    function initTestiExpand() {
        document.addEventListener('click', function (event) {
            var button = event.target.closest('.ulif_testi_timeline__more');
            if (!button) {
                return;
            }

            event.preventDefault();
            toggleTestimonialText(button);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTestiExpand);
    } else {
        initTestiExpand();
    }
})();
