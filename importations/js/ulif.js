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

/* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Debut init cover-flow reusable */
(function ($) { /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | IIFE jQuery isolee */
    'use strict'; /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Mode strict */

    function ulifCoverflowArrow(direction) { /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Factory fleches reusable */
        var isPrev = direction === 'prev'; /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Detecte sens precedent */
        var label = isPrev ? 'Precedent' : 'Suivant'; /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Label accessibilite */
        var icon = isPrev ? 'fa-chevron-left' : 'fa-chevron-right'; /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Icone Font Awesome existante */
        var sideClass = isPrev ? 'ulif-coverflow__arrow--prev' : 'ulif-coverflow__arrow--next'; /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Classe position laterale */
        return '<button type="button" class="ulif-coverflow__arrow ' + sideClass + '" aria-label="' + label + '"><i class="fa ' + icon + '" aria-hidden="true"></i></button>'; /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Markup bouton cercle orange */
    }

    function getCoverflowPadding() { /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Padding lateral selon largeur ecran */
        var width = window.innerWidth || document.documentElement.clientWidth; /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Largeur viewport courante */
        if (width < 480) { /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Tres petit mobile */
            return '18%'; /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Petites tranches laterales */
        }
        if (width < 768) { /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Mobile / petite tablette */
            return '14%'; /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Padding mobile confortable */
        }
        if (width < 1200) { /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Tablette / petit desktop */
            return '22%'; /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Padding intermediaire */
        }
        return '28%'; /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Desktop large effet pile */
    }

    function initUlifCoverflow($el) { /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Init slick cover-flow generique */
        if (!$el.length || $el.hasClass('slick-initialized')) { /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Garde-fou absent ou deja init */
            return; /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Ne reinitalise pas */
        }

        $el.slick({ /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Configuration slick cover-flow */
            autoplay: true, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Defilement automatique fluide */
            autoplaySpeed: 4200, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Tempo de lecture */
            speed: 650, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Duree animation fluide */
            cssEase: 'cubic-bezier(0.22, 1, 0.36, 1)', /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Courbe souple */
            dots: false, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Sans dots pour rester dans le viewport */
            arrows: true, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fleches custom actives */
            prevArrow: ulifCoverflowArrow('prev'), /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fleche precedente reusable */
            nextArrow: ulifCoverflowArrow('next'), /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fleche suivante reusable */
            centerMode: true, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Mode centre type cover-flow */
            centerPadding: getCoverflowPadding(), /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Padding lateral adaptatif */
            slidesToShow: 1, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Une carte centrale dominante */
            infinite: true, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Boucle infinie */
            focusOnSelect: true, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Clic lateral recentre */
            swipeToSlide: true, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Swipe mobile naturel */
            touchThreshold: 12, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Seuil swipe plus doux */
            responsive: [ /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Breakpoints mobile-first */
                {
                    breakpoint: 1200, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Sous grand desktop */
                    settings: {
                        centerPadding: '22%' /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Padding tablette/desktop moyen */
                    }
                },
                {
                    breakpoint: 768, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Sous tablette */
                    settings: {
                        centerPadding: '14%' /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Padding mobile */
                    }
                },
                {
                    breakpoint: 480, /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Petit mobile */
                    settings: {
                        centerPadding: '18%' /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Tranches laterales reduites */
                    }
                }
            ]
        });
    }

    $('[data-ulif-coverflow]').each(function () { /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Init tous les cover-flow presents */
        initUlifCoverflow($(this)); /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Lance init element courant */
    });

    var coverflowResizeTimer = null; /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Timer debounce resize */
    $(window).on('resize.ulifCoverflow', function () { /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Recalcule apres resize */
        clearTimeout(coverflowResizeTimer); /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Annule timer precedent */
        coverflowResizeTimer = setTimeout(function () { /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Debounce 180ms */
            $('[data-ulif-coverflow].slick-initialized').each(function () { /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Parcourt carrousels actifs */
                $(this).slick('setPosition'); /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Recalcule dimensions slick */
            });
        }, 180); /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Delai debounce */
    });
})(jQuery); /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin init cover-flow reusable */