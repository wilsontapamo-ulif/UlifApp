/**
 * Page statistiques — fade-in, anneaux, Chart.js (+ fallback HTML)
 */
(function () {
    'use strict';

    var CIRCUMFERENCE = 2 * Math.PI * 52;
    var CHART_WAIT_MS = 80;
    var CHART_WAIT_MAX = 50;

    function parseData() {
        var node = document.getElementById('ulif_stats_data');
        if (!node) {
            return null;
        }
        try {
            var raw = (node.textContent || node.innerText || '').trim();
            return JSON.parse(raw || '{}');
        } catch (err) {
            return null;
        }
    }

    function initReveal() {
        var page = document.querySelector('[data-ulif-stats]');
        if (!page) {
            return;
        }
        requestAnimationFrame(function () {
            page.classList.add('is-ready');
            animateGauges();
        });
    }

    function animateGauges() {
        var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var circles = document.querySelectorAll('.ulif_stats_gauge__progress');

        circles.forEach(function (circle, index) {
            var pct = Math.max(0, Math.min(100, Number(circle.getAttribute('data-progress')) || 0));
            var offset = CIRCUMFERENCE * (1 - pct / 100);
            circle.style.strokeDasharray = String(CIRCUMFERENCE);

            if (reduced) {
                circle.style.strokeDashoffset = String(offset);
                circle.classList.add('is-animated');
                return;
            }

            circle.style.strokeDashoffset = String(CIRCUMFERENCE);
            setTimeout(function () {
                circle.style.strokeDashoffset = String(offset);
                circle.classList.add('is-animated');
            }, 120 + index * 100);
        });
    }

    function truncateLabel(label, max) {
        var text = String(label || '');
        if (text.length <= max) {
            return text;
        }
        return text.slice(0, max - 1) + '…';
    }

    function normalizeNotes(notes) {
        return (notes || []).map(function (note) {
            var value = Number(note);
            return isNaN(value) ? 0 : value;
        });
    }

    function renderFallbackBars(containerId, labels, values, isPercent) {
        var wrap = document.getElementById(containerId);
        if (!wrap) {
            return;
        }

        var canvas = wrap.querySelector('canvas');
        if (canvas) {
            canvas.style.display = 'none';
        }

        var existing = wrap.querySelector('.ulif_stats_fallback_bars');
        if (existing) {
            existing.parentNode.removeChild(existing);
        }

        var list = document.createElement('div');
        list.className = 'ulif_stats_fallback_bars';

        labels.forEach(function (label, index) {
            var value = Number(values[index]) || 0;
            var row = document.createElement('div');
            row.className = 'ulif_stats_fallback_bars__row';

            var labelEl = document.createElement('span');
            labelEl.className = 'ulif_stats_fallback_bars__label';
            labelEl.textContent = truncateLabel(label, 28);

            var track = document.createElement('div');
            track.className = 'ulif_stats_fallback_bars__track';

            var fill = document.createElement('span');
            fill.className = 'ulif_stats_fallback_bars__fill';
            fill.style.setProperty('--ulif-bar', Math.max(0, Math.min(100, value)) + '%');
            if (!isPercent) {
                var maxNote = Math.max.apply(null, values.concat([1]));
                fill.style.setProperty('--ulif-bar', Math.round((value / maxNote) * 100) + '%');
            }

            var valueEl = document.createElement('span');
            valueEl.className = 'ulif_stats_fallback_bars__value';
            valueEl.textContent = isPercent ? (value + '%') : String(value);

            track.appendChild(fill);
            row.appendChild(labelEl);
            row.appendChild(track);
            row.appendChild(valueEl);
            list.appendChild(row);
        });

        wrap.appendChild(list);
    }

    function doughnutOptions() {
        return {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            animation: {
                animateRotate: true,
                animateScale: true,
                duration: 1600,
                easing: 'easeOutQuart'
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (ctx) {
                            return ctx.label + ' : ' + ctx.raw + '%';
                        }
                    }
                }
            }
        };
    }

    function initCharts(data) {
        if (!data || !data.labels || !data.labels.length) {
            return false;
        }

        var isMobile = window.matchMedia('(max-width: 991.98px)').matches;
        var rawLabels = data.labels.slice();
        /* Sur mobile : labels vides sur l'axe (titres masqués), conservés pour le tooltip. */
        var labels = rawLabels.map(function (label) {
            return isMobile ? '' : truncateLabel(label, 22);
        });
        var progress = (data.progress || []).map(function (value) {
            return Number(value) || 0;
        });
        var notes = normalizeNotes(data.notes);
        var goal = Math.max(0, Math.min(100, Number(data.goal) || 0));
        var watch = Math.max(0, Math.min(100, Number(data.watch) || 0));
        var tickFont = isMobile ? 9 : 11;

        function axisTooltipTitle(items) {
            if (!items || !items.length) {
                return '';
            }
            var index = items[0].dataIndex;
            return rawLabels[index] ? String(rawLabels[index]) : '';
        }

        if (!window.Chart) {
            renderFallbackBars('ulif_stats_chart_bars_wrap', isMobile ? progress.map(function () { return ''; }) : labels, progress, true);
            renderFallbackBars('ulif_stats_chart_notes_wrap', isMobile ? notes.map(function () { return ''; }) : labels, notes, false);
            return false;
        }

        var donutEl = document.getElementById('ulif_stats_chart_donut');
        if (donutEl) {
            new Chart(donutEl, {
                type: 'doughnut',
                data: {
                    labels: ['Objectif', 'Restant'],
                    datasets: [{
                        data: [goal, Math.max(0.01, 100 - goal)],
                        backgroundColor: ['#E09620', '#ececec'],
                        borderWidth: 0,
                        hoverOffset: 6
                    }]
                },
                options: doughnutOptions()
            });
        }

        var watchEl = document.getElementById('ulif_stats_chart_watch_donut');
        if (watchEl) {
            new Chart(watchEl, {
                type: 'doughnut',
                data: {
                    labels: ['Visionnage', 'Restant'],
                    datasets: [{
                        data: [watch, Math.max(0.01, 100 - watch)],
                        backgroundColor: ['#1a1a1a', '#ececec'],
                        borderWidth: 0,
                        hoverOffset: 6
                    }]
                },
                options: doughnutOptions()
            });
        }

        var barsEl = document.getElementById('ulif_stats_chart_bars');
        if (barsEl) {
            new Chart(barsEl, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Progression (%)',
                        data: progress,
                        backgroundColor: progress.map(function (value, index) {
                            return index % 2 === 0 ? '#E09620' : '#1a1a1a';
                        }),
                        borderRadius: isMobile ? 4 : 10,
                        maxBarThickness: isMobile ? 12 : 48,
                        categoryPercentage: isMobile ? 0.45 : 0.8,
                        barPercentage: isMobile ? 0.5 : 0.9
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: isMobile
                            ? { top: 4, right: 6, bottom: 0, left: 2 }
                            : { top: 8, right: 8, bottom: 4, left: 4 }
                    },
                    animation: {
                        duration: 1400,
                        easing: 'easeOutQuart'
                    },
                    scales: {
                        x: {
                            ticks: {
                                display: !isMobile,
                                color: '#6b6b6b',
                                font: { size: tickFont },
                                maxRotation: 35,
                                minRotation: 0
                            },
                            grid: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            suggestedMax: 100,
                            ticks: {
                                color: '#6b6b6b',
                                font: { size: tickFont },
                                callback: function (value) {
                                    return value + '%';
                                }
                            },
                            grid: { color: 'rgba(0,0,0,0.06)' }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                title: axisTooltipTitle
                            }
                        }
                    }
                }
            });
        } else {
            renderFallbackBars('ulif_stats_chart_bars_wrap', labels, progress, true);
        }

        var notesEl = document.getElementById('ulif_stats_chart_notes');
        if (notesEl) {
            new Chart(notesEl, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Notes',
                        data: notes,
                        borderColor: '#E09620',
                        backgroundColor: 'rgba(224, 150, 32, 0.18)',
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#1a1a1a',
                        pointRadius: isMobile ? 3 : 4,
                        borderWidth: isMobile ? 2 : 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: isMobile
                            ? { top: 4, right: 6, bottom: 0, left: 2 }
                            : { top: 8, right: 8, bottom: 4, left: 4 }
                    },
                    animation: {
                        duration: 1400,
                        easing: 'easeOutQuart'
                    },
                    scales: {
                        x: {
                            ticks: {
                                display: !isMobile,
                                color: '#6b6b6b',
                                font: { size: tickFont }
                            },
                            grid: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#6b6b6b', font: { size: tickFont } },
                            grid: { color: 'rgba(0,0,0,0.05)' }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                title: axisTooltipTitle
                            }
                        }
                    }
                }
            });
        } else {
            renderFallbackBars('ulif_stats_chart_notes_wrap', labels, notes, false);
        }

        return true;
    }

    function initFollowMix(data) {
        var canvas = document.getElementById('ulif_stats_chart_follow_mix');
        if (!canvas || !window.Chart) {
            return;
        }

        var mostTitles = (data && data.mostTitles) ? data.mostTitles : [];
        var leastTitles = (data && data.leastTitles) ? data.leastTitles : [];
        var i18n = (data && data.i18n) ? data.i18n : {};
        var mostLabel = i18n.most || 'Most followed';
        var leastLabel = i18n.least || 'Least followed';
        var noneLabel = i18n.none || 'None';

        var mostWeight = mostTitles.length > 0 ? mostTitles.length : 0;
        var leastWeight = leastTitles.length > 0 ? leastTitles.length : 0;
        if (mostWeight === 0 && leastWeight === 0) {
            mostWeight = 1;
            leastWeight = 1;
        } else {
            mostWeight = Math.max(mostWeight, 0.35);
            leastWeight = Math.max(leastWeight, 0.35);
        }

        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: [mostLabel, leastLabel],
                datasets: [{
                    data: [mostWeight, leastWeight],
                    backgroundColor: ['#1a1a1a', '#E09620'],
                    hoverBackgroundColor: ['#000000', '#c86e14'],
                    borderWidth: 0,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                animation: {
                    animateRotate: true,
                    animateScale: true,
                    duration: 1400,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(17, 17, 17, 0.94)',
                        titleColor: '#E09620',
                        bodyColor: '#fff',
                        padding: 12,
                        displayColors: false,
                        callbacks: {
                            title: function (items) {
                                if (!items || !items.length) {
                                    return '';
                                }
                                return items[0].label;
                            },
                            label: function (ctx) {
                                var titles = ctx.dataIndex === 0 ? mostTitles : leastTitles;
                                if (!titles.length) {
                                    return noneLabel;
                                }
                                return titles.map(function (title, index) {
                                    return (index + 1) + '. ' + title;
                                });
                            }
                        }
                    }
                }
            }
        });
    }

    function boot() {
        initReveal();
        var data = parseData() || {};
        var attempts = 0;

        function tryCharts() {
            if (window.Chart) {
                initFollowMix(data);
                initCharts(data);
                return;
            }

            attempts += 1;
            if (attempts >= CHART_WAIT_MAX) {
                initFollowMix(data);
                initCharts(data);
                return;
            }

            setTimeout(tryCharts, CHART_WAIT_MS);
        }

        tryCharts();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
