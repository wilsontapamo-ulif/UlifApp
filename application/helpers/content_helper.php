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

        // Normaliser les apostrophes courbes (U+2019, U+2018) en apostrophes droites
        $plain = str_replace(array("\xe2\x80\x99", "\xe2\x80\x98"), "'", $plain);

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

            // --- MODULE TITLES & DESCRIPTIONS (from database) ---
            'SIX CHOSES ESSENTIELLES QU\'UN ENTREPRENEUR DOIT ABSOLUMENT MAÎTRISER' => 'SIX ESSENTIAL THINGS AN ENTREPRENEUR MUST ABSOLUTELY MASTER',
            'HUIT RAISONS POUR LESQUELLES VOUS DEVEZ ABSOLUMENT SORTIR DE DETTES' => 'EIGHT REASONS WHY YOU MUST ABSOLUTELY GET OUT OF DEBT',
            'LIBERTÉ FINANCIÈRE ET LEADERSHIP-SERVITEUR' => 'FINANCIAL FREEDOM AND SERVANT LEADERSHIP',
            'Comment développer le sens de la responsabilité' => 'How to develop a sense of responsibility',
            'COMMENT DÉVELOPPER LE SENS DE LA RESPONSABILITÉ' => 'HOW TO DEVELOP A SENSE OF RESPONSIBILITY',
            'COMMENT GÉRER EFFICACEMENT LES PRESSIONS FINANCIÈRES' => 'HOW TO EFFECTIVELY MANAGE FINANCIAL PRESSURES',
            'COMMENT RESTER FOCALISÉ SUR VOS RÊVES' => 'HOW TO STAY FOCUSED ON YOUR DREAMS',
            'DÉVELOPPER L\'ÉTOFFE D\'ENTREPRENEUR' => 'DEVELOPING THE ENTREPRENEURIAL MINDSET',
            'Chaque homme porte la forme entière de l\'humaine condition » disait Montaigne. Notre caractère multidimensionnel est donc avéré. Mais la diversité et l\'inconnu se résument très souvent en un mot : la connaissance. l\'un des principes fondamentaux de l\'entr' => 'Every man carries the entire form of the human condition, said Montaigne. Our multidimensional nature is therefore proven. But diversity and the unknown very often come down to one word: knowledge. one of the fundamental principles of entr',
            'Chaque homme porte la forme entière de l\'humaine condition » disait Montaigne. Notre caractère multidimensionnel est donc avéré. Mais la diversité et l\'inconnu se résument très souvent en un mot : la connaissance.' => 'Every man carries the entire form of the human condition, said Montaigne. Our multidimensional nature is therefore proven. But diversity and the unknown very often come down to one word: knowledge.',
            'La littératie (ou éducation) financière consiste à se doter des connaissances et des outils nécessaires pour bien comprendre l\'importance de la gestion des finances personnelles, ce qu\'il est avantageux de faire le plus tôt possible dans la vie.' => 'Financial literacy (or education) consists of acquiring the knowledge and tools needed to fully understand the importance of managing personal finances, which is best done as early as possible in life.',
            'La vraie science est une ignorance qui se sait, disait Montaigne. Bâtir une mentalité de responsabilité est dans ce sens un voyage auquel nous invite T. G. SONFFO dans cet ouvrage ô combien porteur de sens et qui va à coup sûr transcender des générations.' => 'True science is an ignorance that knows itself, said Montaigne. Building a mindset of responsibility is in this sense a journey to which T. G. SONFFO invites us in this work, full of meaning and which will surely transcend generations.',
            'Bâtir la richesse exige d\'effectuer une transition vers  un état d\'esprit d\'entrepreneur. Cet état d\'esprit  implique la mise en exergue de certaines variables de réussite dans l\'entrepreneuriat. Celles-ci sont traduites par T. G. SONFFO à travers cet ouv' => 'Building wealth requires a transition to an entrepreneurial mindset. This mindset involves highlighting certain success variables in entrepreneurship. These are translated by T. G. SONFFO through this work',
            'Toutes les grandes réalisations sont nées d\'un rêve, d\'une idée dans l\'esprit d\'une personne. C\'est la raison pour laquelle les scientifiques, les artistes, les physiciens, les inventeurs, les architectes utilisent un puissant instrument qu\'est l\'imaginat' => 'All great achievements are born from a dream, from an idea in a person\'s mind. This is why scientists, artists, physicists, inventors, and architects use a powerful instrument: the imaginat',
            'Savoir tirer parti d\'une situation, quelle qu\'elle soit, est un talent qui peut être travaillé, affûté. Développer ce qu\'il est convenu d\'appeler l\'intelligence des situations, pour retrouver intelligemment l\'équilibre en transformant nos pressions financ' => 'Knowing how to make the most of any situation is a talent that can be worked on and sharpened. Developing what is commonly called situational intelligence, to intelligently regain balance by transforming our financial press',

            // --- CATEGORY LABELS (from database) ---
            'Épargne' => 'Savings',

            // --- LESSON TITLES (from database) ---
            'Introduction' => 'Introduction',
            'Conclusion' => 'Conclusion',
            'Leçon #7 : Le leadership-serviteur vous permet de maintenir et d\'accroître votre pouvoir financier.' => 'Lesson #7: Servant leadership allows you to maintain and increase your financial power.',
            'Leçon #8 : Le leadership-serviteur vous permet de laisser un héritage noble après vous.' => 'Lesson #8: Servant leadership allows you to leave a noble legacy after you.',
            'Avoir le sens des responsabilités impliquent ces deux types de responsabilités. Néanmoins, comme nul n\'est censé enfreindre la loi (ou le règlement d\'une entreprise, les termes d\'un contrat, etc.), la responsabilité éthique est souvent le facteur déterminant pour dire d\'une personne qu\'elle a le sens des responsabilités.' => 'Having a sense of responsibility implies these two types of responsibilities. However, since no one is supposed to break the law (or a company\'s regulations, the terms of a contract, etc.), ethical responsibility is often the determining factor in saying that a person has a sense of responsibility.',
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
        // Normaliser aussi les apostrophes du texte source pour la recherche partielle
        $translated_normalized = normalize_db_text_key($translated);
        uksort($map, function ($a, $b) {
            return strlen($b) - strlen($a);
        });

        foreach ($map as $source => $target) {
            if (stripos($translated_normalized, $source) !== false) {
                $translated = str_ireplace($source, $target, $translated);
                $translated_normalized = str_ireplace($source, $target, $translated_normalized);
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
