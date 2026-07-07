<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Menu hub « + » admin mobile (options absentes du bottom menu)
|--------------------------------------------------------------------------
| Réutilisable : profils extensibles (admin, futurs comptes, etc.)
| route : segment CodeIgniter (ex. a/acategories)
| icon  : classe Font Awesome
| label : clé de traduction vc_lang (t())
| type  : optionnel — « logout » pour style déconnexion
*/
$config['admin_more_menu_profiles'] = array(
    /* Profil admin : entrées du menu desktop non présentes dans le bottom nav. */
    'admin' => array(
        array(
            'route' => 'a/acategories', /* Lien catégories. */
            'icon'  => 'fa-list', /* Icône catégories. */
            'label' => 'admin_menu_categories', /* Libellé catégories. */
        ),
        array(
            'route' => 'a/atesti', /* Lien témoignages. */
            'icon'  => 'fa-quote-left', /* Icône témoignages. */
            'label' => 'admin_menu_testimonials', /* Libellé témoignages. */
        ),
        array(
            'route' => 'a/apartner', /* Lien partenaires. */
            'icon'  => 'fa-user', /* Icône partenaires. */
            'label' => 'admin_menu_partners', /* Libellé partenaires. */
        ),
        array(
            'route' => 'a/aeval', /* Lien évaluations. */
            'icon'  => 'fa-bar-chart', /* Icône évaluations. */
            'label' => 'admin_menu_evaluations', /* Libellé évaluations. */
        ),
        array(
            'route' => 'a/agadgets', /* Lien gadgets. */
            'icon'  => 'fa-certificate', /* Icône gadgets. */
            'label' => 'admin_menu_gadgets', /* Libellé gadgets. */
        ),
        array(
            'route' => 'a/aseminars', /* Lien séminaires. */
            'icon'  => 'fa-calendar', /* Icône séminaires. */
            'label' => 'admin_menu_seminars', /* Libellé séminaires. */
        ),
        array(
            'route' => 'a/amessages', /* Lien messages admin. */
            'icon'  => 'fa-envelope-o', /* Icône messages. */
            'label' => 'Messages', /* Libellé messages. */
        ),
        array(
            'route' => 'a/afaq', /* Lien FAQ. */
            'icon'  => 'fa-question', /* Icône FAQ. */
            'label' => 'Faq', /* Libellé FAQ. */
        ),
        array(
            'route' => 'a/alist', /* Lien tous les utilisateurs. */
            'icon'  => 'fa-users', /* Icône utilisateurs. */
            'label' => 'admin_menu_all_users', /* Libellé tous les utilisateurs. */
        ),
        array(
            'route' => 'a/acitation', /* Lien citations. */
            'icon'  => 'fa-quote-left', /* Icône citations. */
            'label' => 'Citations', /* Libellé citations. */
        ),
        array(
            'route' => 'a/asettings', /* Lien paramètres (déplacé depuis le header mobile admin). */
            'icon'  => 'fa-cogs', /* Icône paramètres. */
            'label' => 'admin_menu_settings', /* Libellé paramètres. */
        ),
        array(
            'route' => 'deconnexion', /* Lien déconnexion. */
            'icon'  => 'fa-sign-out', /* Icône déconnexion. */
            'label' => 'admin_menu_logout', /* Libellé déconnexion. */
            'type'  => 'logout', /* Style distinct pour la déconnexion. */
        ),
    ),
);
