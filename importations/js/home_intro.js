/**
 * suzy et ivan tache mobapp 45 — Intro accueil :
 * panneau blanc monte → navbar + hero redescendent en un seul bloc (même vitesse que le panneau).
 */
(function () {
    'use strict';

    var body = document.body;
    if (!body || !body.classList.contains('ulif-home-intro')) {
        return;
    }

    var overlay = document.getElementById('ulif_home_intro_overlay');
    var heroSection = document.querySelector('.section_accueil_hero_v2');
    var navBar = document.querySelector('.menu_principal nav.navbar');
    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var OVERLAY_RISE_MS = 2800;
    var OVERLAY_FADE_MS = 900;

    function collectBlockItems() {
        var items = [];

        if (navBar) {
            items.push({ el: navBar, role: 'nav' });
        }

        if (heroSection) {
            items.push({ el: heroSection, role: 'hero' });
        }

        return items;
    }

    function resetBlockItems(items) {
        items.forEach(function (item) {
            var el = item.el;
            el.classList.remove(
                'ulif_home_intro_block',
                'ulif_home_intro_block--settled'
            );
            el.style.transform = '';
            el.style.transition = '';
        });

        body.style.removeProperty('--ulif-intro-drop-offset');
    }

    function finishIntro(items) {
        resetBlockItems(items);
        body.classList.add('ulif-home-intro-done');
        body.classList.remove(
            'ulif-home-intro-panel-rising',
            'ulif-home-intro-gradient-in',
            'ulif-home-intro-gradient-out',
            'ulif-home-intro-blocks-dropping'
        );

        if (typeof AOS !== 'undefined') {
            AOS.init({ once: true, duration: 700, easing: 'ease-out-cubic' });
        }
    }

    function skipIntro() {
        finishIntro([]);
    }

    if (reducedMotion || !overlay || !heroSection || !navBar) {
        skipIntro();
        return;
    }

    function setOverlayHeight() {
        var navBottom = navBar.getBoundingClientRect().bottom + window.pageYOffset;
        var heroBottom = heroSection.getBoundingClientRect().bottom + window.pageYOffset;
        overlay.style.height = Math.ceil(Math.max(navBottom, heroBottom)) + 'px';
    }

    function setBlockDropOffset() {
        var navTop = navBar.getBoundingClientRect().top;
        var heroBottom = heroSection.getBoundingClientRect().bottom;
        var dropOffset = Math.ceil(heroBottom - navTop);

        body.style.setProperty('--ulif-intro-drop-offset', dropOffset + 'px');
    }

    function prepareBlocksForDrop(items) {
        body.classList.add('ulif-home-intro-blocks-dropping');
        setBlockDropOffset();

        items.forEach(function (item) {
            item.el.classList.add('ulif_home_intro_block');
            item.el.style.transition = 'none';
        });

        void body.offsetHeight;

        items.forEach(function (item) {
            item.el.style.transition = '';
        });
    }

    function revealBlocksTogether(items) {
        items.forEach(function (item) {
            item.el.classList.add('ulif_home_intro_block--settled');
        });
    }

    function startContentReveal(items) {
        body.classList.remove('ulif-home-intro-panel-rising');
        prepareBlocksForDrop(items);

        requestAnimationFrame(function () {
            revealBlocksTogether(items);

            var fadeOutStart = OVERLAY_RISE_MS;

            window.setTimeout(function () {
                body.classList.add('ulif-home-intro-gradient-out');
            }, fadeOutStart);

            window.setTimeout(function () {
                finishIntro(items);
            }, fadeOutStart + OVERLAY_FADE_MS);
        });
    }

    function waitForOverlayRaised(callback) {
        var completed = false;

        function finish() {
            if (completed) {
                return;
            }
            completed = true;
            overlay.removeEventListener('transitionend', onTransitionEnd);
            callback();
        }

        function onTransitionEnd(event) {
            if (event.target === overlay && event.propertyName === 'transform') {
                finish();
            }
        }

        overlay.addEventListener('transitionend', onTransitionEnd);
        window.setTimeout(finish, OVERLAY_RISE_MS + 40);
    }

    function runIntroSequence() {
        var items = collectBlockItems();
        setOverlayHeight();

        requestAnimationFrame(function () {
            body.classList.add('ulif-home-intro-panel-rising');
            body.classList.add('ulif-home-intro-gradient-in');

            waitForOverlayRaised(function () {
                startContentReveal(items);
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runIntroSequence);
    } else {
        runIntroSequence();
    }

    window.addEventListener('resize', function () {
        if (!body.classList.contains('ulif-home-intro-done')) {
            setOverlayHeight();
            if (body.classList.contains('ulif-home-intro-blocks-dropping')) {
                setBlockDropOffset();
            }
        }
    });
})();
