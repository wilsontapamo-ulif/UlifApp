<style>

    .menu_principal

    {

        margin-bottom: 0; /* Supprime la bande blanche entre le header et la première section de chaque page. */

    }



    @media only screen and (max-width: 600px) {

        .titre_read_course, .titre_user, .titre_resume, .titre_form, .titre_user_space, .titre_select,.btn_join_us, .titre_section, .description_cat_pop, .btn_consult_courses,

        .titre_section_colore, .titre_temoignage, .d_work, .titre_citation, .description_citation, .titre_section_shop, .btn_achat, .btn_add, .btn_enrol

        {

            font-size: medium;

        }



        .titre_cours, .auteur

        {

            font-size: small;

        }



        .titre_section_principal

        {

            font-size: large;

        }



        .trait_long

        {

            width: 20%;

            margin-left: 40%;

        }



        .number_works

        {

            border-radius: 50%;

            width: 40px;

            height: 40px;

            color: #fff;

            font-size: large;

            text-align: center;

            font-weight: bold;

            float: left;

            background-color: #E09620;

            padding-top: 1%;

        }



        .menu_principal

        {

            margin-bottom: 0; /* Aligné avec le retrait global de l'espace sous le header. */

        }



        .etiquette_cours

        {

            font-size: xx-small;

        }



        .img_about

        {

            margin-top: 1em;

        }



        .img_about_3

        {

            margin-top: 1em;

        }



        .img_about_3s

        {

            margin-top: 1em;

            margin-bottom: 0px;

        }



    }



    .btn_follow

    {

        background-color: #333333;

        border-radius: 15px;

        color: white;

        font-weight: 500;

        width: auto;

        text-transform: uppercase;

        font-size: x-small;

    }



    .btn_follow:hover

    {

        color: white;

        transform: scale(1.05);

        -moz-transform: scale(1.05);

        -webkit-transform: scale(1.05);

        -ms-transform: scale(1.05);

        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.16), 0 3px 6px rgba(0, 0, 0, 0.23);

    }



    .eye_mdp

    {

        float: right;

        margin-top: -30px;

        margin-right: 5px;

    }



