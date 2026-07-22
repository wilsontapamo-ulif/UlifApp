/**
 * admin_sidebar_toggle.js — Menu latéral admin (desktop) :
 * flèche haut-droite → réduit la largeur (icônes seules) avec animation douce.
 * Au rechargement : toujours large (état initial), pas de persistance.
 */
(function () {
    'use strict';

    var BODY_CLASS = 'ulif-admin-sidebar-collapsed';
    var LABEL_COLLAPSE = 'Réduire le menu';
    var LABEL_EXPAND = 'Agrandir le menu';

    function getSidebar() {
        return document.querySelector('[data-ulif-admin-sidebar]');
    }

    function getToggle() {
        return document.querySelector('[data-ulif-admin-sidebar-toggle]');
    }

    function isCollapsed() {
        return document.body.classList.contains(BODY_CLASS);
    }

    function syncToggleUi(toggle) {
        var collapsed = isCollapsed();
        var icon = toggle.querySelector('.fa');

        toggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        toggle.setAttribute('aria-label', collapsed ? LABEL_EXPAND : LABEL_COLLAPSE);
        toggle.setAttribute('title', collapsed ? LABEL_EXPAND : LABEL_COLLAPSE);

        if (icon) {
            icon.classList.toggle('fa-angle-left', !collapsed);
            icon.classList.toggle('fa-angle-right', collapsed);
        }
    }

    function setCollapsed(collapsed) {
        var toggle = getToggle();
        document.body.classList.toggle(BODY_CLASS, collapsed);
        if (toggle) {
            syncToggleUi(toggle);
        }
    }

    function initAdminSidebarToggle() {
        var sidebar = getSidebar();
        var toggle = getToggle();
        if (!sidebar || !toggle) {
            return;
        }

        /* Toujours démarrer large après un refresh / navigation. */
        setCollapsed(false);

        toggle.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            setCollapsed(!isCollapsed());
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAdminSidebarToggle);
    } else {
        initAdminSidebarToggle();
    }
})();
