/**
 * suzy tache mobapp 45 — Drawer navigation mobile (slide depuis la gauche).
 */
(function () {
    'use strict';

    var drawer = document.getElementById('ulif_mobile_drawer');
    var menuBtn = document.getElementById('ulif_mobile_menu_btn');

    if (!drawer || !menuBtn) {
        return;
    }

    var backdrop = drawer.querySelector('.ulif_mobile_drawer__backdrop');
    var closeBtn = drawer.querySelector('.ulif_mobile_drawer__close');
    var panel = drawer.querySelector('.ulif_mobile_drawer__panel');
    var MOBILE_MAX = 991.98;

    function isMobileViewport() {
        return window.matchMedia('(max-width: ' + MOBILE_MAX + 'px)').matches;
    }

    function setOpen(isOpen) {
        drawer.classList.toggle('is-open', isOpen);
        drawer.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
        menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        document.body.classList.toggle('ulif-mobile-drawer-open', isOpen);

        if (isOpen) {
            closeBtn.focus();
        } else {
            menuBtn.focus();
        }
    }

    function openDrawer() {
        if (!isMobileViewport()) {
            return;
        }
        setOpen(true);
    }

    function closeDrawer() {
        setOpen(false);
    }

    function toggleDrawer() {
        if (drawer.classList.contains('is-open')) {
            closeDrawer();
        } else {
            openDrawer();
        }
    }

    menuBtn.addEventListener('click', toggleDrawer);

    if (backdrop) {
        backdrop.addEventListener('click', closeDrawer);
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeDrawer);
    }

    drawer.querySelectorAll('.ulif_mobile_drawer__link, .ulif_mobile_drawer__utility_link').forEach(function (link) {
        link.addEventListener('click', closeDrawer);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && drawer.classList.contains('is-open')) {
            closeDrawer();
        }
    });

    window.addEventListener('resize', function () {
        if (!isMobileViewport() && drawer.classList.contains('is-open')) {
            closeDrawer();
        }
    });
})();
