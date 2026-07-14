/**
 * suzy tache mobapp 45 — Animations hero accueil :
 * typewriter (boucle setTimeout stable), compteurs et autoplay YouTube.
 */
(function () {
    'use strict';

    var TYPE_SPEED_MS = 95;
    var DELETE_SPEED_MS = 65;
    var HOLD_FULL_MS = 2200;
    var HOLD_EMPTY_MS = 450;
    var COUNTER_TOTAL_MS = 750;
    var YOUTUBE_VIDEO_ID = 'rbR_hhP7QX4';

    function isVisible(el) {
        if (!el) {
            return false;
        }

        var style = window.getComputedStyle(el);
        return style.display !== 'none' && style.visibility !== 'hidden' && el.getClientRects().length > 0;
    }

    function whenHeroReady(callback) {
        var body = document.body;

        function run() {
            callback();
        }

        if (!body || !body.classList.contains('ulif-home-intro')) {
            run();
            return;
        }

        if (body.classList.contains('ulif-home-intro-done')) {
            run();
            return;
        }

        var observer = new MutationObserver(function () {
            if (body.classList.contains('ulif-home-intro-done')) {
                observer.disconnect();
                run();
            }
        });

        observer.observe(body, {
            attributes: true,
            attributeFilter: ['class']
        });
    }

    function getVisibleCycleTypewriterWords() {
        var words = document.querySelectorAll('.hero_typewriter_cycle[data-typewriter-words]');
        var visible = [];

        words.forEach(function (wordEl) {
            var title = wordEl.closest('.hero_enlango_title');
            var slot = wordEl.closest('.hero_typewriter_slot');

            /* Visibilité du titre (pas du span clipé) : plus fiable sur mobile. */
            if ((title && isVisible(title)) || (slot && isVisible(slot)) || isVisible(wordEl)) {
                visible.push(wordEl);
            }
        });

        return visible;
    }

    function parseJsonAttribute(el, attributeName, fallback) {
        try {
            return JSON.parse(el.getAttribute(attributeName) || '[]');
        } catch (error) {
            return fallback;
        }
    }

    /**
     * Boucle typewriter basée sur setTimeout (évite les chaînes de Promises
     * qui peuvent s'interrompre après de nombreux cycles).
     * Le layout est figé côté CSS via .hero_typewriter_slot / .hero_typewriter_sizer.
     */
    function runCycleTypewriterLoop(wordEl) {
        var words = parseJsonAttribute(wordEl, 'data-typewriter-words', []);
        var cancelled = false;
        var wordIndex = 0;
        var timerId = null;

        if (!words.length) {
            return;
        }

        wordEl.classList.add('hero_typewriter_active');
        wordEl.textContent = words[0];

        wordEl.heroTypewriterCancelled = function () {
            cancelled = true;
            if (timerId !== null) {
                window.clearTimeout(timerId);
                timerId = null;
            }
        };

        function schedule(fn, delay) {
            if (cancelled) {
                return;
            }

            timerId = window.setTimeout(function () {
                timerId = null;
                if (!cancelled) {
                    fn();
                }
            }, delay);
        }

        function holdFull() {
            schedule(startDelete, HOLD_FULL_MS);
        }

        function startDelete() {
            var fullText = words[wordIndex];
            var current = fullText;

            function deleteStep() {
                if (cancelled) {
                    return;
                }

                if (current.length === 0) {
                    schedule(startTypeNext, HOLD_EMPTY_MS);
                    return;
                }

                current = current.slice(0, -1);
                /* Garde un caractère invisible quand vide pour ancrer le curseur sur la baseline. */
                wordEl.textContent = current.length ? current : '\u200B';
                schedule(deleteStep, DELETE_SPEED_MS);
            }

            deleteStep();
        }

        function startTypeNext() {
            wordIndex = (wordIndex + 1) % words.length;
            var nextText = words[wordIndex];
            var current = '';

            function typeStep() {
                if (cancelled) {
                    return;
                }

                if (current.length >= nextText.length) {
                    holdFull();
                    return;
                }

                current = nextText.slice(0, current.length + 1);
                wordEl.textContent = current;
                schedule(typeStep, TYPE_SPEED_MS);
            }

            typeStep();
        }

        holdFull();
    }

    function initTypewriter() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        var words = getVisibleCycleTypewriterWords();

        words.forEach(function (wordEl) {
            if (typeof wordEl.heroTypewriterCancelled === 'function') {
                wordEl.heroTypewriterCancelled();
            }

            runCycleTypewriterLoop(wordEl);
        });
    }

    function formatCounterValue(value, suffix) {
        var rounded = Math.round(value);

        if (suffix === '%') {
            return rounded + suffix;
        }

        if (suffix === '+') {
            return rounded + suffix;
        }

        return String(rounded);
    }

    function animateCounter(el) {
        var target = parseInt(el.getAttribute('data-count-target'), 10);
        var suffix = el.getAttribute('data-count-suffix') || '';

        if (isNaN(target) || target < 0) {
            return;
        }

        var current = 0;
        var stepMs = Math.max(35, Math.round(COUNTER_TOTAL_MS / Math.max(target, 1)));

        el.textContent = formatCounterValue(0, suffix);

        var timer = window.setInterval(function () {
            current += 1;

            if (current >= target) {
                current = target;
                window.clearInterval(timer);
            }

            el.textContent = formatCounterValue(current, suffix);
        }, stepMs);
    }

    function initCounters() {
        var counters = document.querySelectorAll('.hero_stat_value[data-count-target]');

        counters.forEach(function (counterEl, index) {
            window.setTimeout(function () {
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    var target = parseInt(counterEl.getAttribute('data-count-target'), 10);
                    var suffix = counterEl.getAttribute('data-count-suffix') || '';
                    counterEl.textContent = formatCounterValue(target, suffix);
                    return;
                }

                counterEl.textContent = formatCounterValue(0, counterEl.getAttribute('data-count-suffix') || '');
                animateCounter(counterEl);
            }, index * 60);
        });
    }

    function buildYouTubeAutoplaySrc(videoId) {
        var id = videoId || YOUTUBE_VIDEO_ID;
        var params = [
            'autoplay=1',
            'mute=1',
            'playsinline=1',
            'rel=0',
            'enablejsapi=1',
            'modestbranding=1'
        ];

        return 'https://www.youtube.com/embed/' + id + '?' + params.join('&');
    }

    function initYouTubeAutoplay() {
        var iframe = document.querySelector('.hero_cadre_video');

        if (!iframe) {
            return;
        }

        iframe.src = buildYouTubeAutoplaySrc();
    }

    function initWorksVideoAutoplay() {
        var iframe = document.querySelector('.ulif_works_video[data-ulif-works-video]');

        if (!iframe) {
            return;
        }

        var videoId = iframe.getAttribute('data-ulif-works-video');

        if (!videoId) {
            return;
        }

        function applyAutoplay() {
            iframe.src = buildYouTubeAutoplaySrc(videoId);
        }

        applyAutoplay();

        if (document.body.classList.contains('ulif-home-intro')) {
            var introObserver = new MutationObserver(function () {
                if (document.body.classList.contains('ulif-home-intro-done')) {
                    applyAutoplay();
                    introObserver.disconnect();
                }
            });

            introObserver.observe(document.body, {
                attributes: true,
                attributeFilter: ['class']
            });
        }
    }

    function initAfterIntro() {
        initTypewriter();
        initCounters();
    }

    function boot() {
        initYouTubeAutoplay();
        initWorksVideoAutoplay();
        whenHeroReady(initAfterIntro);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
