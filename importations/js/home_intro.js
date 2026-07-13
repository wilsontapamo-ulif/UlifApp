/**
 * suzy tache mobapp 45 — Intro accueil :
 * hero visible → zone texte (gauche→droite) → visuel (droite→gauche).
 */
(function () {
    'use strict';

    var body = document.body;
    if (!body || !body.classList.contains('ulif-home-intro')) {
        return;
    }

    var heroZone = document.querySelector('.hero_enlango_zone');
    var heroVisual = document.querySelector('.hero_enlango_visual');
    var overlay = document.getElementById('ulif_home_intro_overlay');
    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var ZONE_DELAY_MS = 180;
    var VISUAL_DELAY_MS = 720;
    var DONE_DELAY_MS = 1500;

    function hideOverlay() {
        if (overlay) {
            overlay.style.display = 'none';
        }
    }

    function revealBlock(el) {
        if (!el) {
            return;
        }

        requestAnimationFrame(function () {
            el.classList.remove('ulif_hero_reveal--pending');
            el.classList.add('ulif_hero_reveal--visible');
        });
    }

    function finishIntro() {
        body.classList.add('ulif-home-intro-done');
        body.classList.remove('ulif-home-intro-staggering');

        if (heroZone) {
            heroZone.classList.remove('ulif_hero_reveal--pending');
            heroZone.classList.add('ulif_hero_reveal--visible');
        }

        if (heroVisual) {
            heroVisual.classList.remove('ulif_hero_reveal--pending');
            heroVisual.classList.add('ulif_hero_reveal--visible');
        }

        hideOverlay();

        if (typeof AOS !== 'undefined') {
            AOS.init({ once: true, duration: 700, easing: 'ease-out-cubic' });
        }
    }

    function runIntroSequence() {
        hideOverlay();
        body.classList.add('ulif-home-intro-staggering');

        if (heroZone) {
            heroZone.classList.add('ulif_hero_reveal--pending');
        }

        if (heroVisual) {
            heroVisual.classList.add('ulif_hero_reveal--pending');
        }

        if (reducedMotion) {
            finishIntro();
            return;
        }

        window.setTimeout(function () {
            revealBlock(heroZone);
        }, ZONE_DELAY_MS);

        window.setTimeout(function () {
            revealBlock(heroVisual);
        }, VISUAL_DELAY_MS);

        window.setTimeout(finishIntro, DONE_DELAY_MS);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runIntroSequence);
    } else {
        runIntroSequence();
    }
})();
