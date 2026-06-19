<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('brand_ulif_text')) {
    /**
     * Normalise la marque ULiF vers ULiF.app dans un texte affiché.
     */
    function brand_ulif_text($text)
    {
        if ($text === null || $text === '') {
            return $text;
        }

        $text = preg_replace('/\bULiF(?!\s*\.\s*app)\b/i', 'ULiF.app', $text);
        $text = preg_replace('/\bULIF(?!\s*\.\s*app)\b/', 'ULiF.app', $text);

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
            'Bonjour, veuillez mettre à jour vos comptes sur ULiF.app' => t('msg_update_accounts_title'),
            'Bonjour, veuillez mettre à jour vos comptes sur ULiF.app.' => t('msg_update_accounts_title'),
            'Bonjour, veuillez mettre à jour votre compte sur ULiF.app' => t('msg_update_account_title'),
            'Bonjour, veuillez mettre à jour votre compte sur ULiF.app.' => t('msg_update_account_title'),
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
            'Quelles sont les cibles de ULiF ?' => 'What are the targets of ULiF?',
            'Quelles sont les cibles de ULiF' => 'What are the targets of ULiF',
            'Quelles sont les cibles de ULiF . Toute personne désireuse d\'atteindre la liberté financière.' => 'What are the targets of ULiF ? Any person who wants to reach financial freedom.',
            'Toute personne désireuse d\'atteindre la liberté financière.' => 'Any person who wishes to achieve financial freedom.',
        ];
    }
}

if (!function_exists('localized_db_text')) {
    /**
     * Applique le branding ULiF.app et la traduction EN si nécessaire.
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

        $map = db_text_translation_map();
        $normalized = normalize_db_text_key($text);

        if (isset($map[$normalized])) {
            return brand_ulif_text($map[$normalized]);
        }

        // Si on a un bloc de HTML (liens/ancres) on doit aussi traduire les textes des ancres.
        // Hypothèse: les labels des liens dans la réponse FAQ sont stockés en FR.
        // On traduit le contenu de manière “assez” robuste en remplaçant aussi à l’intérieur de HTML.
        $translated = $text;
        uksort($map, function ($a, $b) {
            return strlen($b) - strlen($a);
        });

        foreach ($map as $source => $target) {
            if (stripos($translated, $source) !== false) {
                $translated = str_ireplace($source, $target, $translated);
            }
        }

        return brand_ulif_text($translated);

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
