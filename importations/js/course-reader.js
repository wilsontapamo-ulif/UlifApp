(function () {
    'use strict';

    var reader = document.getElementById('course-reader');
    if (!reader) { return; }
    document.body.classList.add('ulif-reader-active');

    var tabs = Array.prototype.slice.call(reader.querySelectorAll('[data-reader-format]'));
    var outlineToggles = Array.prototype.slice.call(reader.querySelectorAll('[data-reader-outline-toggle]'));
    var stage = document.getElementById('reader-media-stage');
    var player = reader.querySelector('[data-reader-player]');
    var frame = document.getElementById('reader-frame');
    var video = document.getElementById('reader-video');
    var audio = document.getElementById('reader-audio');
    var epubTarget = document.getElementById('reader-epub');
    var fullscreenButton = document.getElementById('reader-fullscreen');
    var formatLabel = document.getElementById('reader-format-label');
    var epubBook = null;
    var epubRendition = null;
    var currentType = '';

    function cleanUrl(url) {
        return String(url || '').trim().replace(/&amp;/g, '&');
    }

    function directExtension(url, extensions) {
        var path = cleanUrl(url).split('?')[0].split('#')[0].toLowerCase();
        return extensions.some(function (extension) { return path.slice(-extension.length) === extension; });
    }

    function drivePreview(url) {
        if (url.indexOf('drive.google.com/file/') === -1) { return ''; }
        return url.replace(/\/view(?:\?.*)?$/i, '/preview').replace(/\/edit(?:\?.*)?$/i, '/preview');
    }

    function youtubeEmbed(url) {
        var match = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/i);
        return match ? 'https://www.youtube.com/embed/' + match[1] + '?rel=0' : '';
    }

    function buildFrameUrl(url, type) {
        var driveUrl = drivePreview(url);
        if (driveUrl) { return driveUrl; }
        if (type === 'video') {
            var youtubeUrl = youtubeEmbed(url);
            if (youtubeUrl) { return youtubeUrl; }
        }
        if (type === 'pptx') {
            if (url.indexOf('docs.google.com/presentation/') !== -1) {
                return url.replace(/\/edit(?:\?.*)?$/i, '/embed').replace(/\/view(?:\?.*)?$/i, '/embed');
            }
            return 'https://docs.google.com/gview?embedded=1&url=' + encodeURIComponent(url);
        }
        return url;
    }

    function destroyEpub() {
        if (epubRendition && typeof epubRendition.destroy === 'function') { epubRendition.destroy(); }
        if (epubBook && typeof epubBook.destroy === 'function') { epubBook.destroy(); }
        epubRendition = null;
        epubBook = null;
        if (epubTarget) { epubTarget.innerHTML = ''; }
    }

    function resetMedia() {
        if (video) {
            video.pause();
            video.removeAttribute('src');
            video.load();
        }
        if (audio) {
            audio.pause();
            audio.removeAttribute('src');
            audio.load();
        }
        if (frame) { frame.removeAttribute('src'); }
        destroyEpub();
        stage.className = 'ulif-reader-media-stage';
    }

    function renderEpub(url) {
        if (typeof window.ePub !== 'function') {
            stage.classList.add('is-empty');
            return;
        }
        try {
            epubBook = window.ePub(url);
            epubRendition = epubBook.renderTo(epubTarget, { width: '100%', height: '100%', spread: 'auto' });
            epubRendition.display();
            stage.classList.add('is-epub');
        } catch (error) {
            stage.classList.add('is-empty');
        }
    }

    function renderFormat(type, url) {
        url = cleanUrl(url);
        resetMedia();
        currentType = type;
        player.setAttribute('data-format', type);
        formatLabel.textContent = type === 'pptx' ? 'PowerPoint' : (type.charAt(0).toUpperCase() + type.slice(1));
        fullscreenButton.hidden = type !== 'pdf' && type !== 'video';

        if (!url) {
            stage.classList.add('is-empty');
            return;
        }
        if (type === 'video' && directExtension(url, ['.mp4', '.webm', '.ogg', '.m4v'])) {
            video.src = url;
            video.load();
            stage.classList.add('is-video');
            return;
        }
        if (type === 'audio' && directExtension(url, ['.mp3', '.wav', '.ogg', '.m4a', '.aac'])) {
            audio.src = url;
            audio.load();
            stage.classList.add('is-audio');
            return;
        }
        if (type === 'epub') {
            renderEpub(url);
            return;
        }
        frame.src = buildFrameUrl(url, type);
        stage.classList.add('is-frame');
    }

    function activateTab(tab) {
        tabs.forEach(function (item) {
            var active = item === tab;
            item.classList.toggle('is-active', active);
            item.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        renderFormat(tab.getAttribute('data-reader-format'), tab.getAttribute('data-reader-url'));
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () { activateTab(tab); });
    });

    function setDesktopOutline(open) {
        reader.classList.toggle('is-outline-closed', !open);
        outlineToggles.forEach(function (toggle) {
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            var label = toggle.querySelector('span:not(.sr-only)');
            if (label) { label.textContent = open ? 'Masquer le sommaire' : 'Afficher le sommaire'; }
        });
    }

    function setMobileOutline(open) {
        reader.classList.toggle('is-mobile-outline-open', open);
        outlineToggles.forEach(function (toggle) { toggle.setAttribute('aria-expanded', open ? 'true' : 'false'); });
        var mobileLabel = reader.querySelector('.ulif-reader-outline-toggle .sr-only');
        if (mobileLabel) { mobileLabel.textContent = open ? 'Fermer le sommaire' : 'Ouvrir le sommaire'; }
    }

    outlineToggles.forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            if (window.matchMedia('(max-width: 767.98px)').matches) {
                setMobileOutline(!reader.classList.contains('is-mobile-outline-open'));
            } else {
                setDesktopOutline(reader.classList.contains('is-outline-closed'));
            }
        });
    });

    function fullscreenElement() {
        return document.fullscreenElement || document.webkitFullscreenElement;
    }

    function updateFullscreenButton() {
        var active = !!fullscreenElement();
        fullscreenButton.innerHTML = '<i class="fa ' + (active ? 'fa-compress' : 'fa-expand') + '" aria-hidden="true"></i>';
        fullscreenButton.setAttribute('aria-label', active ? 'Quitter le plein écran' : 'Afficher en plein écran');
    }

    fullscreenButton.addEventListener('click', function () {
        if (fullscreenElement()) {
            var exit = document.exitFullscreen || document.webkitExitFullscreen;
            if (exit) { exit.call(document); }
            return;
        }
        if (currentType === 'video' && video && video.src && video.webkitEnterFullscreen && /iPhone|iPad|iPod/i.test(navigator.userAgent)) {
            video.webkitEnterFullscreen();
            return;
        }
        var request = stage.requestFullscreen || stage.webkitRequestFullscreen;
        if (request) { request.call(stage); }
    });
    document.addEventListener('fullscreenchange', updateFullscreenButton);
    document.addEventListener('webkitfullscreenchange', updateFullscreenButton);

    if (tabs.length) { activateTab(tabs[0]); }
    else { stage.classList.add('is-empty'); fullscreenButton.hidden = true; }
}());
