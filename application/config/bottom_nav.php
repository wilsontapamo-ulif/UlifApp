<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Profils du menu bottom mobile (réutilisable user, admin, etc.)
|--------------------------------------------------------------------------
| page     : identifiant de la page active ($page dans le contrôleur)
| route    : segment route CodeIgniter (ex. u/dashboard)
| icon     : classe Font Awesome
| label    : clé de traduction vc_lang (t())
| badge    : optionnel — "messages" affiche le badge de messages non lus
*/
$config['bottom_nav_profiles'] = array(
    'user' => array(
        array(
            'page'  => 'dashboard',
            'route' => 'u/dashboard',
            'icon_svg' => 'home-solid',
            'label' => 'my_space',
        ),
        array(
            'page'  => 'courses',
            'route' => 'u/courses',
            'icon_svg' => 'courses-solid',
            'label' => 'cours',
        ),
        array(
            'page'  => 'stats',
            'route' => 'u/stats',
            'icon_svg' => 'stats-solid',
            'label' => 'my_stats',
        ),
        array(
            'page'  => 'messages',
            'route' => 'u/messages',
            'icon_svg' => 'messages-solid',
            'label' => 'Messages',
            'badge' => 'messages',
        ),
        array(
            'page'  => 'paiements',
            'route' => 'u/paiements',
            'icon_svg' => 'wallet-solid',
            'label' => 'Transactions',
        ),
        /* Profil retiré du bottom menu : déplacé dans le header mobile (icône à droite de la cloche). */
    ),
    /* Profil admin : bottom menu mobile (Accueil, Cours, +, Transactions, Comptabilité). */
    'admin' => array(
        array(
            'page'  => 'adashboard', /* Page active : tableau de bord admin. */
            'route' => 'a/adashboard', /* Lien vers l'accueil admin. */
            'icon'  => 'fa-home', /* Icône accueil. */
            'label' => 'admin_menu_home', /* Libellé « Accueil ». */
        ),
        array(
            'page'  => 'acourses', /* Page active : gestion des cours. */
            'route' => 'a/acourses', /* Lien vers la liste des cours admin. */
            'icon'  => 'fa-graduation-cap', /* Icône cours. */
            'label' => 'cours', /* Libellé « Cours ». */
        ),
        array(
            'page'  => 'amore', /* Page active : hub « + » (options supplémentaires). */
            'route' => 'a/amore', /* Lien vers la page temporaire regroupant le reste du menu. */
            'icon'  => 'fa-plus', /* Icône plus (bouton central surélevé). */
            'label' => 'admin_menu_more', /* Libellé accessibilité « Plus ». */
            'type'  => 'hub', /* Type spécial : rendu bouton central orange. */
        ),
        array(
            'page'  => 'apaiements', /* Page active : transactions admin. */
            'route' => 'a/apaiements', /* Lien vers les transactions. */
            'icon'  => 'fa-money', /* Icône transactions. */
            'label' => 'Transactions', /* Libellé « Transactions ». */
        ),
        array(
            'page'  => 'comptable', /* Page active : comptabilité (route user, accès admin). */
            'route' => 'u/comptable', /* Lien vers la page comptabilité. */
            'icon'  => 'fa-university', /* Icône comptabilité. */
            'label' => 'comptable_menu_label', /* Libellé « Comptabilité ». */
        ),
    ),
);

/*
|--------------------------------------------------------------------------
| Libellés aria-label du bottom menu par profil (accessibilité).
|--------------------------------------------------------------------------
*/
$config['bottom_nav_aria_labels'] = array(
    'user'  => 'Navigation espace utilisateur', /* aria-label profil user. */
    'admin' => 'Navigation espace administrateur', /* aria-label profil admin. */
);

/* Pages de détail qui conservent l'onglet parent actif. */
$config['bottom_nav_page_aliases'] = array(
    'user' => array(
        'product' => 'courses',
        'follow' => 'courses',
    ),
    'admin' => array(
        'product' => 'acourses',
        /* Le hub « + » n’est plus une page : amore ne marque plus l’onglet hub actif. */
    ),
);
