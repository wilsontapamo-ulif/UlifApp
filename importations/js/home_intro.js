/**
 * Intro accueil :
 * 1) navbar tout de suite (haut → bas, fondue)
 * 2) titre mot à mot (bas → haut)
 * 3) vidéo + sous-titre ensemble, vers la fin du titre
 * 4) bouton + stats
 */
(function () {
    'use strict';

    var body = document.body;
    if (!body || !body.classList.contains('ulif-home-intro')) {
        return;
    }

    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var overlay = document.getElementById('ulif_home_intro_overlay');

    /* Navbar immédiatement ; hero démarre après la fin de son entrée. */
    var NAV_DELAY_MS = 0;
    var TITLE_START_MS = 1450;
    var WORD_STAGGER_MS = 200;
    var VIDEO_AT_TITLE_RATIO = 0.72;
    var CTA_AFTER_TITLE_MS = 420;
    var TRANSITION_MS = 1700;
    var DONE_BUFFER_MS = 450;

    function hideOverlay() {
        if (overlay) {
            overlay.style.display = 'none';
        }
    }

    function isVisible(el) {
        if (!el) {
            return false;
        }

        var style = window.getComputedStyle(el);
        return style.display !== 'none' && style.visibility !== 'hidden' && el.getClientRects().length > 0;
    }

    function reveal(el) {
        if (!el) {
            return;
        }

        requestAnimationFrame(function () {
            el.classList.add('ulif_home_intro_item--visible');
        });
    }

    function prepareItem(el, fromClass) {
        if (!el) {
            return;
        }

        el.classList.add('ulif_home_intro_item');
        if (fromClass) {
            el.classList.add(fromClass);
        }
    }

    /**
     * Pose les états de départ sans transition, force un reflow,
     * puis active les transitions.
     */
    function armIntroTransitions() {
        void body.offsetHeight;
        body.classList.add('ulif-home-intro-armed');
    }

    function getVisibleTitle() {
        var titles = document.querySelectorAll('.hero_enlango_title');
        var i;

        for (i = 0; i < titles.length; i += 1) {
            if (isVisible(titles[i])) {
                return titles[i];
            }
        }

        return titles.length ? titles[0] : null;
    }

    function getTitleRevealItems(titleEl) {
        if (!titleEl) {
            return [];
        }

        var items = [];
        var children = titleEl.children;
        var i;
        var child;

        for (i = 0; i < children.length; i += 1) {
            child = children[i];
            if (
                child.classList.contains('ulif_home_intro_word')
                || child.classList.contains('ulif_home_intro_avatars')
            ) {
                items.push(child);
            }
        }

        return items;
    }

    function finishIntro() {
        body.classList.add('ulif-home-intro-done');
        body.classList.remove('ulif-home-intro-staggering', 'ulif-home-intro-armed');
        hideOverlay();

        window.setTimeout(function () {
            if (typeof AOS !== 'undefined') {
                /* once: false — rejoue à chaque entrée dans le viewport (hors catégories/cours gérés séparément). */
                AOS.init({ once: false, duration: 700, easing: 'ease-out-cubic' });
            }
        }, 80);
    }

    function runIntroSequence() {
        var navbar = document.querySelector('.menu_principal nav.navbar');
        var titleEl = getVisibleTitle();
        var titleItems = getTitleRevealItems(titleEl);
        var subtitle = document.querySelector('.hero_enlango_subtitle');
        var visual = document.querySelector('.hero_enlango_visual');
        var cta = document.querySelector('.hero_cta_wrap');
        var stats = document.querySelector('.hero_stats_row');
        var videoStarted = false;
        var lastTitleRevealAt = TITLE_START_MS;
        var ctaRevealAt;
        var finishAt;
        var i;
        var videoAtIndex;

        hideOverlay();
        body.classList.add('ulif-home-intro-staggering');

        prepareItem(navbar, 'ulif_home_intro_item--from-top');
        if (navbar) {
            navbar.classList.add('ulif_home_intro_item--nav');
        }

        for (i = 0; i < titleItems.length; i += 1) {
            prepareItem(titleItems[i], 'ulif_home_intro_item--from-bottom');
            titleItems[i].classList.add('ulif_home_intro_item--hero');
        }

        prepareItem(subtitle, 'ulif_home_intro_item--from-bottom');
        prepareItem(visual, 'ulif_home_intro_item--from-bottom');
        if (visual) {
            visual.classList.add('ulif_home_intro_item--hero-video');
        }
        prepareItem(cta, 'ulif_home_intro_item--from-bottom');
        prepareItem(stats, 'ulif_home_intro_item--from-bottom');

        if (reducedMotion) {
            [navbar, subtitle, visual, cta, stats].concat(titleItems).forEach(function (el) {
                if (el) {
                    el.classList.add('ulif_home_intro_item--visible');
                }
            });
            finishIntro();
            return;
        }

        armIntroTransitions();

        /* Double rAF : garantit que opacity/transform de départ + transition armed
           sont peints avant le reveal (sinon la navbar peut snaper sans fondue). */
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                window.setTimeout(function () {
                    reveal(navbar);
                }, NAV_DELAY_MS);
            });
        });

        videoAtIndex = Math.max(0, Math.floor(titleItems.length * VIDEO_AT_TITLE_RATIO) - 1);

        for (i = 0; i < titleItems.length; i += 1) {
            (function (item, index) {
                var at = TITLE_START_MS + (index * WORD_STAGGER_MS);
                lastTitleRevealAt = at;

                window.setTimeout(function () {
                    reveal(item);

                    if (!videoStarted && index >= videoAtIndex) {
                        videoStarted = true;
                        reveal(visual);
                        reveal(subtitle);
                    }
                }, at);
            })(titleItems[i], i);
        }

        if (!titleItems.length) {
            window.setTimeout(function () {
                reveal(visual);
                reveal(subtitle);
            }, TITLE_START_MS);
            lastTitleRevealAt = TITLE_START_MS;
        }

        ctaRevealAt = lastTitleRevealAt + CTA_AFTER_TITLE_MS;

        window.setTimeout(function () {
            if (!videoStarted) {
                videoStarted = true;
                reveal(visual);
                reveal(subtitle);
            }
            reveal(cta);
            reveal(stats);
        }, ctaRevealAt);

        finishAt = ctaRevealAt + TRANSITION_MS + DONE_BUFFER_MS;
        window.setTimeout(finishIntro, finishAt);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runIntroSequence);
    } else {
        runIntroSequence();
    }
})();
