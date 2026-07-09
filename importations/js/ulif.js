$('#myModal').on('shown.bs.modal', function () {
    $('#myInput').trigger('focus')
})

$('#citation').carousel();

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
    // centerMode: true,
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

/* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi
 * Moteur coverflow 3D réutilisable (catégories + cours)
 */
(function ($) { /* IIFE jQuery isolee */
    'use strict'; /* Mode strict */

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
<<<<<<< Updated upstream
                spacing: isCourses ? 58 : 44, /* Plus d'ecart horizontal entre les livres */
=======
                spacing: isCourses ? 48 : 44, /* Livres desserres */
>>>>>>> Stashed changes
                rotate: isCourses ? 32 : 38, /* Angle rotateY */
                depth: isCourses ? 60 : 80, /* Profondeur translateZ */
                scaleStep: 0.12, /* Decroissance scale douce */
                maxVisible: 2 /* +2/-2 visible */
            };
        }
        if (width < 768) { /* Mobile / tablette */
            return { /* Layout intermediaire */
<<<<<<< Updated upstream
                spacing: isCourses ? 64 : 48, /* Plus d'ecart horizontal entre les livres */
=======
                spacing: isCourses ? 52 : 48, /* Livres desserres */
>>>>>>> Stashed changes
                rotate: isCourses ? 34 : 40, /* Angle */
                depth: isCourses ? 80 : 100, /* Profondeur */
                scaleStep: 0.11, /* Scale step */
                maxVisible: 2 /* Visibilite */
            };
        }
        if (width < 1200) { /* Tablette / petit desktop */
            return { /* Layout desktop moyen */
<<<<<<< Updated upstream
                spacing: isCourses ? 74 : 52, /* Plus d'ecart horizontal entre les livres */
=======
                spacing: isCourses ? 58 : 52, /* Livres desserres */
>>>>>>> Stashed changes
                rotate: isCourses ? 36 : 42, /* Angle */
                depth: isCourses ? 100 : 120, /* Profondeur */
                scaleStep: 0.1, /* Scale step */
                maxVisible: 2 /* Visibilite */
            };
        }
        return { /* Layout grand desktop */
<<<<<<< Updated upstream
            spacing: isCourses ? 82 : 82, /* Plus d'ecart horizontal entre les livres */
=======
            spacing: isCourses ? 62 : 54, /* Livres desserres */
>>>>>>> Stashed changes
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
            if (isNaN(idx) || idx === self.index) { /* Ignore si centre */
                return; /* Laisse le lien */
            }
            e.preventDefault(); /* Empêche navigation link */
            self.goTo(idx); /* Recentree la slide */
        });
<<<<<<< Updated upstream
        this.$root.on('mouseenter.ulifCoverflow3d', '[data-ulif-coverflow-slide], [data-ulif-coverflow-prev], [data-ulif-coverflow-next]', function () { /* Pause seulement sur elements interactifs */
            self.pause(); /* Stop autoplay */
        });
        this.$root.on('mouseleave.ulifCoverflow3d', '[data-ulif-coverflow-slide], [data-ulif-coverflow-prev], [data-ulif-coverflow-next]', function () { /* Reprise quand on quitte l'element survole */
=======
        this.$root.on('mouseenter.ulifCoverflow3d', function () { /* Pause survol */
            self.pause(); /* Stop autoplay */
        }).on('mouseleave.ulifCoverflow3d', function () { /* Reprise sortie */
>>>>>>> Stashed changes
            self.play(); /* Relance autoplay */
        });
        this.$root.on('touchstart.ulifCoverflow3d', function (e) { /* Debut swipe */
            var touch = e.originalEvent.touches && e.originalEvent.touches[0]; /* Premier doigt */
            if (!touch) { /* Pas de touch */
                return; /* Ignore */
            }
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
<<<<<<< Updated upstream
        }, 1500); /* Tempo 1.5s */
=======
        }, 4500); /* Tempo 4.5s */
>>>>>>> Stashed changes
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
})(jQuery);