<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Profils du header mobile (réutilisable user, admin, etc.)
|--------------------------------------------------------------------------
| Clés de page : identifiant $page du contrôleur (ex. dashboard, courses)
| label        : clé de traduction vc_lang (t()) pour le titre affiché
*/
$config['mobile_header_profiles'] = array(
    'user' => array(
        'dashboard'   => array('label' => 'my_space'),
        'courses'     => array('label' => 'cours'),
        'product'     => array('label' => 'product_mobile_title'),
        'follow'      => array('label' => 'course_content'),
        'stats'       => array('label' => 'my_stats'),
        'messages'    => array('label' => 'Messages'),
        'paiements'   => array('label' => 'Transactions'),
        'settings'    => array('label' => 'profil'), /* Page Profil (ex-Paramètres). */
        'affiliation' => array('label' => 'Mon Affiliation'),
        'evaluations' => array('label' => 'admin_menu_evaluations'),
        'quiz'        => array('label' => 'admin_menu_evaluations'),
        'result'      => array('label' => 'admin_menu_evaluations'),
        'read'        => array('label' => 'course_content'),
    ),
    /* Profil admin : sous-titre sous le logo selon la page courante. */
    'admin' => array(
        'adashboard'  => array('label' => 'admin_menu_home'), /* Accueil admin. */
        'acourses'    => array('label' => 'cours'), /* Cours. */
        'product'     => array('label' => 'product_mobile_title'), /* Fiche cours. */
        'amore'       => array('label' => 'admin_menu_more'), /* Page hub « + ». */
        'apaiements'  => array('label' => 'Transactions'), /* Transactions. */
        'comptable'   => array('label' => 'comptable_menu_label'), /* Comptabilité. */
        'acategories' => array('label' => 'admin_menu_categories'), /* Catégories. */
        'cat_update'  => array('label' => 'acategories_update_title'), /* Édition catégorie. */
        'cat_create'  => array('label' => 'acategories_create_title'), /* Création catégorie. */
        'atesti'      => array('label' => 'admin_menu_testimonials'), /* Témoignages. */
        'testi_update'=> array('label' => 'atesti_update_title'), /* Édition témoignage. */
        'testi_create'=> array('label' => 'atesti_create_title'), /* Création témoignage. */
        'apartner'    => array('label' => 'admin_menu_partners'), /* Partenaires. */
        'aeval'       => array('label' => 'admin_menu_evaluations'), /* Évaluations. */
        'agadgets'    => array('label' => 'admin_menu_gadgets'), /* Gadgets. */
        'aseminars'   => array('label' => 'admin_menu_seminars'), /* Séminaires. */
        'amessages'   => array('label' => 'Messages'), /* Messages. */
        'afaq'        => array('label' => 'Faq'), /* FAQ. */
        'admin'       => array('label' => 'admin_menu_admin_info'), /* Infos admin. */
        'alist'       => array('label' => 'admin_menu_all_users'), /* Tous les utilisateurs. */
        'acitation'   => array('label' => 'Citations'), /* Citations. */
        'asettings'   => array('label' => 'admin_menu_settings'), /* Paramètres. */
        'affiliation' => array('label' => 'admin_menu_affiliation'), /* Affiliations. */
        'ahelp'       => array('label' => 'admin_menu_help'), /* Aide. */
        'astats'      => array('label' => 'admin_menu_stats'), /* Statistiques. */
    ),
);

/*
|--------------------------------------------------------------------------
| Actions du header mobile (icônes à droite, réutilisable user, admin, etc.)
|--------------------------------------------------------------------------
| page  : identifiant de la page active ($page) pour surbrillance de l'icône
| route : segment route CodeIgniter (ex. u/settings)
| icon  : classe Font Awesome
| label : clé de traduction vc_lang (t()) pour aria-label uniquement (pas de texte visible)
*/
$config['mobile_header_actions'] = array(
    'user' => array(
        array(
            'page'  => 'settings', /* Page Profil (ex-Paramètres). */
            'route' => 'u/settings', /* Lien vers la page profil utilisateur. */
            'icon_svg' => 'user-solid', /* Icône profil pleine. */
            'label' => 'profil', /* Libellé accessibilité uniquement, pas affiché sous l'icône. */
        ),
    ),
    /* Profil admin : icône infos admin dans le header mobile (icône seule, à droite de la cloche). */
    'admin' => array(
        array(
            'page'  => 'admin', /* Page active : infos admin. */
            'route' => 'a/admin', /* Lien vers la page infos admin. */
            'icon'  => 'fa-user', /* Icône infos admin (identique au menu desktop). */
            'label' => 'admin_menu_admin_info', /* Libellé accessibilité uniquement, pas affiché. */
        ),
    ),
);

/*
|--------------------------------------------------------------------------
| Options d'affichage du header mobile par profil (logo, arc, hauteur).
|--------------------------------------------------------------------------
| show_logo   : afficher le logo ULiF à gauche
| show_arc    : afficher l'arc orange décoratif
| height_px   : hauteur du header en pixels (mobile)
| modifier    : classe CSS additionnelle sur <header> (ex. variante compacte admin)
*/
$config['mobile_header_options'] = array(
    'user' => array(
        'show_logo' => TRUE, /* Logo visible pour l'espace utilisateur. */
        'show_arc'  => TRUE, /* Arc orange visible pour l'espace utilisateur. */
        'height_px' => 80, /* Hauteur standard du header user. */
        'modifier'  => '', /* Pas de classe modificateur pour le profil user. */
    ),
    'admin' => array(
        'show_logo' => FALSE, /* Pas de logo dans le header admin mobile. */
        'show_arc'  => FALSE, /* Pas d'arc orange dans le header admin mobile. */
        'height_px' => 64, /* Header admin légèrement plus compact. */
        'modifier'  => 'ulif_mobile_header--admin', /* Classe CSS variante admin compacte. */
    ),
);

/*
|--------------------------------------------------------------------------
| Route messagerie du header mobile par profil (cloche notifications).
|--------------------------------------------------------------------------
*/
$config['mobile_header_messages_routes'] = array(
    'user'  => 'u/messages', /* Messagerie utilisateur. */
    'admin' => 'a/amessages', /* Messagerie admin. */
);
