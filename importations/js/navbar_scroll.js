/**
 * suzy et ivan tache mobapp 45 — Navbar style Meriaz (toutes les pages) :
 * une seule barre fixe ; transparente en haut → fond foncé au scroll.
 */
(function () {
    'use strict';

    var nav = document.querySelector('.menu_principal nav.navbar-custom');
    var spacer = document.querySelector('.ulif_header_flow_spacer');
    var SCROLL_THRESHOLD = 8;

    if (!nav) {
        return;
    }

    function getScrollY() {
        return window.pageYOffset || document.documentElement.scrollTop || 0;
    }

    function updateHeaderSpacer() {
        if (spacer) {
            spacer.style.height = nav.offsetHeight + 'px';
        }
    }

    function updateNavbarOnScroll() {
        var isScrolled = getScrollY() > SCROLL_THRESHOLD;

        nav.classList.toggle('ulif-navbar-scrolled', isScrolled);
        nav.classList.toggle('ulif-navbar-at-top', !isScrolled);
    }

    function refreshNavbarState() {
        updateHeaderSpacer();
        updateNavbarOnScroll();
    }

    function initNavbarScroll() {
        refreshNavbarState();
        window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
        window.addEventListener('resize', updateHeaderSpacer);
        window.addEventListener('load', refreshNavbarState);

        if (document.body.classList.contains('ulif-home-intro')) {
            var introObserver = new MutationObserver(function () {
                if (document.body.classList.contains('ulif-home-intro-done')) {
                    refreshNavbarState();
                    introObserver.disconnect();
                }
            });

            introObserver.observe(document.body, {
                attributes: true,
                attributeFilter: ['class']
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initNavbarScroll);
    } else {
        initNavbarScroll();
    }
})();