</style>

    <!-- PWA Installation Banner - HTML Structure -->
    <div id="pwa-install-banner" class="pwa-banner" style="display: none;">
        <div class="pwa-banner-content">
            <div class="pwa-banner-header">
                <img src="<?=base_url().'applogo.jpg'?>" alt="ULiF" class="pwa-banner-logo">
                <button id="pwa-close-btn" class="pwa-close-btn" aria-label="Fermer">&times;</button>
            </div>
            <div class="pwa-banner-body">
                <h3 class="pwa-banner-title">Installez l'app ulif.app</h3>
                <p class="pwa-banner-text">Accédez à votre espace d'apprentissage où et quand vous voulez</p>
            </div>
            <div class="pwa-banner-footer">
                <button id="pwa-install-btn" class="pwa-install-btn">Installer</button>
            </div>
            <!-- iOS Guide (initially hidden) -->
            <div id="pwa-ios-guide" class="pwa-ios-guide" style="display: none;">
                <p class="pwa-ios-title">Pour iOS</p>
                <p class="pwa-ios-text">Touchez <span class="pwa-ios-icon">↗</span> puis "Sur l'écran d'accueil"</p>
            </div>
        </div>
    </div>

    <!-- PWA Styles (Glassmorphic Design) -->
    <style>
        /* PWA Banner - Mobile Only */
        @media (max-width: 768px) {
            .pwa-banner {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 10000;
                padding: 12px;
                animation: pwaSlideDown 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            }

            @keyframes pwaSlideDown {
                from {
                    transform: translateY(-100%);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }

            .pwa-banner-content {
                background: rgba(224, 150, 32, 0.95);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border-radius: 16px;
                padding: 16px;
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1), 0 4px 16px rgba(224, 150, 32, 0.3);
                border: 1px solid rgba(255, 255, 255, 0.2);
                max-width: 100%;
            }

            .pwa-banner-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 12px;
                gap: 8px;
            }

            .pwa-banner-logo {
                width: 40px;
                height: 40px;
                object-fit: contain;
                flex-shrink: 0;
            }

            .pwa-close-btn {
                background: rgba(255, 255, 255, 0.3);
                border: none;
                color: white;
                font-size: 28px;
                width: 36px;
                height: 36px;
                border-radius: 50%;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s ease;
                flex-shrink: 0;
                padding: 0;
                line-height: 1;
            }

            .pwa-close-btn:hover {
                background: rgba(255, 255, 255, 0.5);
                transform: scale(1.1);
            }

            .pwa-banner-body {
                margin-bottom: 12px;
            }

            .pwa-banner-title {
                margin: 0;
                color: white;
                font-size: 18px;
                font-weight: 700;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            }

            .pwa-banner-text {
                margin: 6px 0 0 0;
                color: rgba(255, 255, 255, 0.9);
                font-size: 14px;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
                line-height: 1.4;
            }

            .pwa-banner-footer {
                display: flex;
                gap: 8px;
            }

            .pwa-install-btn {
                flex: 1;
                background: rgba(255, 255, 255, 0.95);
                border: none;
                color: #E09620;
                padding: 10px 16px;
                border-radius: 12px;
                font-weight: 600;
                font-size: 14px;
                cursor: pointer;
                transition: all 0.2s ease;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            }

            .pwa-install-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(224, 150, 32, 0.3);
            }

            .pwa-install-btn:active {
                transform: translateY(0);
            }

            /* iOS Guide Styles */
            .pwa-ios-guide {
                margin-top: 12px;
                padding: 12px;
                background: rgba(255, 255, 255, 0.15);
                border-radius: 12px;
                border: 1px solid rgba(255, 255, 255, 0.3);
            }

            .pwa-ios-title {
                margin: 0 0 6px 0;
                color: white;
                font-size: 12px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            }

            .pwa-ios-text {
                margin: 0;
                color: rgba(255, 255, 255, 0.95);
                font-size: 13px;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
                line-height: 1.4;
            }

            .pwa-ios-icon {
                display: inline-block;
                font-size: 16px;
                font-weight: 700;
                margin: 0 2px;
            }

            /* Hide on desktop */
            @media (min-width: 769px) {
                .pwa-banner {
                    display: none !important;
                }
            }
        }
    </style>

    <!-- PWA Update Notification Banner -->
    <div id="pwa-update-banner" class="pwa-update-banner" style="display: none;">
        <div class="pwa-update-content">
            <div class="pwa-update-body">
                <span class="pwa-update-icon">&#x1f504;</span>
                <div class="pwa-update-text">
                    <strong>Mise à jour disponible</strong>
                    <p>Une nouvelle version de l'app ULiF est disponible. Rafraîchir pour profiter des dernières améliorations.</p>
                </div>
            </div>
            <div class="pwa-update-footer">
                <button id="pwa-update-close-btn" class="pwa-update-skip-btn">Plus tard</button>
                <button id="pwa-update-refresh-btn" class="pwa-update-refresh-btn">Rafraîchir</button>
            </div>
        </div>
    </div>

    <style>
        .pwa-update-banner {
            position: fixed;
            bottom: 20px;
            left: 12px;
            right: 12px;
            z-index: 10001;
            animation: pwaSlideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes pwaSlideUp {
            from {
                transform: translateY(100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .pwa-update-content {
            background: #ffffff;
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(224, 150, 32, 0.2);
            max-width: 400px;
            margin: 0 auto;
        }

        .pwa-update-body {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 12px;
        }

        .pwa-update-icon {
            font-size: 28px;
            flex-shrink: 0;
        }

        .pwa-update-text {
            flex: 1;
        }

        .pwa-update-text strong {
            display: block;
            color: #E09620;
            font-size: 16px;
            margin-bottom: 4px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }

        .pwa-update-text p {
            margin: 0;
            color: #666;
            font-size: 13px;
            line-height: 1.4;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }

        .pwa-update-footer {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .pwa-update-skip-btn {
            background: transparent;
            border: 1px solid #ddd;
            color: #666;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            cursor: pointer;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            transition: all 0.2s ease;
        }

        .pwa-update-skip-btn:hover {
            background: #f5f5f5;
        }

        .pwa-update-refresh-btn {
            background: #E09620;
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            transition: all 0.2s ease;
        }

        .pwa-update-refresh-btn:hover {
            background: #c47d14;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(224, 150, 32, 0.3);
        }

        @media (min-width: 769px) {
            .pwa-update-banner {
                left: auto;
                right: 20px;
                bottom: 20px;
                max-width: 380px;
            }
        }
    </style>

<div class="">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <script src="<?= import_url('js/bootstrap.bundle.js'); ?>"></script>

    <script src="<?= import_url('slick/slick.js'); ?>"></script>

    <script src="<?= import_url('js/ulif.js'); ?>"></script>

    <!-- suzy tache mobapp 45 — Navbar scroll style Meriaz (transparente → fond solide). -->
    <script src="<?= import_url('js/navbar_scroll.js'); ?>"></script>
    <script src="<?= import_url('js/mobile_nav_drawer.js'); ?>?v=20260713h"></script>

    <?php if (isset($title) && $title === 'home'): ?>
    <!-- suzy tache mobapp 45 — Animation intro accueil (navbar + hero). -->
    <script src="<?= import_url('js/home_intro.js'); ?>?v=20260713d"></script>
    <!-- suzy tache mobapp 45 — Typewriter, compteurs stats et flottement hero. -->
    <script src="<?= import_url('js/hero_animations.js'); ?>?v=20260710"></script>
    <?php endif; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>



    <script>

        <?php if (!isset($title) || $title !== 'home'): ?>
        AOS.init();
        <?php endif; ?>

    </script>



    <script>

        $(document).ready(function() {

            $("#show_hide_password a").on('click', function(event) {

                event.preventDefault();

                if($('#show_hide_password input').attr("type") == "text"){

                    $('#show_hide_password input').attr('type', 'password');

                    $('#show_hide_password i').addClass( "fa-eye-slash" );

                    $('#show_hide_password i').removeClass( "fa-eye" );

                }else if($('#show_hide_password input').attr("type") == "password"){

                    $('#show_hide_password input').attr('type', 'text');

                    $('#show_hide_password i').removeClass( "fa-eye-slash" );

                    $('#show_hide_password i').addClass( "fa-eye" );

                }

            });

        });

    </script>

    <!-- Service Worker Registration + Update Detection -->
    <script>
        if ('serviceWorker' in navigator && window.isSecureContext && !(location.hostname === 'localhost' && location.protocol === 'https:')) {
            let swRegistration = null;
            const updateBanner = document.getElementById('pwa-update-banner');

            navigator.serviceWorker.register('<?=base_url()?>sw.js')
                .then(reg => {
                    swRegistration = reg;
                    console.log('SW registered:', reg);

                    // Detect when a new SW is found
                    reg.addEventListener('updatefound', () => {
                        const newWorker = reg.installing;
                        newWorker.addEventListener('statechange', () => {
                            if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                                // New version is installed and waiting
                                if (updateBanner) updateBanner.style.display = 'block';
                            }
                        });
                    });
                })
                .catch(err => console.log('SW registration failed:', err));

            // Refresh when controller changes (after skipWaiting)
            let refreshing = false;
            navigator.serviceWorker.addEventListener('controllerchange', () => {
                if (refreshing) return;
                refreshing = true;
                window.location.reload();
            });

            // Update button handlers
            document.addEventListener('DOMContentLoaded', () => {
                const refreshBtn = document.getElementById('pwa-update-refresh-btn');
                const closeBtn = document.getElementById('pwa-update-close-btn');

                if (refreshBtn) {
                    refreshBtn.addEventListener('click', () => {
                        if (updateBanner) updateBanner.style.display = 'none';
                        if (swRegistration && swRegistration.waiting) {
                            swRegistration.waiting.postMessage({ action: 'skipWaiting' });
                        } else {
                            window.location.reload();
                        }
                    });
                }

                if (closeBtn) {
                    closeBtn.addEventListener('click', () => {
                        if (updateBanner) updateBanner.style.display = 'none';
                    });
                }
            });
        }
    </script>

    <!-- PWA Installation Banner Controller -->
    <script>
        (function() {
            'use strict';

            const CLOSE_TIMEOUT_MS = 15000; // 15 secondes
            const CLOSE_CACHE_DAYS = 3;
            const BANNER_ID = 'pwa-banner-closed';
            const INSTALLED_APP_ID = 'pwa-app-installed';

            const banner = document.getElementById('pwa-install-banner');
            const closeBtn = document.getElementById('pwa-close-btn');
            const installBtn = document.getElementById('pwa-install-btn');
            const iosGuide = document.getElementById('pwa-ios-guide');

            let deferredPrompt = null;
            let closeTimer = null;
            let isIOS = false;
            let isMobile = false;

            // Déterminer le type d'appareil et de navigateur
            function detectDeviceAndBrowser() {
                const ua = navigator.userAgent;
                
                // Détection iOS
                isIOS = /iPad|iPhone|iPod/.test(ua) && !window.MSStream;
                
                // Détection mobile
                const isMobileRegex = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|mobile|CriOS/i;
                isMobile = isMobileRegex.test(ua);
                
                return { isIOS, isMobile };
            }

            // Vérifier si l'app est déjà installée
            function isAppAlreadyInstalled() {
                return localStorage.getItem(INSTALLED_APP_ID) === 'true' ||
                       window.navigator.standalone === true ||
                       window.matchMedia('(display-mode: standalone)').matches;
            }

            // Vérifier si le banneau a été fermé récemment
            function isBannerRecentlyClosed() {
                const closedTime = localStorage.getItem(BANNER_ID);
                if (!closedTime) return false;

                const dayMs = 24 * 60 * 60 * 1000;
                const cacheExpireMs = CLOSE_CACHE_DAYS * dayMs;
                const now = Date.now();

                return (now - parseInt(closedTime)) < cacheExpireMs;
            }

            // Vérifier si on est sur une page cible
            function isTargetPage() {
                const pathname = window.location.pathname.toLowerCase();
                const targetPaths = [
                    '/',
                    '/index',
                    '/connexion',
                    '/inscription',
                    '/u/dashboard',
                    '/myspace'
                ];

                return targetPaths.some(path => 
                    pathname === path || 
                    pathname.endsWith(path) ||
                    pathname === path + '/' 
                );
            }

            // Afficher le banneau
            function showBanner() {
                if (!isMobile || isAppAlreadyInstalled() || isBannerRecentlyClosed() || !isTargetPage()) {
                    return;
                }

                banner.style.display = 'block';

                // Pour iOS, afficher le guide
                if (isIOS) {
                    iosGuide.style.display = 'block';
                    installBtn.style.display = 'none';
                }

                // Fermer automatiquement après 15 secondes
                closeTimer = setTimeout(() => {
                    closeBanner();
                }, CLOSE_TIMEOUT_MS);
            }

            // Fermer le banneau
            function closeBanner() {
                if (closeTimer) clearTimeout(closeTimer);
                banner.style.display = 'none';
                localStorage.setItem(BANNER_ID, Date.now().toString());
            }

            // Gestionnaire d'installation (Android/Chrome)
            function handleInstallClick() {
                if (!deferredPrompt && !isIOS) return;

                if (isIOS) {
                    // Pour iOS, juste fermer - l'utilisateur suit le guide
                    closeBanner();
                    return;
                }

                // Afficher le prompt natif d'installation
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then(choiceResult => {
                    if (choiceResult.outcome === 'accepted') {
                        localStorage.setItem(INSTALLED_APP_ID, 'true');
                        closeBanner();
                    }
                    deferredPrompt = null;
                });
            }

            // Écouteur beforeinstallprompt (Android/Chrome uniquement)
            window.addEventListener('beforeinstallprompt', (event) => {
                event.preventDefault();
                deferredPrompt = event;
                
                // Le banneau s'affichera si les conditions sont réunies
                showBanner();
            });

            // Écouteur installation d'app (Android/Chrome)
            window.addEventListener('appinstalled', () => {
                localStorage.setItem(INSTALLED_APP_ID, 'true');
                closeBanner();
            });

            // Initialiser au chargement du DOM
            document.addEventListener('DOMContentLoaded', () => {
                detectDeviceAndBrowser();
                
                // Ajouter les écouteurs au boutons
                closeBtn.addEventListener('click', closeBanner);
                installBtn.addEventListener('click', handleInstallClick);

                // Afficher le banneau sur les pages cibles
                if (!isIOS && !deferredPrompt) {
                    // Sur Android, attendre beforeinstallprompt
                    showBanner();
                } else if (isIOS) {
                    // Sur iOS, afficher directement si conditions OK
                    showBanner();
                }
            });

            // Afficher le banneau si déjà chargé
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => {
                    detectDeviceAndBrowser();
                    showBanner();
                });
            } else {
                detectDeviceAndBrowser();
                showBanner();
            }
        })();

    </script>

</div>

</body>

</html>