(function () {
    'use strict';

    var reader = document.getElementById('course-reader');
    if (!reader) { return; }
    document.body.classList.add('ulif-reader-active');
    var mediaProxyUrl = reader.getAttribute('data-media-proxy-url') || '';

    var tabs = Array.prototype.slice.call(reader.querySelectorAll('[data-reader-format]'));
    var outlineToggles = Array.prototype.slice.call(reader.querySelectorAll('[data-reader-outline-toggle]'));
    var stage = document.getElementById('reader-media-stage');
    var player = reader.querySelector('[data-reader-player]');
    var frame = document.getElementById('reader-frame');
    var video = document.getElementById('reader-video');
    var videoControls = document.getElementById('reader-video-controls');
    var videoPlayButton = document.getElementById('reader-video-play');
    var videoProgress = document.getElementById('reader-video-progress');
    var videoCurrent = document.getElementById('reader-video-current');
    var videoDuration = document.getElementById('reader-video-duration');
    var videoMuteButton = document.getElementById('reader-video-mute');
    var videoFullscreenButton = document.getElementById('reader-video-fullscreen');
    var mobileVideoQuery = window.matchMedia('(max-width: 767.98px)');
    var audio = document.getElementById('reader-audio');
    var epubTarget = document.getElementById('reader-epub');
    var fullscreenButton = document.getElementById('reader-fullscreen');
    var formatLabel = document.getElementById('reader-format-label');
    var epubBook = null;
    var epubRendition = null;
    var currentType = '';
    var hideVideoControlsTimer = null;
    var videoControlsDelay = 2800;
    var videoControlsKeyboardFocus = false;

    function formatVideoTime(seconds) {
        if (!isFinite(seconds) || seconds < 0) { return '0:00'; }
        var minutes = Math.floor(seconds / 60);
        var remainingSeconds = Math.floor(seconds % 60);
        return minutes + ':' + (remainingSeconds < 10 ? '0' : '') + remainingSeconds;
    }

    function updateVideoProgress() {
        if (!video || !videoProgress) { return; }
        var duration = isFinite(video.duration) ? video.duration : 0;
        videoProgress.value = duration > 0 ? Math.round((video.currentTime / duration) * 1000) : 0;
        videoProgress.style.setProperty('--reader-video-progress', videoProgress.value / 10 + '%');
        videoCurrent.textContent = formatVideoTime(video.currentTime);
        videoDuration.textContent = formatVideoTime(duration);
    }

    function updateVideoButtons() {
        if (!video || !videoPlayButton || !videoMuteButton) { return; }
        videoPlayButton.innerHTML = '<i class="fa ' + (video.paused ? 'fa-play' : 'fa-pause') + '" aria-hidden="true"></i>';
        videoPlayButton.setAttribute('aria-label', video.paused ? 'Lire la vidéo' : 'Mettre la vidéo en pause');
        videoMuteButton.innerHTML = '<i class="fa ' + (video.muted || video.volume === 0 ? 'fa-volume-off' : 'fa-volume-up') + '" aria-hidden="true"></i>';
        videoMuteButton.setAttribute('aria-label', video.muted || video.volume === 0 ? 'Réactiver le son' : 'Couper le son');
    }

    function clearVideoControlsTimer() {
        if (!hideVideoControlsTimer) { return; }
        window.clearTimeout(hideVideoControlsTimer);
        hideVideoControlsTimer = null;
    }

    function canHideVideoControls() {
        return mobileVideoQuery.matches && stage && stage.classList.contains('is-video') && video && !video.paused && !video.ended && !videoControlsKeyboardFocus;
    }

    function hideVideoControls() {
        clearVideoControlsTimer();
        if (canHideVideoControls()) { stage.classList.add('are-video-controls-hidden'); }
    }

    function showVideoControls(scheduleHide) {
        if (!stage) { return; }
        stage.classList.remove('are-video-controls-hidden');
        clearVideoControlsTimer();
        if (scheduleHide && canHideVideoControls()) {
            hideVideoControlsTimer = window.setTimeout(hideVideoControls, videoControlsDelay);
        }
    }

    function syncVideoControlMode() {
        if (!video || !videoControls) { return; }
        var useCompactControls = mobileVideoQuery.matches;
        video.controls = !useCompactControls;
        videoControls.hidden = !useCompactControls;
        if (useCompactControls) {
            showVideoControls(!video.paused);
        } else {
            showVideoControls(false);
        }
    }

    if (video && videoControls) {
        syncVideoControlMode();
        if (typeof mobileVideoQuery.addEventListener === 'function') {
            mobileVideoQuery.addEventListener('change', syncVideoControlMode);
        } else if (typeof mobileVideoQuery.addListener === 'function') {
            mobileVideoQuery.addListener(syncVideoControlMode);
        }
        video.addEventListener('loadedmetadata', updateVideoProgress);
        video.addEventListener('durationchange', updateVideoProgress);
        video.addEventListener('timeupdate', updateVideoProgress);
        video.addEventListener('play', function () { updateVideoButtons(); showVideoControls(true); });
        video.addEventListener('pause', function () { updateVideoButtons(); showVideoControls(false); });
        video.addEventListener('ended', function () { updateVideoButtons(); showVideoControls(false); });
        video.addEventListener('volumechange', updateVideoButtons);
        videoPlayButton.addEventListener('click', function () {
            if (video.paused) {
                var playRequest = video.play();
                if (playRequest && typeof playRequest.catch === 'function') { playRequest.catch(function () {}); }
            } else {
                video.pause();
            }
        });
        videoProgress.addEventListener('input', function () {
            showVideoControls(true);
            if (isFinite(video.duration) && video.duration > 0) {
                video.currentTime = (parseInt(videoProgress.value, 10) / 1000) * video.duration;
                updateVideoProgress();
            }
        });
        videoMuteButton.addEventListener('click', function () { video.muted = !video.muted; });
        ['pointermove', 'pointerdown', 'touchstart'].forEach(function (eventName) {
            stage.addEventListener(eventName, function () {
                if (eventName !== 'pointermove') { videoControlsKeyboardFocus = false; }
                if (currentType === 'video') { showVideoControls(true); }
            }, { passive: true });
        });
        document.addEventListener('keydown', function () {
            videoControlsKeyboardFocus = true;
            if (currentType === 'video' && videoControls.contains(document.activeElement)) { showVideoControls(false); }
        });
        videoControls.addEventListener('focusin', function () {
            if (videoControlsKeyboardFocus) { showVideoControls(false); }
        });
        videoControls.addEventListener('focusout', function (event) {
            if (!videoControls.contains(event.relatedTarget)) {
                videoControlsKeyboardFocus = false;
                showVideoControls(true);
            }
        });
        updateVideoProgress();
        updateVideoButtons();
    }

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

    function driveFileId(url) {
        var pathMatch = url.match(/drive\.google\.com\/file\/d\/([A-Za-z0-9_-]+)/i);
        if (pathMatch) { return pathMatch[1]; }
        var queryMatch = url.match(/[?&]id=([A-Za-z0-9_-]+)/i);
        return queryMatch ? queryMatch[1] : '';
    }

    function driveResourceKey(url) {
        var match = url.match(/[?&]resourcekey=([A-Za-z0-9_-]+)/i);
        return match ? match[1] : '';
    }

    function driveMediaUrl(url) {
        var fileId = driveFileId(url);
        if (!fileId) { return ''; }
        var resourceKey = driveResourceKey(url);
        if (mediaProxyUrl) {
            return mediaProxyUrl + (mediaProxyUrl.indexOf('?') === -1 ? '?' : '&') + 'id=' + encodeURIComponent(fileId) + (resourceKey ? '&resourcekey=' + encodeURIComponent(resourceKey) : '');
        }
        return 'https://drive.google.com/uc?export=download&confirm=t&id=' + encodeURIComponent(fileId) + (resourceKey ? '&resourcekey=' + encodeURIComponent(resourceKey) : '');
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
        clearVideoControlsTimer();
        stage.classList.remove('are-video-controls-hidden');
        if (video) {
            video.pause();
            video.onerror = null;
            video.removeAttribute('src');
            video.load();
            updateVideoProgress();
            updateVideoButtons();
        }
        if (audio) {
            audio.pause();
            audio.onerror = null;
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
        var driveVideoUrl = type === 'video' ? driveMediaUrl(url) : '';
        var directVideoUrl = type === 'video' ? (driveVideoUrl || (directExtension(url, ['.mp4', '.webm', '.ogg', '.m4v']) ? url : '')) : '';
        if (directVideoUrl) {
            if (driveVideoUrl) {
                video.onerror = function () {
                    video.onerror = null;
                    video.pause();
                    video.removeAttribute('src');
                    video.load();
                    frame.src = buildFrameUrl(url, 'video');
                    stage.className = 'ulif-reader-media-stage is-frame is-video-fallback';
                    updateVideoProgress();
                    updateVideoButtons();
                };
            }
            video.src = directVideoUrl;
            video.load();
            stage.classList.add('is-video');
            return;
        }
        var driveAudioUrl = type === 'audio' ? driveMediaUrl(url) : '';
        var directAudioUrl = type === 'audio' ? (driveAudioUrl || (directExtension(url, ['.mp3', '.wav', '.ogg', '.m4a', '.aac']) ? url : '')) : '';
        if (directAudioUrl) {
            if (driveAudioUrl) {
                audio.onerror = function () {
                    audio.onerror = null;
                    audio.pause();
                    audio.removeAttribute('src');
                    audio.load();
                    frame.src = buildFrameUrl(url, 'audio');
                    stage.className = 'ulif-reader-media-stage is-frame is-audio-fallback';
                };
            }
            audio.src = directAudioUrl;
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
        if (videoFullscreenButton) {
            videoFullscreenButton.innerHTML = '<i class="fa ' + (active ? 'fa-compress' : 'fa-expand') + '" aria-hidden="true"></i>';
            videoFullscreenButton.setAttribute('aria-label', active ? 'Quitter le plein écran' : 'Afficher en plein écran');
        }
    }

    function toggleFullscreen() {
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
    }

    fullscreenButton.addEventListener('click', toggleFullscreen);
    if (videoFullscreenButton) { videoFullscreenButton.addEventListener('click', toggleFullscreen); }
    document.addEventListener('fullscreenchange', updateFullscreenButton);
    document.addEventListener('webkitfullscreenchange', updateFullscreenButton);

    if (tabs.length) { activateTab(tabs[0]); }
    else { stage.classList.add('is-empty'); fullscreenButton.hidden = true; }
}());
