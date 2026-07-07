/**
 * suzy et ivan tache mobapp 45 — Animation intro accueil :
 * menu descend du haut ; titre mot par mot + hero montent du bas ; vidéo en douceur.
 */
(function () {
    'use strict';

    var body = document.body;
    if (!body || !body.classList.contains('ulif-home-intro')) {
        return;
    }

    var overlay = document.getElementById('ulif_home_intro_overlay');
    var heroSection = document.querySelector('.section_accueil_hero_v2');
    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var NAV_STAGGER_MS = 40;
    var WORD_STAGGER_MS = 105;
    var HERO_STAGGER_MS = 55;

    function isVisible(el) {
        if (!el) {
            return false;
        }
        var style = window.getComputedStyle(el);
        return style.display !== 'none' && style.visibility !== 'hidden' && el.getClientRects().length > 0;
    }

    function getVisibleHeroTitle() {
        var titles = document.querySelectorAll('.section_accueil_hero_v2 .hero_enlango_title');
        for (var i = 0; i < titles.length; i++) {
            if (isVisible(titles[i])) {
                return titles[i];
            }
        }
        return null;
    }

    function addItem(items, el, group) {
        if (!el || !isVisible(el)) {
            return;
        }
        items.push({ el: el, group: group });
    }

    function collectStaggerItems() {
        var items = [];
        var visibleTitle = getVisibleHeroTitle();

        addItem(items, document.querySelector('.menu_principal .navbar-brand'), 'nav');

        document.querySelectorAll('#liste_item > .nav-item').forEach(function (navItem) {
            addItem(items, navItem, 'nav');
        });

        addItem(items, document.querySelector('.menu_principal .mobile_header_actions'), 'nav');

        if (visibleTitle) {
            visibleTitle.querySelectorAll('.ulif_home_intro_word').forEach(function (wordEl) {
                addItem(items, wordEl, 'hero-word');
            });

            addItem(items, visibleTitle.querySelector('.ulif_home_intro_avatars'), 'hero');
        }

        addItem(items, document.querySelector('.section_accueil_hero_v2 .hero_enlango_subtitle'), 'hero');
        addItem(items, document.querySelector('.section_accueil_hero_v2 .hero_cta_wrap'), 'hero');

        document.querySelectorAll('.section_accueil_hero_v2 .hero_stat_item').forEach(function (stat) {
            addItem(items, stat, 'hero');
        });

        addItem(items, document.querySelector('.section_accueil_hero_v2 .hero_video_frame'), 'hero-video');
        addItem(items, document.querySelector('.section_accueil_hero_v2 .hero_float_badges_top'), 'hero');
        addItem(items, document.querySelector('.section_accueil_hero_v2 .hero_float_card_bottom'), 'hero');

        return items;
    }

    function resetIntroItems(items) {
        items.forEach(function (item) {
            var el = item.el;
            el.classList.remove(
                'ulif_home_intro_item',
                'ulif_home_intro_item--visible',
                'ulif_home_intro_item--from-top',
                'ulif_home_intro_item--from-bottom',
                'ulif_home_intro_item--nav',
                'ulif_home_intro_item--hero',
                'ulif_home_intro_item--hero-video'
            );
            el.style.opacity = '';
            el.style.transform = '';
            el.style.transition = '';
        });
    }

    function finishIntro(items) {
        resetIntroItems(items);
        body.classList.add('ulif-home-intro-done');
        body.classList.remove(
            'ulif-home-intro-gradient-in',
            'ulif-home-intro-gradient-out',
            'ulif-home-intro-staggering'
        );

        if (typeof AOS !== 'undefined') {
            AOS.init({ once: true, duration: 700, easing: 'ease-out-cubic' });
        }
    }

    function skipIntro() {
        finishIntro([]);
    }

    if (reducedMotion || !overlay || !heroSection) {
        skipIntro();
        return;
    }

    function setOverlayHeight() {
        var heroBottom = heroSection.getBoundingClientRect().bottom + window.pageYOffset;
        overlay.style.height = Math.ceil(heroBottom) + 'px';
    }

    function prepareItemsForStagger(items) {
        body.classList.add('ulif-home-intro-staggering');

        items.forEach(function (item) {
            var el = item.el;
            el.classList.add('ulif_home_intro_item');

            if (item.group === 'nav') {
                el.classList.add('ulif_home_intro_item--from-top', 'ulif_home_intro_item--nav');
            } else {
                el.classList.add('ulif_home_intro_item--from-bottom', 'ulif_home_intro_item--hero');
                if (item.group === 'hero-video') {
                    el.classList.add('ulif_home_intro_item--hero-video');
                }
            }

            el.style.transition = 'none';
            el.style.opacity = '0';
        });

        void body.offsetHeight;

        items.forEach(function (item) {
            item.el.style.transition = '';
        });
    }

    function getItemDelay(item, counters) {
        if (item.group === 'nav') {
            var navDelay = counters.nav * NAV_STAGGER_MS;
            counters.nav += 1;
            return navDelay;
        }

        var base = counters.nav * NAV_STAGGER_MS;

        if (item.group === 'hero-word') {
            var wordDelay = base + counters.word * WORD_STAGGER_MS;
            counters.word += 1;
            return wordDelay;
        }

        var heroDelay = base + counters.word * WORD_STAGGER_MS + counters.hero * HERO_STAGGER_MS;
        counters.hero += 1;
        return heroDelay;
    }

    function computeLastDelay(items) {
        var counters = { nav: 0, word: 0, hero: 0 };
        var lastDelay = 0;

        items.forEach(function (item) {
            lastDelay = getItemDelay(item, counters);
        });

        return lastDelay;
    }

    function revealItemsStaggered(items) {
        var counters = { nav: 0, word: 0, hero: 0 };

        items.forEach(function (item) {
            var delay = getItemDelay(item, counters);

            window.setTimeout(function () {
                item.el.classList.add('ulif_home_intro_item--visible');
            }, delay);
        });
    }

    function runIntroSequence() {
        var items = collectStaggerItems();
        setOverlayHeight();
        prepareItemsForStagger(items);

        requestAnimationFrame(function () {
            body.classList.add('ulif-home-intro-gradient-in');
            revealItemsStaggered(items);
            var lastReveal = computeLastDelay(items);
            var fadeOutStart = lastReveal + 420;

            window.setTimeout(function () {
                body.classList.add('ulif-home-intro-gradient-out');
            }, fadeOutStart);

            window.setTimeout(function () {
                finishIntro(items);
            }, fadeOutStart + 550);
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
        }
    });
})();
