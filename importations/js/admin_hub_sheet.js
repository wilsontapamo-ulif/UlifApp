/**
 * admin_hub_sheet.js — Hub « + » bottom nav admin :
 * ouvre un panneau type notification ; bordure orange qui se consomme
 * (comme la progress toast) ; disparaît automatiquement à la fin si aucun clic.
 */
(function () {
    'use strict';

    var DURATION_MS = 5500;
    var hideTimer = null;

    function getSheet() {
        return document.getElementById('ulif_admin_hub_sheet');
    }

    function getTrigger() {
        return document.querySelector('[data-ulif-admin-hub-trigger]');
    }

    function clearHideTimer() {
        if (hideTimer !== null) {
            window.clearTimeout(hideTimer);
            hideTimer = null;
        }
    }

    function closeSheet() {
        var sheet = getSheet();
        var trigger = getTrigger();
        if (!sheet) {
            return;
        }

        clearHideTimer();
        sheet.classList.remove('is-open');
        sheet.classList.add('is-leaving');
        sheet.setAttribute('aria-hidden', 'true');

        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
            trigger.classList.remove('is-open');
        }

        window.setTimeout(function () {
            sheet.classList.remove('is-leaving');
            sheet.hidden = true;
            sheet.style.visibility = '';
        }, 420);
    }

    function openSheet() {
        var sheet = getSheet();
        var trigger = getTrigger();
        if (!sheet) {
            return;
        }

        clearHideTimer();
        sheet.hidden = false;
        sheet.classList.remove('is-leaving');
        // Relance l’animation de bordure à chaque ouverture.
        sheet.classList.remove('is-open');
        void sheet.offsetWidth;
        sheet.classList.add('is-open');
        sheet.setAttribute('aria-hidden', 'false');

        if (trigger) {
            trigger.setAttribute('aria-expanded', 'true');
            trigger.classList.add('is-open');
        }

        hideTimer = window.setTimeout(closeSheet, DURATION_MS);
    }

    function toggleSheet(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        var sheet = getSheet();
        if (!sheet) {
            return;
        }

        if (sheet.classList.contains('is-open') && !sheet.hidden) {
            closeSheet();
            return;
        }

        openSheet();
    }

    function initAdminHubSheet() {
        var trigger = getTrigger();
        var sheet = getSheet();
        if (!trigger || !sheet) {
            return;
        }

        trigger.addEventListener('click', toggleSheet);

        sheet.addEventListener('click', function (event) {
            // Clic sur un lien menu : laisse la navigation se faire.
            if (event.target.closest('a[href]')) {
                clearHideTimer();
                return;
            }
        });

        document.addEventListener('click', function (event) {
            if (!sheet.classList.contains('is-open') || sheet.hidden) {
                return;
            }

            if (event.target.closest('#ulif_admin_hub_sheet') || event.target.closest('[data-ulif-admin-hub-trigger]')) {
                return;
            }

            closeSheet();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && sheet.classList.contains('is-open')) {
                closeSheet();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAdminHubSheet);
    } else {
        initAdminHubSheet();
    }
})();
