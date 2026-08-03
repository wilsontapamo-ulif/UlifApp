/* Carrousel citation quotidienne v3 */
(function initUlifCitationCarousel() {
    var section = document.querySelector('[data-ulif-citation-carousel]');
    if (!section) {
        return;
    }

    var slides = section.querySelectorAll('.ulif_citation_slide');
    var dots = section.querySelectorAll('[data-ulif-citation-dot]');
    var prevBtn = section.querySelector('[data-ulif-citation-prev]');
    var nextBtn = section.querySelector('[data-ulif-citation-next]');
    var currentIndex = 0;
    var isAnimating = false;
    var autoplayDelay = 8000;
    var autoplayTimer = null;
    var hasEntered = false;
    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function getActiveSlide() {
        return slides[currentIndex] || null;
    }

    function splitWords(element) {
        if (!element || element.dataset.ulifWordsSplit === '1') {
            return element ? element.querySelectorAll('.ulif_citation_word') : [];
        }

        var text = element.textContent.trim();
        var words = text.split(/\s+/);
        element.textContent = '';
        element.dataset.ulifWordsSplit = '1';

        for (var i = 0; i < words.length; i++) {
            var span = document.createElement('span');
            span.className = 'ulif_citation_word';
            span.textContent = words[i];
            span.style.animationDelay = (i * 0.045) + 's';
            element.appendChild(span);
            if (i < words.length - 1) {
                element.appendChild(document.createTextNode(' '));
            }
        }

        return element.querySelectorAll('.ulif_citation_word');
    }

    function revealSlideText(slide) {
        if (!slide) {
            return;
        }

        var title = slide.querySelector('[data-ulif-citation-title]');
        var body = slide.querySelector('[data-ulif-citation-body]');
        var titleWords = splitWords(title);
        var bodyWords = splitWords(body);
        var allWords = [];

        for (var i = 0; i < titleWords.length; i++) {
            allWords.push(titleWords[i]);
        }
        for (var j = 0; j < bodyWords.length; j++) {
            allWords.push(bodyWords[j]);
        }

        for (var k = 0; k < allWords.length; k++) {
            allWords[k].classList.remove('is-visible');
            void allWords[k].offsetWidth;
            if (!reducedMotion) {
                allWords[k].classList.add('is-visible');
            } else {
                allWords[k].style.opacity = '1';
                allWords[k].style.transform = 'none';
                allWords[k].style.filter = 'none';
            }
        }
    }

    function setTheme(theme) {
        if (theme) {
            section.setAttribute('data-theme', theme);
        }
    }

    function updateDots(index) {
        for (var i = 0; i < dots.length; i++) {
            var isActive = i === index;
            dots[i].classList.toggle('is-active', isActive);
            dots[i].setAttribute('aria-selected', isActive ? 'true' : 'false');
        }
    }

    function getMask(slide) {
        return slide ? slide.querySelector('[data-ulif-citation-mask]') : null;
    }

    function resetMaskClasses(mask) {
        if (!mask) {
            return;
        }
        mask.classList.remove('is-crumpling', 'is-exploding', 'is-active-mask');
    }

    function resetEntrance() {
        hasEntered = false;
        stopAutoplay();
        section.classList.remove('is-entrance-ready');
        section.classList.add('is-entrance-pending');

        var activeSlide = getActiveSlide();
        var mask = getMask(activeSlide);
        if (mask) {
            resetMaskClasses(mask);
        }

        var words = section.querySelectorAll('.ulif_citation_word.is-visible');
        for (var w = 0; w < words.length; w++) {
            words[w].classList.remove('is-visible');
        }
    }

    function playEntrance() {
        if (hasEntered) {
            return;
        }
        hasEntered = true;
        section.classList.remove('is-entrance-pending');
        section.classList.add('is-entrance-ready');

        var activeSlide = getActiveSlide();
        var mask = getMask(activeSlide);
        if (mask) {
            resetMaskClasses(mask);
            void mask.offsetWidth;
            mask.classList.add('is-active-mask');
        }
        revealSlideText(activeSlide);
        startAutoplay();
    }

    function goToSlide(nextIndex) {
        if (isAnimating || nextIndex === currentIndex || !slides.length) {
            return;
        }

        var outgoing = slides[currentIndex];
        var incoming = slides[nextIndex];
        if (!outgoing || !incoming) {
            return;
        }

        isAnimating = true;
        stopAutoplay();

        var outgoingMask = getMask(outgoing);
        var incomingMask = getMask(incoming);
        var theme = incoming.getAttribute('data-theme');

        setTheme(theme);
        updateDots(nextIndex);

        if (reducedMotion) {
            outgoing.classList.remove('is-active');
            outgoing.setAttribute('aria-hidden', 'true');
            incoming.classList.add('is-active');
            incoming.setAttribute('aria-hidden', 'false');
            revealSlideText(incoming);
            currentIndex = nextIndex;
            isAnimating = false;
            startAutoplay();
            return;
        }

        outgoing.classList.add('is-leaving');
        if (outgoingMask) {
            outgoingMask.classList.add('is-crumpling');
        }

        window.setTimeout(function () {
            outgoing.classList.remove('is-active', 'is-leaving');
            outgoing.setAttribute('aria-hidden', 'true');
            resetMaskClasses(outgoingMask);

            incoming.classList.add('is-active');
            incoming.setAttribute('aria-hidden', 'false');

            if (incomingMask) {
                resetMaskClasses(incomingMask);
                incomingMask.classList.add('is-exploding');
            }

            revealSlideText(incoming);
            currentIndex = nextIndex;

            window.setTimeout(function () {
                if (incomingMask) {
                    incomingMask.classList.remove('is-exploding');
                }
                isAnimating = false;
                startAutoplay();
            }, 980);
        }, 680);
    }

    function goNext() {
        goToSlide((currentIndex + 1) % slides.length);
    }

    function goPrev() {
        goToSlide((currentIndex - 1 + slides.length) % slides.length);
    }

    function startAutoplay() {
        stopAutoplay();
        if (slides.length < 2) {
            return;
        }
        autoplayTimer = window.setInterval(goNext, autoplayDelay);
    }

    function stopAutoplay() {
        if (autoplayTimer) {
            window.clearInterval(autoplayTimer);
            autoplayTimer = null;
        }
    }

    section.classList.add('is-entrance-pending');

    var firstSlide = getActiveSlide();
    if (firstSlide && !reducedMotion) {
        splitWords(firstSlide.querySelector('[data-ulif-citation-title]'));
        splitWords(firstSlide.querySelector('[data-ulif-citation-body]'));
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', goPrev);
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', goNext);
    }

    for (var d = 0; d < dots.length; d++) {
        (function (dotIndex) {
            dots[dotIndex].addEventListener('click', function () {
                if (dotIndex !== currentIndex) {
                    goToSlide(dotIndex);
                }
            });
        })(d);
    }

    section.addEventListener('mouseenter', stopAutoplay);
    section.addEventListener('mouseleave', startAutoplay);
    section.addEventListener('focusin', stopAutoplay);
    section.addEventListener('focusout', startAutoplay);

    if (!('IntersectionObserver' in window)) {
        playEntrance();
        return;
    }

    var entranceObserver = new IntersectionObserver(function (entries) {
        for (var i = 0; i < entries.length; i++) {
            var entry = entries[i];
            if (entry.isIntersecting && entry.intersectionRatio >= 0.25) {
                playEntrance();
            } else if (!entry.isIntersecting) {
                resetEntrance();
            }
        }
    }, {
        threshold: [0, 0.25, 0.5],
        rootMargin: '0px 0px -8% 0px'
    });

    entranceObserver.observe(section);
})();

