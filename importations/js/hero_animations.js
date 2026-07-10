/**
 * suzy tache mobapp 45 — Animations hero accueil :
 * typewriter, compteurs rapides, autoplay vidéo YouTube et Google Drive (section works).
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
            if (isVisible(wordEl)) {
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

    function sleep(ms) {
        return new Promise(function (resolve) {
            window.setTimeout(resolve, ms);
        });
    }

    function runCycleTypewriterLoop(wordEl) {
        var words = parseJsonAttribute(wordEl, 'data-typewriter-words', []);
        var cancelled = false;
        var wordIndex = 0;

        if (!words.length) {
            return;
        }

        wordEl.heroTypewriterCancelled = function () {
            cancelled = true;
        };

        wordEl.classList.add('hero_typewriter_active');

        function deleteText(fullText) {
            var current = fullText;

            function deleteStep() {
                if (cancelled || current.length === 0) {
                    return Promise.resolve();
                }

                current = current.slice(0, -1);
                wordEl.textContent = current;

                return sleep(DELETE_SPEED_MS).then(deleteStep);
            }

            return deleteStep();
        }

        function typeText(fullText) {
            var current = '';

            function typeStep() {
                if (cancelled) {
                    return Promise.resolve();
                }

                if (current.length >= fullText.length) {
                    return Promise.resolve();
                }

                current = fullText.slice(0, current.length + 1);
                wordEl.textContent = current;

                return sleep(TYPE_SPEED_MS).then(typeStep);
            }

            return typeStep();
        }

        function cycleLoop() {
            if (cancelled) {
                return Promise.resolve();
            }

            var fullText = words[wordIndex];

            wordEl.textContent = fullText;

            return sleep(HOLD_FULL_MS)
                .then(function () {
                    if (cancelled) {
                        return;
                    }

                    return deleteText(fullText);
                })
                .then(function () {
                    if (cancelled) {
                        return;
                    }

                    return sleep(HOLD_EMPTY_MS);
                })
                .then(function () {
                    if (cancelled) {
                        return;
                    }

                    wordIndex = (wordIndex + 1) % words.length;
                    var nextText = words[wordIndex];

                    return typeText(nextText);
                })
                .then(function () {
                    if (!cancelled) {
                        return cycleLoop();
                    }
                });
        }

        cycleLoop();
    }

    function initTypewriter() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        var words = getVisibleCycleTypewriterWords();

        words.forEach(function (wordEl) {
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

    function buildYouTubeAutoplaySrc() {
        var params = [
            'autoplay=1',
            'mute=1',
            'playsinline=1',
            'rel=0',
            'enablejsapi=1',
            'modestbranding=1'
        ];

        return 'https://www.youtube.com/embed/' + YOUTUBE_VIDEO_ID + '?' + params.join('&');
    }

    function buildDriveAutoplaySrc(fileId) {
        return 'https://drive.google.com/file/d/' + fileId + '/preview?autoplay=1';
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

        var fileId = iframe.getAttribute('data-ulif-works-video');

        if (!fileId) {
            return;
        }

        function applyAutoplay() {
            iframe.src = buildDriveAutoplaySrc(fileId);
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
