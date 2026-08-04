<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('brand_ulif_text')) {
    /**
     * Normalise la marque vers ulif.app (toujours en minuscules) dans un texte affiché.
     */
    function brand_ulif_text($text)
    {
        if ($text === null || $text === '') {
            return $text;
        }

        // Toute casse de « ulif.app » / « ulif app » → ulif.app
        $text = preg_replace('/\bulif\s*\.\s*app\b/i', 'ulif.app', $text);
        $text = preg_replace('/\bulif\s+app\b/i', 'ulif.app', $text);
        // « ULiF » / « ULIF » seuls (sans .app déjà présent) → ulif.app
        $text = preg_replace('/\bulif\b(?!\s*\.\s*app)/i', 'ulif.app', $text);

        return $text;
    }
}

if (!function_exists('normalize_db_text_key')) {
    function normalize_db_text_key($text)
    {
        $plain = html_entity_decode(strip_tags((string) $text), ENT_QUOTES, 'UTF-8');
        $plain = preg_replace('/\s+/u', ' ', trim($plain));

        return $plain;
    }
}

if (!function_exists('db_text_translation_map')) {
    /**
     * Correspondances FR -> EN pour le contenu stocké en base (messages, témoignages, etc.).
     */
    function db_text_translation_map()
    {
        return [
            // --- EXISTING STATIC TRANSLATIONS ---
            'Bonjour, veuillez mettre à jour vos comptes sur ulif.app' => t('msg_update_accounts_title'),
            'Bonjour, veuillez mettre à jour vos comptes sur ulif.app.' => t('msg_update_accounts_title'),
            'Bonjour, veuillez mettre à jour votre compte sur ulif.app' => t('msg_update_account_title'),
            'Bonjour, veuillez mettre à jour votre compte sur ulif.app.' => t('msg_update_account_title'),
            'Il est important pour la sécurité de votre compte, de mettre des informations fiables et de rendre votre mot de passe robuste.' => t('msg_account_security'),
            'Il est important pour la sécurité de votre compte, de mettre des informations fiables et de rendre votre mot de passe robuste' => t('msg_account_security'),
            'Veuillez mettre à jour votre mot de passe.' => t('update_pass'),
            'En souscrivant à un abonnement annuel, vous bénéficiez de 50% de réduction sur cet achat.' => t('info_adhesion_m'),
            'En souscrivant à un abonnement annuel, vous  bénéficiez de 50% de réduction sur vos prochains achats.' => t('info_adhesion'),
            'Grâce à votre abonnement, vous bénéficiez de 50% de réduction sur cet achat.' => t('promo_adhesion'),
            'Votre plan d\'abonnement actuel est : Gratuit' => t('your_free_plan'),
            'Votre plan d\'abonnement actuel est : Mensuel' => t('msg_plan_monthly'),
            'Votre plan d\'abonnement actuel est : Annuel' => t('msg_plan_annual'),
            'Votre abonnement a expiré. Veuillez le renouveller' => t('expired_sub'),
            'Consultez tous les messages envoyés' => t('consult_messages'),

            // --- FAQ / ACCORDÉON LINKS TRANSLATION ---
            // Exemple demandé : « Quelles sont les cibles de ULiF ? »
            // Hypothèse: ces textes existent en FR en base et on veut les afficher en EN côté frontend.
            'Quelles sont les cibles de ulif.app ?' => 'What are the targets of ulif.app?',
            'Quelles sont les cibles de ulif.app' => 'What are the targets of ulif.app',
            'Quelles sont les cibles de ulif.app . Toute personne désireuse d\'atteindre la liberté financière.' => 'What are the targets of ulif.app ? Any person who wants to reach financial freedom.',
            'Quelles sont les cibles de ULiF ?' => 'What are the targets of ulif.app?',
            'Quelles sont les cibles de ULiF' => 'What are the targets of ulif.app',
            'Quelles sont les cibles de ULiF . Toute personne désireuse d\'atteindre la liberté financière.' => 'What are the targets of ulif.app ? Any person who wants to reach financial freedom.',
            'Toute personne désireuse d\'atteindre la liberté financière.' => 'Any person who wishes to achieve financial freedom.',
        ];
    }
}

if (!function_exists('localized_db_text')) {
    /**
     * Applique le branding ulif.app et la traduction EN si nécessaire.
     * Utilise d'abord la map statique, puis l'API de traduction auto si configurée.
     */
    function localized_db_text($text, $lang = null)
    {
        if ($text === null || $text === '') {
            return $text;
        }

        $CI =& get_instance();
        $lang = $lang ?: $CI->config->item('language_abbr');

        $text = brand_ulif_text($text);

        if ($lang === 'fr' || $lang === '') {
            return $text;
        }

        // 1. Essayer la map statique d'abord
        $map = db_text_translation_map();
        $normalized = normalize_db_text_key($text);

        if (isset($map[$normalized])) {
            return brand_ulif_text($map[$normalized]);
        }

        // 2. Essayer de remplacer dans le HTML à partir de la map statique
        $translated = $text;
        uksort($map, function ($a, $b) {
            return strlen($b) - strlen($a);
        });

        foreach ($map as $source => $target) {
            if (stripos($translated, $source) !== false) {
                $translated = str_ireplace($source, $target, $translated);
            }
        }

        // Si la map statique a fait des remplacements, retourner
        // if ($translated !== $text) {
            return brand_ulif_text($translated);
        // }

        // // 3. En dernier recours : utiliser l'API de traduction automatique
        // try {
        //     $CI->load->library('translator');
        //     $auto_translated = $CI->translator->translate($text, 'en', 'fr');
        //     if ($auto_translated !== null && $auto_translated !== $text) {
        //         return brand_ulif_text($auto_translated);
        //     }
        // } catch (Exception $e) {
        //     log_message('error', 'Auto-translation failed: ' . $e->getMessage());
        // }

        // return $text;
    }
}

if (!function_exists('localized_db_field')) {
    /**
     * Retourne la valeur localisée d'un champ (supporte libelle_en / description_en si présents).
     */
    function localized_db_field($record, $field, $lang = null)
    {
        $CI =& get_instance();
        $lang = $lang ?: $CI->config->item('language_abbr');
        $localizedField = $field . '_en';

        if ($lang === 'en' && is_object($record) && property_exists($record, $localizedField) && trim((string) $record->$localizedField) !== '') {
            return brand_ulif_text($record->$localizedField);
        }

        if (!is_object($record) || !property_exists($record, $field)) {
            return '';
        }

        return localized_db_text($record->$field, $lang);
    }
}

if (!function_exists('localize_db_records')) {
    function localize_db_records($records, $fields = ['libelle', 'description'], $lang = null)
    {
        if (!is_array($records)) {
            return $records;
        }

        foreach ($records as $record) {
            foreach ($fields as $field) {
                if (!is_object($record) || !property_exists($record, $field)) {
                    continue;
                }

                $record->$field = localized_db_field($record, $field, $lang);
            }
        }

        return $records;
    }
}