(function ($) {
    'use strict';

    if (typeof $ === 'undefined' || !$.fn || typeof $.fn.on !== 'function') {
        return;
    }

    $(function () {
        $('#myModal').on('shown.bs.modal', function () {
            $('#myInput').trigger('focus');
        });

        if (typeof $.fn.slick !== 'function') {
            return;
        }

        $('.partners').slick({
            autoplay: true,
            dots: true,
            arrows: false,
            centerMode: true,
            centerPadding: '60px',
            slidesToShow: 5,
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        dots: true,
                        arrows: true,
                        centerMode: true,
                        centerPadding: '40px',
                        slidesToShow: 1
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        arrows: true,
                        dots: true,
                        centerPadding: '40px',
                        slidesToShow: 1
                    }
                },
                {
                    breakpoint: 360,
                    settings: {
                        arrows: false,
                        dots: true,
                        centerPadding: '40px',
                        slidesToShow: 1
                    }
                }
            ]
        });

        $('.temoignages').slick({
            autoplay: true,
            dots: true,
            arrows: false,
            centerPadding: '60px',
            slidesToShow: 3,
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        dots: true,
                        arrows: true,
                        centerMode: true,
                        centerPadding: '40px',
                        slidesToShow: 1
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        arrows: true,
                        dots: true,
                        centerMode: true,
                        centerPadding: '40px',
                        slidesToShow: 1
                    }
                }
            ]
        });
    });
})(jQuery);

/* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi
 * Moteur coverflow 3D réutilisable (catégories + cours)
 */
(function ($) { /* IIFE jQuery isolee */
    'use strict'; /* Mode strict */

    if (typeof $ === 'undefined' || !$.fn || typeof $.fn.on !== 'function') {
        return;
    }

    var instances = []; /* Liste des carrousels actifs */

    function shortestOffset(from, to, total) { /* Offset circulaire minimal */
        var raw = ((to - from) % total + total) % total; /* Distance horaire */
        if (raw > total / 2) { /* Prefere sens inverse si plus court */
            raw -= total; /* Distance anti-horaire */
        }
        return raw; /* Offset signe */
    }

    function getLayout(variant) { /* Parametres 3D selon ecran + variante */
        var width = window.innerWidth || document.documentElement.clientWidth; /* Largeur viewport */
        var isCourses = variant === 'courses'; /* Variante livres */
        if (width < 480) { /* Tres petit mobile */
            return { /* Layout mobile */
                spacing: isCourses ? 58 : 44, /* Plus d'ecart horizontal entre les livres */
                rotate: isCourses ? 32 : 38, /* Angle rotateY */
                depth: isCourses ? 60 : 80, /* Profondeur translateZ */
                scaleStep: 0.12, /* Decroissance scale douce */
                maxVisible: 2 /* +2/-2 visible */
            };
        }
        if (width < 768) { /* Mobile / tablette */
            return { /* Layout intermediaire */
                spacing: isCourses ? 64 : 48, /* Plus d'ecart horizontal entre les livres */
                rotate: isCourses ? 34 : 40, /* Angle */
                depth: isCourses ? 80 : 100, /* Profondeur */
                scaleStep: 0.11, /* Scale step */
                maxVisible: 2 /* Visibilite */
            };
        }
        if (width < 1200) { /* Tablette / petit desktop */
            return { /* Layout desktop moyen */
                spacing: isCourses ? 74 : 52, /* Plus d'ecart horizontal entre les livres */
                rotate: isCourses ? 36 : 42, /* Angle */
                depth: isCourses ? 100 : 120, /* Profondeur */
                scaleStep: 0.1, /* Scale step */
                maxVisible: 2 /* Visibilite */
            };
        }
        return { /* Layout grand desktop */
            spacing: isCourses ? 82 : 82, /* Plus d'ecart horizontal entre les livres */
            rotate: isCourses ? 38 : 44, /* Angle coverflow */
            depth: isCourses ? 120 : 140, /* Profondeur 3D */
            scaleStep: 0.09, /* Scale step douce */
            maxVisible: 2 /* +2/-2 comme le modele */
        };
    }

    function UlifCoverflow($root) { /* Constructeur carrousel 3D */
        this.$root = $root; /* Conteneur racine */
        this.variant = $root.data('ulif-coverflow') || 'categories'; /* Variante data-attr */
        this.$slides = $root.find('[data-ulif-coverflow-slide]'); /* Collection slides */
        this.total = this.$slides.length; /* Nombre de slides */
        this.index = 0; /* Index actif */
        this.timer = null; /* Timer autoplay */
        this.touchStartX = null; /* Debut swipe X */
        this.touchDeltaX = 0; /* Delta swipe */
        this.animating = false; /* Verrou animation */
        if (this.total < 1) { /* Garde-fou vide */
            return; /* Stop init */
        }
        this.bind(); /* Bind evenements */
        this.render(); /* Premier rendu 3D */
        this.play(); /* Lance autoplay */
    }

    UlifCoverflow.prototype.bind = function () { /* Attache listeners */
        var self = this; /* Conserve contexte */
        this.$root.on('click.ulifCoverflow3d', '[data-ulif-coverflow-prev]', function (e) { /* Clic prev */
            e.preventDefault(); /* Stop default */
            self.prev(); /* Slide precedent */
        });
        this.$root.on('click.ulifCoverflow3d', '[data-ulif-coverflow-next]', function (e) { /* Clic next */
            e.preventDefault(); /* Stop default */
            self.next(); /* Slide suivant */
        });
        this.$root.on('click.ulifCoverflow3d', '[data-ulif-coverflow-slide]', function (e) { /* Clic slide laterale */
            var idx = parseInt($(this).attr('data-ulif-coverflow-slide'), 10); /* Index cible */
            self.$root.addClass('is-hint-dismissed'); /* Masque le curseur d'aide */
            if (isNaN(idx) || idx === self.index) { /* Ignore si centre */
                return; /* Laisse le lien */
            }
            e.preventDefault(); /* Empêche navigation link */
            self.goTo(idx); /* Recentree la slide */
        });
        this.$root.on('click.ulifCoverflow3d', '[data-ulif-coverflow-prev], [data-ulif-coverflow-next]', function () { /* Interaction fleches */
            self.$root.addClass('is-hint-dismissed'); /* Masque le curseur d'aide */
        });
        this.$root.on('mouseenter.ulifCoverflow3d', '[data-ulif-coverflow-slide], [data-ulif-coverflow-prev], [data-ulif-coverflow-next]', function () { /* Pause seulement sur elements interactifs */
            self.pause(); /* Stop autoplay */
        });
        this.$root.on('mouseleave.ulifCoverflow3d', '[data-ulif-coverflow-slide], [data-ulif-coverflow-prev], [data-ulif-coverflow-next]', function () { /* Reprise quand on quitte l'element survole */
            self.play(); /* Relance autoplay */
        });
        this.$root.on('touchstart.ulifCoverflow3d', function (e) { /* Debut swipe */
            var touch = e.originalEvent.touches && e.originalEvent.touches[0]; /* Premier doigt */
            if (!touch) { /* Pas de touch */
                return; /* Ignore */
            }
            self.$root.addClass('is-hint-dismissed'); /* Masque le curseur d'aide */
            self.touchStartX = touch.clientX; /* Memorise X */
            self.touchDeltaX = 0; /* Reset delta */
            self.pause(); /* Pause pendant swipe */
        });
        this.$root.on('touchmove.ulifCoverflow3d', function (e) { /* Move swipe */
            if (self.touchStartX === null) { /* Pas demarre */
                return; /* Ignore */
            }
            var touch = e.originalEvent.touches && e.originalEvent.touches[0]; /* Doigt courant */
            if (!touch) { /* Absent */
                return; /* Ignore */
            }
            self.touchDeltaX = touch.clientX - self.touchStartX; /* Calcule delta */
        });
        this.$root.on('touchend.ulifCoverflow3d touchcancel.ulifCoverflow3d', function () { /* Fin swipe */
            if (self.touchStartX === null) { /* Rien a traiter */
                return; /* Ignore */
            }
            if (Math.abs(self.touchDeltaX) > 42) { /* Seuil swipe */
                if (self.touchDeltaX > 0) { /* Glisse droite */
                    self.prev(); /* Precedent */
                } else { /* Glisse gauche */
                    self.next(); /* Suivant */
                }
            }
            self.touchStartX = null; /* Reset start */
            self.touchDeltaX = 0; /* Reset delta */
            self.play(); /* Reprend autoplay */
        });
    };

    UlifCoverflow.prototype.render = function () { /* Applique transforms 3D */
        var layout = getLayout(this.variant); /* Layout courant */
        var self = this; /* Contexte */
        this.$slides.each(function () { /* Parcourt slides */
            var $slide = $(this); /* Slide jQuery */
            var i = parseInt($slide.attr('data-ulif-coverflow-slide'), 10); /* Index slide */
            var offset = shortestOffset(self.index, i, self.total); /* Offset relatif */
            var abs = Math.abs(offset); /* Distance absolue */
            if (abs > layout.maxVisible) { /* Hors champs visible */
                $slide.css({ /* Cache hors champ */
                    opacity: 0, /* Invisible */
                    pointerEvents: 'none', /* Non cliquable */
                    transform: 'translate(-50%, -50%) translateX(' + (offset * layout.spacing) + '%) translateZ(-' + (abs * layout.depth) + 'px) rotateY(' + (-offset * layout.rotate) + 'deg) scale(' + Math.max(0.45, 1 - abs * layout.scaleStep) + ')', /* Transform loin */
                    zIndex: 0 /* Arriere */
                }).removeClass('is-active is-side'); /* Reset classes */
                return; /* Continue */
            }
            var scale = Math.max(0.55, 1 - abs * layout.scaleStep); /* Scale selon distance */
            var rotateY = -offset * layout.rotate; /* Inclinaison Y coverflow */
            var translateX = offset * layout.spacing; /* Decalage horizontal % */
            var translateZ = -abs * layout.depth; /* Recul profondeur */
            var opacity = abs === 0 ? 1 : Math.max(0.45, 1 - abs * 0.22); /* Opacite lateraux */
            $slide.css({ /* Applique style 3D */
                opacity: opacity, /* Opacite */
                pointerEvents: 'auto', /* Cliquable */
                transform: 'translate(-50%, -50%) translateX(' + translateX + '%) translateZ(' + translateZ + 'px) rotateY(' + rotateY + 'deg) scale(' + scale + ')', /* Transform coverflow */
                zIndex: 100 - abs /* Empilement centre devant */
            });
            $slide.toggleClass('is-active', abs === 0); /* Classe centre */
            $slide.toggleClass('is-side', abs > 0); /* Classe laterale */
        });
        this.$root.toggleClass('is-ready', true); /* Marque pret */
    };

    UlifCoverflow.prototype.goTo = function (index) { /* Va a un index */
        if (!this.total) { /* Garde-fou */
            return; /* Stop */
        }
        this.index = ((index % this.total) + this.total) % this.total; /* Normalise circulaire */
        this.render(); /* Relance rendu */
        this.restart(); /* Reset autoplay */
    };

    UlifCoverflow.prototype.next = function () { /* Slide suivant */
        this.goTo(this.index + 1); /* Increment */
    };

    UlifCoverflow.prototype.prev = function () { /* Slide precedent */
        this.goTo(this.index - 1); /* Decrement */
    };

    UlifCoverflow.prototype.play = function () { /* Demarre autoplay */
        var self = this; /* Contexte */
        this.pause(); /* Clear timer existant */
        if (this.total < 2) { /* Pas besoin autoplay */
            return; /* Stop */
        }
        this.timer = setInterval(function () { /* Intervalle auto */
            self.next(); /* Avance */
        }, 1500); /* Tempo 1.5s */
    };

    UlifCoverflow.prototype.pause = function () { /* Stoppe autoplay */
        if (this.timer) { /* Timer actif */
            clearInterval(this.timer); /* Clear */
            this.timer = null; /* Reset ref */
        }
    };

    UlifCoverflow.prototype.restart = function () { /* Relance timer */
        this.pause(); /* Stop */
        this.play(); /* Play */
    };

    UlifCoverflow.prototype.refresh = function () { /* Refresh apres resize */
        this.render(); /* Recalcule layout */
    };

    $('[data-ulif-coverflow]').each(function () { /* Init tous les coverflows */
        var $el = $(this); /* Element courant */
        if ($el.data('ulifCoverflowInstance')) { /* Deja init */
            return; /* Skip */
        }
        var instance = new UlifCoverflow($el); /* Cree instance */
        $el.data('ulifCoverflowInstance', instance); /* Stocke ref */
        instances.push(instance); /* Ajoute liste */
    });

    var resizeTimer = null; /* Debounce resize */
    $(window).on('resize.ulifCoverflow3d orientationchange.ulifCoverflow3d', function () { /* Resize / orientation */
        clearTimeout(resizeTimer); /* Annule timer */
        resizeTimer = setTimeout(function () { /* Debounce 180ms */
            for (var i = 0; i < instances.length; i++) { /* Parcourt instances */
                instances[i].refresh(); /* Refresh layout */
            }
        }, 180); /* Delai */
    });

    /* Reveal sections categories + cours a chaque entree viewport */
    (function initSectionReveal() {
        var sections = document.querySelectorAll('[data-ulif-section-reveal]'); /* Cibles reveal */
        if (!sections.length) { /* Rien a animer */
            return; /* Stop */
        }

        function setRevealed(section, visible) { /* Active / reset animation */
            if (visible) { /* Entree dans le viewport */
                section.classList.remove('is-reveal-reset'); /* Autorise transitions */
                section.classList.add('is-revealed'); /* Lance apparition */
                return; /* Fin */
            }
            section.classList.add('is-reveal-reset'); /* Coupe transition sortie */
            section.classList.remove('is-revealed'); /* Remet etat cache */
            void section.offsetWidth; /* Force reflow pour prochain play */
            section.classList.remove('is-reveal-reset'); /* Retablit transitions */
        }

        if (!('IntersectionObserver' in window)) { /* Fallback vieux navigateurs */
            for (var i = 0; i < sections.length; i++) { /* Montre tout */
                sections[i].classList.add('is-revealed'); /* Visible sans anim */
            }
            return; /* Stop */
        }

        var observer = new IntersectionObserver(function (entries) { /* Observe sections */
            for (var j = 0; j < entries.length; j++) { /* Parcourt observations */
                var entry = entries[j]; /* Entree courante */
                if (entry.isIntersecting && entry.intersectionRatio >= 0.28) { /* Entree suffisante */
                    setRevealed(entry.target, true); /* Joue apparition */
                } else if (!entry.isIntersecting) { /* Sortie complete du viewport */
                    setRevealed(entry.target, false); /* Reset pour prochain passage */
                }
            }
        }, {
            threshold: [0, 0.28, 0.55], /* Seuils entree / sortie */
            rootMargin: '0px 0px -6% 0px' /* Declenche legerement avant bas ecran */
        });

        for (var k = 0; k < sections.length; k++) { /* Observe chaque section */
            observer.observe(sections[k]); /* Bind observer */
        }
    })();

    /* Partenaires : entrée rapide + défilement accéléré qui ralentit progressivement */
    (function initPartnerReveal() {
        var section = document.querySelector('[data-ulif-partner-reveal]');
        if (!section) {
            return;
        }

        var boostRaf = null;
        var BOOST_START = 6.5;
        var BOOST_HOLD_MS = 650;
        var BOOST_DECEL_MS = 1800;
        var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function cancelBoost() {
            if (boostRaf) {
                window.cancelAnimationFrame(boostRaf);
                boostRaf = null;
            }
        }

        function getTrackAnimations() {
            var tracks = section.querySelectorAll('.ulif_partner_track');
            var anims = [];
            var i;
            var trackAnims;

            for (i = 0; i < tracks.length; i++) {
                if (typeof tracks[i].getAnimations !== 'function') {
                    continue;
                }
                trackAnims = tracks[i].getAnimations();
                if (trackAnims.length) {
                    anims.push(trackAnims[0]);
                }
            }

            return anims;
        }

        function setPlaybackRate(rate) {
            var anims = getTrackAnimations();
            var i;
            for (i = 0; i < anims.length; i++) {
                anims[i].playbackRate = rate;
            }
        }

        function restartTracks() {
            var tracks = section.querySelectorAll('.ulif_partner_track');
            var i;
            for (i = 0; i < tracks.length; i++) {
                tracks[i].style.animation = 'none';
                void tracks[i].offsetWidth;
                tracks[i].style.animation = '';
            }
        }

        function easeOutCubic(t) {
            return 1 - Math.pow(1 - t, 3);
        }

        function runBoostThenDecel() {
            cancelBoost();
            setPlaybackRate(BOOST_START);

            var startAt = performance.now();

            function tick(now) {
                var elapsed = now - startAt;

                if (elapsed < BOOST_HOLD_MS) {
                    setPlaybackRate(BOOST_START);
                    boostRaf = window.requestAnimationFrame(tick);
                    return;
                }

                var progress = Math.min(1, (elapsed - BOOST_HOLD_MS) / BOOST_DECEL_MS);
                var rate = BOOST_START - ((BOOST_START - 1) * easeOutCubic(progress));
                setPlaybackRate(rate);

                if (progress < 1) {
                    boostRaf = window.requestAnimationFrame(tick);
                    return;
                }

                setPlaybackRate(1);
                boostRaf = null;
            }

            boostRaf = window.requestAnimationFrame(tick);
        }

        function setRevealed(visible) {
            cancelBoost();

            if (!visible) {
                section.classList.add('is-reveal-reset');
                section.classList.remove('is-revealed');
                setPlaybackRate(1);
                void section.offsetWidth;
                section.classList.remove('is-reveal-reset');
                return;
            }

            section.classList.remove('is-reveal-reset');
            section.classList.add('is-revealed');
            restartTracks();

            if (reducedMotion) {
                setPlaybackRate(1);
                return;
            }

            /* Laisse le navigateur créer les animations CSS avant d'agir sur playbackRate */
            window.requestAnimationFrame(function () {
                window.requestAnimationFrame(runBoostThenDecel);
            });
        }

        if (!('IntersectionObserver' in window)) {
            setRevealed(true);
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            for (var i = 0; i < entries.length; i++) {
                var entry = entries[i];
                if (entry.isIntersecting && entry.intersectionRatio >= 0.22) {
                    setRevealed(true);
                } else if (!entry.isIntersecting) {
                    setRevealed(false);
                }
            }
        }, {
            threshold: [0, 0.22, 0.45],
            rootMargin: '0px 0px -6% 0px'
        });

        observer.observe(section);
    })();

    /* FAQ accueil + page FAQ : entrée slide + fondu, alternance gauche/droite */
    (function initFaqReveal() {
        var sections = document.querySelectorAll('[data-ulif-faq-reveal]');
        if (!sections.length) {
            return;
        }

        function applyStaggerDelays(section, fromBottom) {
            var items = section.querySelectorAll('.ulif_faq_item');
            var n = items.length;
            var i;
            var order;
            var search = section.querySelector('.ulif_faq_page__search');
            var more = section.querySelector('.ulif_faq_more_wrap');

            for (i = 0; i < n; i++) {
                /* En remontant : les items du bas apparaissent d'abord */
                order = fromBottom ? (n - 1 - i) : i;
                items[i].style.animationDelay = (0.12 + (order * 0.17)) + 's';
            }

            if (search) {
                search.style.animationDelay = fromBottom
                    ? (0.12 + (n * 0.17) + 0.05) + 's'
                    : '0.1s';
            }

            if (more) {
                more.style.animationDelay = fromBottom
                    ? '0.08s'
                    : (0.12 + (n * 0.17) + 0.08) + 's';
            }
        }

        function bindReveal(section) {
            var hasRevealed = false;

            function setRevealed(visible) {
                if (visible) {
                    if (hasRevealed) {
                        return;
                    }
                    hasRevealed = true;
                    section.classList.remove('is-reveal-reset');

                    /* top < 0 => on entre par le bas (titre déjà au-dessus du viewport) */
                    var fromBottom = section.getBoundingClientRect().top < 0;
                    applyStaggerDelays(section, fromBottom);

                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            section.classList.add('is-revealed');
                        });
                    });
                    return;
                }

                if (!hasRevealed) {
                    return;
                }

                hasRevealed = false;
                section.classList.add('is-reveal-reset');
                section.classList.remove('is-revealed');
                void section.offsetWidth;
                section.classList.remove('is-reveal-reset');
            }

            if (!('IntersectionObserver' in window)) {
                setRevealed(true);
                return;
            }

            /* Une seule observation sur la section entière :
               - entrée dès qu'un pixel est visible (remontée ou descente)
               - reset seulement quand toute la section a quitté le viewport */
            var observer = new IntersectionObserver(function (entries) {
                for (var i = 0; i < entries.length; i++) {
                    if (entries[i].isIntersecting) {
                        setRevealed(true);
                    } else {
                        setRevealed(false);
                    }
                }
            }, {
                threshold: 0,
                rootMargin: '0px'
            });

            observer.observe(section);
        }

        for (var s = 0; s < sections.length; s++) {
            bindReveal(sections[s]);
        }
    })();

    /* Works + Témoignages : reveal bi-directionnel (descente et remontée) */
    (function initHomeSectionReveal() {
        var sections = document.querySelectorAll('[data-ulif-home-reveal]');
        if (!sections.length) {
            return;
        }

        function applyStaggerDelays(section, fromBottom) {
            var items = section.querySelectorAll('[data-ulif-home-reveal-item]');
            var n = items.length;
            var i;
            var order;

            for (i = 0; i < n; i++) {
                order = fromBottom ? (n - 1 - i) : i;
                items[i].style.animationDelay = (0.08 + (order * 0.14)) + 's';
            }
        }

        function bindReveal(section) {
            var hasRevealed = false;

            function setRevealed(visible) {
                if (visible) {
                    if (hasRevealed) {
                        return;
                    }
                    hasRevealed = true;
                    section.classList.remove('is-reveal-reset');
                    applyStaggerDelays(section, section.getBoundingClientRect().top < 0);
                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            section.classList.add('is-revealed');
                        });
                    });
                    return;
                }

                if (!hasRevealed) {
                    return;
                }

                hasRevealed = false;
                section.classList.add('is-reveal-reset');
                section.classList.remove('is-revealed');
                void section.offsetWidth;
                section.classList.remove('is-reveal-reset');
            }

            if (!('IntersectionObserver' in window)) {
                setRevealed(true);
                return;
            }

            var observer = new IntersectionObserver(function (entries) {
                for (var i = 0; i < entries.length; i++) {
                    if (entries[i].isIntersecting) {
                        setRevealed(true);
                    } else {
                        setRevealed(false);
                    }
                }
            }, {
                threshold: 0,
                rootMargin: '0px'
            });

            observer.observe(section);
        }

        for (var s = 0; s < sections.length; s++) {
            bindReveal(sections[s]);
        }
    })();
})(jQuery);