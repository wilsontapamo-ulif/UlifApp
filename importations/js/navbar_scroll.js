/**
 * suzy et ivan tache mobapp 45 — Navbar scroll style Meriaz :
 * transparente en haut, fond sombre + ombre au scroll.
 */
(function () {
    'use strict';

    var nav = document.querySelector('.menu_principal nav.navbar-custom');
    var spacer = document.querySelector('.ulif_header_flow_spacer');
    var SCROLL_THRESHOLD = 40;

    if (!nav) {
        return;
    }

    function updateHeaderSpacer() {
        if (!spacer) {
            return;
        }

        spacer.style.height = nav.offsetHeight + 'px';
    }

    function updateNavbarOnScroll() {
        var isScrolled = window.pageYOffset > SCROLL_THRESHOLD;

        nav.classList.toggle('ulif-navbar-scrolled', isScrolled);
        nav.classList.toggle('ulif-navbar-at-top', !isScrolled);
        updateHeaderSpacer();
    }

    function initNavbarScroll() {
        updateNavbarOnScroll();
        window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
        window.addEventListener('resize', updateHeaderSpacer);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initNavbarScroll);
    } else {
        initNavbarScroll();
    }
})();
