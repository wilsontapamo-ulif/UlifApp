/**
 * Page boutique — typewriter titre, reveal bas→haut, zoom lent au scroll
 */
(function () {
    'use strict';

    var TYPE_SPEED_MS = 52;
    var REVEAL_STEP_MS = 140;
    var REVEAL_START_MS = 220;

    function prefersReducedMotion() {
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }

    function initTypewriter(root) {
        var title = root.querySelector('[data-ulif-shop-typewriter]');
        if (!title) {
            return;
        }

        var text = title.getAttribute('data-ulif-shop-typewriter') || '';
        var textEl = title.querySelector('.ulif_shop_typewriter__text');
        var cursor = title.querySelector('.ulif_shop_typewriter__cursor');
        if (!textEl) {
            return;
        }

        if (prefersReducedMotion() || !text) {
            textEl.textContent = text;
            if (cursor) {
                cursor.style.display = 'none';
            }
            return;
        }

        textEl.textContent = '';
        title.classList.add('is-typing');
        var index = 0;

        function typeNext() {
            if (index >= text.length) {
                title.classList.remove('is-typing');
                title.classList.add('is-typed');
                return;
            }
            textEl.textContent += text.charAt(index);
            index += 1;
            window.setTimeout(typeNext, TYPE_SPEED_MS);
        }

        window.setTimeout(typeNext, 320);
    }

    function initLoadReveal(root) {
        var items = Array.prototype.slice.call(root.querySelectorAll('[data-ulif-shop-reveal]'));
        if (!items.length) {
            root.classList.add('is-ready');
            return;
        }

        root.classList.add('is-ready');

        if (prefersReducedMotion()) {
            items.forEach(function (el) {
                el.classList.add('is-visible');
            });
            return;
        }

        items.forEach(function (el, index) {
            window.setTimeout(function () {
                el.classList.add('is-visible');
            }, REVEAL_START_MS + (index * REVEAL_STEP_MS));
        });
    }

    function initSlowZoom(root) {
        var cards = root.querySelectorAll('[data-ulif-shop-zoom]');
        if (!cards.length || !('IntersectionObserver' in window) || prefersReducedMotion()) {
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-zooming');
                } else {
                    entry.target.classList.remove('is-zooming');
                }
            });
        }, {
            threshold: 0.25,
            rootMargin: '0px 0px -10% 0px'
        });

        cards.forEach(function (card) {
            observer.observe(card);
        });
    }

    function boot() {
        var root = document.querySelector('[data-ulif-shop]');
        if (!root) {
            return;
        }

        initTypewriter(root);
        initLoadReveal(root);
        initSlowZoom(root);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
