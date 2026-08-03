(function() {
    // 1. Service Worker Registration
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            const baseUrl = window.ulifBaseUrl || '/';
            navigator.serviceWorker.register(baseUrl + 'sw.js')
                .then(reg => console.log('ulif.app PWA Service Worker registered.'))
                .catch(err => console.error('ulif.app PWA SW registration failed:', err));
        });
    }

    // Only run the install prompt on mobile
    const isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent) || window.innerWidth <= 768;
    if (!isMobile) return;

    // Check if already installed
    if (localStorage.getItem('pwa_installed') === 'true') {
        return;
    }

    // Check if running in standalone mode (already installed and opened as app)
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    if (isStandalone) {
        localStorage.setItem('pwa_installed', 'true');
        return;
    }

    // Check if user closed the banner recently (less than 3 days ago) to respect their preference
    const bannerClosedTime = localStorage.getItem('pwa_banner_closed_time');
    if (bannerClosedTime) {
        const daysPassed = (Date.now() - parseInt(bannerClosedTime, 10)) / (1000 * 60 * 60 * 24);
        if (daysPassed < 3) {
            return;
        }
    }

    // Dynamic Injection of CSS Styles for the Banner
    const pwaStyles = `
    .pwa-banner {
        position: fixed;
        top: -120px; /* Hidden initially above the screen */
        left: 5%;
        right: 5%;
        width: 90%;
        max-width: 480px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(224, 150, 32, 0.4);
        border-radius: 16px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
        padding: 14px 18px;
        z-index: 999999;
        transition: top 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        box-sizing: border-box;
    }
    @media (min-width: 769px) {
        .pwa-banner {
            display: none !important;
        }
    }
    .pwa-banner.show {
        top: 15px; /* Slide down to the top of screen */
    }
    .pwa-banner-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
    }
    .pwa-banner-logo {
        width: 44px;
        height: 44px;
        object-fit: contain;
        border-radius: 10px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
        flex-shrink: 0;
    }
    .pwa-banner-text {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        line-height: 1.3;
    }
    .pwa-banner-title {
        font-size: 15px;
        font-weight: 700;
        color: #1a1a1a;
    }
    .pwa-banner-desc {
        font-size: 11px;
        color: #4a4a4a;
        margin-top: 2px;
    }
    .pwa-banner-btn {
        background-color: #E09620;
        color: #ffffff !important;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 6px rgba(224, 150, 32, 0.25);
        transition: all 0.2s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .pwa-banner-btn:hover, .pwa-banner-btn:active {
        background-color: #c78116;
        transform: translateY(-1px);
        box-shadow: 0 6px 8px rgba(224, 150, 32, 0.35);
    }
    .pwa-banner-close {
        background: none;
        border: none;
        font-size: 22px;
        font-weight: 600;
        color: #aaa;
        cursor: pointer;
        padding: 0 4px;
        line-height: 1;
        transition: color 0.2s ease;
        flex-shrink: 0;
    }
    .pwa-banner-close:hover {
        color: #333;
    }
    .pwa-banner-desc.ios {
        font-size: 10.5px;
        color: #333;
        font-weight: 500;
    }
    `;

    const styleEl = document.createElement('style');
    styleEl.innerHTML = pwaStyles;
    document.head.appendChild(styleEl);

    // Create Banner HTML DOM elements dynamically
    const bannerDiv = document.createElement('div');
    bannerDiv.id = 'pwa-install-banner';
    bannerDiv.className = 'pwa-banner';
    bannerDiv.style.display = 'none';

    // We assume the base_url is injected or we get it from logo icon path
    const logoLink = document.querySelector('link[rel="shortcut icon"]');
    const logoUrl = logoLink ? logoLink.href : '/importations/assets/img/logo.png';

    bannerDiv.innerHTML = `
        <div class="pwa-banner-content">
            <img src="${logoUrl}" alt="ulif.app Logo" class="pwa-banner-logo">
            <div class="pwa-banner-text">
                <span class="pwa-banner-title">ulif.app</span>
                <span class="pwa-banner-desc" id="pwa-banner-desc">Installez notre application pour un accès instantané.</span>
            </div>
            <button id="pwa-install-btn" class="pwa-banner-btn">Installer</button>
            <button id="pwa-close-btn" class="pwa-banner-close">&times;</button>
        </div>
    `;
    document.body.appendChild(bannerDiv);

    let deferredPrompt = null;
    const banner = document.getElementById('pwa-install-banner');
    const installBtn = document.getElementById('pwa-install-btn');
    const closeBtn = document.getElementById('pwa-close-btn');
    const descText = document.getElementById('pwa-banner-desc');

    // Check for iOS Safari specifically
    const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;

    let autoCloseTimer = null;

    function showBanner() {
        banner.style.display = 'block';
        setTimeout(() => {
            banner.classList.add('show');
        }, 100);

        // Auto-close banner after 15 seconds if not interacted with, as requested
        autoCloseTimer = setTimeout(() => {
            closeBanner();
        }, 15000);
    }

    function closeBanner() {
        banner.classList.remove('show');
        if (autoCloseTimer) clearTimeout(autoCloseTimer);
        setTimeout(() => {
            banner.style.display = 'none';
        }, 600);
    }

    closeBtn.addEventListener('click', () => {
        closeBanner();
        // Store closed time so we don't spam the user
        localStorage.setItem('pwa_banner_closed_time', Date.now().toString());
    });

    if (isIOS) {
        // iOS installation instructions using premium inline iOS Share SVG icon
        if (descText) {
            descText.innerHTML = "Appuyez sur <svg width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='#007AFF' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round' style='display:inline-block;vertical-align:middle;margin:0 3px;'><rect x='5' y='9' width='14' height='12' rx='2' ry='2'></rect><path d='M12 2v13M12 2l-4 4M12 2l4 4'></path></svg> puis sur <strong>'Sur l\'écran d\'accueil'</strong>.";
            descText.classList.add('ios');
        }
        if (installBtn) {
            installBtn.style.display = 'none'; // iOS uses browser share prompt, hide the native button
        }

        // Show iOS banner after a 2.5 second delay for smooth page entry
        setTimeout(showBanner, 2500);
        return;
    }

    // Android / Chrome platform support
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        // Delay banner slightly for better initial page load perception
        setTimeout(showBanner, 2000);
    });

    installBtn.addEventListener('click', () => {
        if (!deferredPrompt) return;
        closeBanner();
        deferredPrompt.prompt();
        deferredPrompt.userChoice.then((choiceResult) => {
            if (choiceResult.outcome === 'accepted') {
                console.log('User accepted the PWA install prompt');
                localStorage.setItem('pwa_installed', 'true');
            } else {
                console.log('User dismissed the PWA install prompt');
            }
            deferredPrompt = null;
        });
    });

    window.addEventListener('appinstalled', (evt) => {
        console.log('ulif.app was successfully installed.');
        localStorage.setItem('pwa_installed', 'true');
        closeBanner();
    });
})();
