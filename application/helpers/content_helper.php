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

if (!function_exists('fix_utf8_mojibake')) {
    /**
     * Répare un texte doublement encodé (mojibake) fréquent dans la base :
     * les octets UTF-8 (é, è, à, ç, ô, etc.) relus comme latin-1/Windows-1252
     * produisent des suites comme « Ã© », « Ã¨ », « Ã¢ », « â€™ ».
* Renvoie le texte propre en UTF-8 s'il peut être détecté, sinon l'original.
     */
    function fix_utf8_mojibake($text)
    {
        if ($text === null || $text === '') {
            return $text;
        }

        // 1) Décode les entités HTML insérées (<p>, &eacute;, &rsquo;, etc.)
        $plain = html_entity_decode((string) $text, ENT_QUOTES, 'UTF-8');

        // 2) Si le texte est déjà de l'UTF-8 valide et ne montre aucun signe
        //    de mojibake (chaîne comme « Ã© », « â€™ », « Ã‰ »), on le garde tel quel.
        if (mb_check_encoding($plain, 'UTF-8')
            && !preg_match('/Ã.|â€™|â€œ|â€|Â.|Â¨|Â´/', $plain)) {
            return (string) $text;
        }

        // 3) Réinterprète les caractères UTF-8 comme des octets Windows-1252 :
        //    c'est l'opération inverse du double-encodage en base, qui restaure
        //    les accents corrects (Ã© → é, Ã¨ → è, Ã‰ → É, â€™ → ').
        $converted = @mb_convert_encoding($plain, 'Windows-1252', 'UTF-8');
        if ($converted !== false && $converted !== $plain && mb_check_encoding($converted, 'UTF-8')) {
            // Vérifie que le résultat contient bien des accents français attendus
            if (preg_match('/[éèàçôûîÉÈÀÇÔÛÎ]/u', $converted)) {
                return $converted;
            }
        }

        return (string) $text;
    }
}

if (!function_exists('normalize_db_text_key')) {
    function normalize_db_text_key($text)
    {
        // Répare d'abord le mojibake (double encodage) éventuel du texte en base
        $text = fix_utf8_mojibake($text);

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
            'POURQUOI LES PAUVRES DÉPENSENT-ILS PLUS QUE LES RICHES ?' => 'WHY DO THE POOR SPEND MORE THAN THE RICH?',
            'L\'ironie de la vie est visible de plus d\'une manière. Vous est-il déjà arrivé de vous poser la question de savoir pourquoi les enfants des personnes influentes deviennent rarement influents ? C\'est l\'ironie de la vie.' => 'The irony of life is visible in more than one way. Have you ever asked yourself why the children of influential people rarely become influential themselves? That is the irony of life.',
            'Chaque homme porte la forme entière de l\'humaine condition » disait Montaigne. Notre caractère multidimensionnel est donc avéré. Mais la diversité et l\'inconnu se résument très souvent en un mot : la connaissance. l\'un des principes fondamentaux de l\'entr' => 'Every man carries the entire form of the human condition, said Montaigne. Our multidimensional nature is therefore proven. But diversity and the unknown very often come down to one word: knowledge. one of the fundamental principles of entr',
            'Chaque homme porte la forme entière de l\'humaine condition » disait Montaigne. Notre caractère multidimensionnel est donc avéré. Mais la diversité et l\'inconnu se résument très souvent en un mot : la connaissance.' => 'Every man carries the entire form of the human condition, said Montaigne. Our multidimensional nature is therefore proven. But diversity and the unknown very often come down to one word: knowledge.',
            'La littératie (ou éducation) financière consiste à se doter des connaissances et des outils nécessaires pour bien comprendre l\'importance de la gestion des finances personnelles, ce qu\'il est avantageux de faire le plus tôt possible dans la vie.' => 'Financial literacy (or education) consists of acquiring the knowledge and tools needed to fully understand the importance of managing personal finances, which is best done as early as possible in life.',
            'La vraie science est une ignorance qui se sait, disait Montaigne. Bâtir une mentalité de responsabilité est dans ce sens un voyage auquel nous invite T. G. SONFFO dans cet ouvrage ô combien porteur de sens et qui va à coup sûr transcender des générations.' => 'True science is an ignorance that knows itself, said Montaigne. Building a mindset of responsibility is in this sense a journey to which T. G. SONFFO invites us in this work, full of meaning and which will surely transcend generations.',
            'Bâtir la richesse exige d\'effectuer une transition vers  un état d\'esprit d\'entrepreneur. Cet état d\'esprit  implique la mise en exergue de certaines variables de réussite dans l\'entrepreneuriat. Celles-ci sont traduites par T. G. SONFFO à travers cet ouv' => 'Building wealth requires a transition to an entrepreneurial mindset. This mindset involves highlighting certain success variables in entrepreneurship. These are translated by T. G. SONFFO through this work',
            'Toutes les grandes réalisations sont nées d\'un rêve, d\'une idée dans l\'esprit d\'une personne. C\'est la raison pour laquelle les scientifiques, les artistes, les physiciens, les inventeurs, les architectes utilisent un puissant instrument qu\'est l\'imaginat' => 'All great achievements are born from a dream, from an idea in a person\'s mind. This is why scientists, artists, physicists, inventors, and architects use a powerful instrument: the imaginat',
            'Savoir tirer parti d\'une situation, quelle qu\'elle soit, est un talent qui peut être travaillé, affûté. Développer ce qu\'il est convenu d\'appeler l\'intelligence des situations, pour retrouver intelligemment l\'équilibre en transformant nos pressions financ' => 'Knowing how to make the most of any situation is a talent that can be worked on and sharpened. Developing what is commonly called situational intelligence, to intelligently regain balance by transforming our financial press',
            'L\'influence des mots s\'exerce sur la dualité sociale existentielle: la pauvreté et la richesse. Si choisir c\'est renoncer, alors préférer un mot ou un vocabulaire à un autre, est le premier jalon pour marquer un territoire, prendre parti, forger son envi'=> 'The influence of words is exerted on the existential social duality: poverty and wealth. If choosing is renouncing, then preferring one word or vocabulary over another is the first milestone to mark a territory, take sides, forge your envi',

// --- CATEGORY LABELS (from database) ---
            'Épargne' => 'Savings',
            'Développement personnel' => 'Personal development',
            'Développement Personnel' => 'Personal development',
            'Entrepreneuriat' => 'Entrepreneurship',
            'Investissement' => 'Investment',
            'Leadership' => 'Leadership',
            'Gestion de dettes' => 'Debt management',
            'Gestion des dettes' => 'Debt management',
            'Liberté financière' => 'Financial freedom',
            'Éducation financière' => 'Financial education',

// --- MODULE TITLES (from database) ---
            'LA CULTURE DE L\'ÉPARGNE ET LA GESTION DES DETTES' => 'THE CULTURE OF SAVINGS AND DEBT MANAGEMENT',
            'COMMENT STIMULER VOTRE CRÉATIVITÉ EN TANT QU\'ENTREPRENEUR' => 'HOW TO STIMULATE YOUR CREATIVITY AS AN ENTREPRENEUR',
            'LA PRATIQUE DE L\'ÉPARGNE À L\'ÉCOLE DE LA LIBERTÉ FINANCIÈRE' => 'THE PRACTICE OF SAVINGS AT THE SCHOOL OF FINANCIAL FREEDOM',
            'LA CULTURE DE L\'EPARGNE ET LA GESTION DES DETTES' => 'THE CULTURE OF SAVINGS AND DEBT MANAGEMENT',
            'LA PRATIQUE DE L\'EPARGNE À L\'ÉCOLE DE LA LIBERTÉ FINANCIÈRE' => 'THE PRACTICE OF SAVINGS AT THE SCHOOL OF FINANCIAL FREEDOM',
            'LA PRATIQUE DE L\'EPARGNE A L\'ECOLE DE LA LIBERTE FINANCIERE' => 'THE PRACTICE OF SAVINGS AT THE SCHOOL OF FINANCIAL FREEDOM',
            // --- ADDITIONAL MODULE TITLES (from database) ---
            'SIX MAUVAISES RAISONS D\'ÉPARGNER' => 'SIX BAD REASONS TO SAVE',
            'SIX MAUVAISES RAISONS D\'EPARGNER' => 'SIX BAD REASONS TO SAVE',
            'POURQUOI DES INVESTISSEMENTS FINISSENT MAL ET COMMENT ÉVITER QUE CELA NE VOUS ARRIVE' => 'WHY SOME INVESTMENTS END BADLY AND HOW TO PREVENT THAT FROM HAPPENING TO YOU',
            'POURQUOI DES INVESTISSEMENTS FINISSENT MAL ET COMMENT EVITER QUE CELA NE VOUS ARRIVE' => 'WHY SOME INVESTMENTS END BADLY AND HOW TO PREVENT THAT FROM HAPPENING TO YOU',
            'DÉVELOPPER L\'ÉTOFFE D\'ENTREPRENEUR' => 'DEVELOPING THE ENTREPRENEURIAL MINDSET',
            'DEVELOPPER L\'ETOFFE D\'ENTREPRENEUR' => 'DEVELOPING THE ENTREPRENEURIAL MINDSET',
            'LIBERTÉ FINANCIÈRE ET LEADERSHIP-SERVITEUR' => 'FINANCIAL FREEDOM AND SERVANT LEADERSHIP',
            'LIBERTE FINANCIERE ET LEADERSHIP-SERVITEUR' => 'FINANCIAL FREEDOM AND SERVANT LEADERSHIP',
            'COMMENT UTILISER LES PRESSIONS FINANCIÈRES À VOTRE AVANTAGE' => 'HOW TO USE FINANCIAL PRESSURES TO YOUR ADVANTAGE',
            'L\'ENTREPRENEUR ET LE VOCABULAIRE DE LA RICHESSE'=> 'THE ENTREPRENEUR AND THE VOCABULARY OF WEALTH',   
            'COMMENT DEVENIR RICHE' => 'how to become rich',


            // --- LESSON TITLES (from database) ---
            'Introduction' => 'Introduction',
            'Conclusion' => 'Conclusion',
            'Bibliographie' => 'Bibliography',
            'Leçon #7 : Le leadership-serviteur vous permet de maintenir et d\'accroître votre pouvoir financier.' => 'Lesson #7: Servant leadership allows you to maintain and increase your financial power.',
            'Leçon #8 : Le leadership-serviteur vous permet de laisser un héritage noble après vous.' => 'Lesson #8: Servant leadership allows you to leave a noble legacy after you.',
            'Avoir le sens des responsabilités impliquent ces deux types de responsabilités. Néanmoins, comme nul n\'est censé enfreindre la loi (ou le règlement d\'une entreprise, les termes d\'un contrat, etc.), la responsabilité éthique est souvent le facteur déterminant pour dire d\'une personne qu\'elle a le sens des responsabilités.' => 'Having a sense of responsibility implies these two types of responsibilities. However, since no one is supposed to break the law (or a company\'s regulations, the terms of a contract, etc.), ethical responsibility is often the determining factor in saying that a person has a sense of responsibility.',

            // --- RAISON LESSON TITLES (module 5: HUIT RAISONS...) ---
            'Raison #1 : Les dettes étouffent votre génie financier.' => 'Reason #1: Debts stifle your financial genius.',
            'Raison #2 : Les dettes vous poussent à vivre au-dessus de vos moyens.' => 'Reason #2: Debts push you to live beyond your means.',
            'Raison #3 : Les dettes vous empêchent d\'investir de manière efficace.' => 'Reason #3: Debts prevent you from investing effectively.',
            'Raison #4 : Les dettes ont tendance à causer la perte de vos relations.' => 'Reason #4: Debts tend to cause the loss of your relationships.',
            'Raison #5 : Les dettes influencent négativement votre sens des valeurs.' => 'Reason #5: Debts negatively influence your sense of values.',
            'Raison #6 : Les dettes vous maintiennent dans une dépendance totale.' => 'Reason #6: Debts keep you in total dependence.',
            'Raison #7 : Les dettes réduisent considérablement votre estime de soi.' => 'Reason #7: Debts considerably reduce your self-esteem.',
            'Raison #8 : Les dettes développent une mauvaise culture familiale.' => 'Reason #8: Debts develop a bad family culture.',

            // --- RAISON LESSON TITLES (module 22: POURQUOI DES INVESTISSEMENTS...) ---
            'Raison #1 : Les gens investissent leur argent sans investir leur temps.' => 'Reason #1: People invest their money without investing their time.',
            'Raison #2 : Les gens confient leur argent à des investisseurs sans avoir appris à investir eux-mêmes.' => 'Reason #2: People entrust their money to investors without having learned to invest themselves.',
            'Raison #3 : Les gens investissent des montants qu\'ils ne sont pas prêts à perdre.' => 'Reason #3: People invest amounts they are not ready to lose.',
            'Raison #4 : Ceux qui investissent leur argent ignorent les signaux d\'alerte d\'un danger éventuel.' => 'Reason #4: Those who invest their money ignore the warning signs of potential danger.',
            'Raison #5 : Les gens investissent tout leur patrimoine dans un seul projet.' => 'Reason #5: People invest all their wealth in a single project.',
            'Raison #6 : Ceux qui sont responsables des procédures d\'investissement ne sont pas encore eux-mêmes financièrement libres.' => 'Reason #6: Those responsible for investment procedures are not yet financially free themselves.',
            'Raison #7 : Les gens investissent leur argent sans être légalement protégés.' => 'Reason #7: People invest their money without being legally protected.',
            'Raison #8 : Les investisseurs ne sont pas suffisamment patients pour endurer l\'épreuve des investissements infructueux.' => 'Reason #8: Investors are not patient enough to endure the ordeal of unsuccessful investments.',

            // --- RAISON LESSON TITLES (module 28: POURQUOI LES PAUVRES...) ---
            'Raison #1 : Les riches n\'ont plus rien à prouver ; les pauvres ont encore quelque chose à prouver.' => 'Reason #1: The rich have nothing left to prove; the poor still have something to prove.',
            'Raison #2 : Les riches prennent des décisions qui réduisent leurs dépenses ; les pauvres prennent des décisions qui augmentent leurs dépenses.' => 'Reason #2: The rich make decisions that reduce their expenses; the poor make decisions that increase their expenses.',
            'Raison #3 : Les riches choisissent leur standard ; les pauvres subissent un standard.' => 'Reason #3: The rich choose their standard; the poor endure a standard.',
            'Raison #4 : Les riches planifient avant de dépenser ; les pauvres dépensent sans planifier.' => 'Reason #4: The rich plan before spending; the poor spend without planning.',
            'Raison #5 : Les riches ont un mode de dépenses différent de celui des pauvres.' => 'Reason #5: The rich have a different spending pattern from the poor.',
            'Raison #6 : Les riches ont un mode de dépenses différent de celui des pauvres. (2e partie)' => 'Reason #6: The rich have a different spending pattern from the poor. (Part 2)',
            'Raison #7 : Les riches dépensent leur profit ; les pauvres dépensent leur capital.' => 'Reason #7: The rich spend their profit; the poor spend their capital.',

            // --- LEÇON LESSON TITLES (module 4/16: SIX CHOSES...) ---
            'Leçon #1 : Un entrepreneur doit maîtriser la gestion des détails.' => 'Lesson #1: An entrepreneur must master detail management.',
            'Leçon #2 :Un entrepreneur doit maîtriser la gestion du temps.' => 'Lesson #2: An entrepreneur must master time management.',
            'Leçon #3 : Un entrepreneur doit maîtriser la science des relations interpersonnelles.' => 'Lesson #3: An entrepreneur must master the science of interpersonal relationships.',
            'Leçon #4 : Un entrepreneur doit maîtriser son produit.' => 'Lesson #4: An entrepreneur must master his product.',
            'Leçon #5 : Un entrepreneur doit maîtriser son marché.' => 'Lesson #5: An entrepreneur must master his market.',
            'Leçon #6 :Un entrepreneur doit maîtriser le pouvoir du service.' => 'Lesson #6: An entrepreneur must master the power of service.',

            // --- LEÇON LESSON TITLES (module 6/20: DÉVELOPPER L'ÉTOFFE...) ---
            'Leçon #1 : Apprenez à gérer l\'échec.' => 'Lesson #1: Learn to manage failure.',
            'Leçon #2 : Apprenez à gérer les ressources humaines.' => 'Lesson #2: Learn to manage human resources.',
            'Leçon #3 : Apprenez à gérer les ressources financières.' => 'Lesson #3: Learn to manage financial resources.',
            'Leçon #4 : Apprenez à gérer les crises personnelles.' => 'Lesson #4: Learn to manage personal crises.',
            'Leçon #5 : Apprenez à gérer la pression de la croissance.' => 'Lesson #5: Learn to manage the pressure of growth.',
            'Leçon #6 : Apprenez à gérer le succès.' => 'Lesson #6: Learn to manage success.',

            // --- LEÇON LESSON TITLES (module 7/18: COMMENT DÉVELOPPER LE SENS...) ---
            'Leçon #1 : Réalisez que vous êtes responsable de tout ce qui vous arrive.' => 'Lesson #1: Realize that you are responsible for everything that happens to you.',
            'Leçon #2 : Efforcez-vous de sortir de votre précarité par vos propres moyens.' => 'Lesson #2: Strive to get out of your precariousness by your own means.',
            'Leçon #3 : Efforcez-vous de sortir de votre précarité par vos propres moyens. (2e partie)' => 'Lesson #3: Strive to get out of your precariousness by your own means. (Part 2)',
            'Leçon #4 : Sauvez les générations futures d\'une précarité éventuelle.' => 'Lesson #4: Save future generations from potential precariousness.',
            'Leçon #5 : Éduquez autant que vous pouvez les jeunes générations.' => 'Lesson #5: Educate the younger generations as much as you can.',
            'Leçon #6 : Pensez en termes de contribution.' => 'Lesson #6: Think in terms of contribution.',
            'Leçon #7 : Focalisez-vous sur le bien et sur l\'essentiel.' => 'Lesson #7: Focus on the good and the essential.',
            'Leçon #8 : Bâtissez une mentalité de responsabilité.' => 'Lesson #8: Build a mindset of responsibility.',

            // --- LEÇON LESSON TITLES (module 9/19: COMMENT RESTER FOCALISÉ...) ---
            'Leçon #1 : Répertoriez les forces de distraction.' => 'Lesson #1: List the forces of distraction.',
            'Leçon #2 : Revisitez au besoin vos victoires passées.' => 'Lesson #2: Revisit your past victories when needed.',
            'Leçon #3 : Restez connecté à des énergies positives.' => 'Lesson #3: Stay connected to positive energies.',
            'Leçon #4 : Rejouez le film de votre rêve déjà accompli.' => 'Lesson #4: Replay the movie of your dream already accomplished.',
            'Leçon #5 : Rappelez-vous toujours d\'où vous venez.' => 'Lesson #5: Always remember where you come from.',
            'Leçon #6 : Refusez de vendre vos rêves.' => 'Lesson #6: Refuse to sell your dreams.',
            'Leçon #7 : Répondez de la meilleure des façons.' => 'Lesson #7: Respond in the best possible way.',
            'Leçon #8 : Refermez la porte quand c\'est nécessaire.' => 'Lesson #8: Close the door when necessary.',

            // --- LEÇON LESSON TITLES (module 8/30: COMMENT GÉRER LES PRESSIONS...) ---
            'Leçon #1 : Réalisez objectivement le danger que subir des pressions financières représente.' => 'Lesson #1: Objectively realize the danger that suffering financial pressures represents.',
            'Leçon #2 : Réalisez objectivement le danger que subir des pressions financières représente. (2e Partie)' => 'Lesson #2: Objectively realize the danger that suffering financial pressures represents. (Part 2)',
            'Leçon #3 : Répertoriez méticuleusement les domaines de votre vie qui exercent sur vous une forte pression financière.' => 'Lesson #3: Meticulously list the areas of your life that exert strong financial pressure on you.',
            'Leçon #4 : Revoyez impérativement votre sens des priorités.' => 'Lesson #4: Imperatively review your sense of priorities.',
            'Leçon #5 : Respectez scrupuleusement vos priorités financières.' => 'Lesson #5: Scrupulously respect your financial priorities.',
            'Leçon #6 : Régulez minutieusement vos dépenses afin de créer du surplus.' => 'Lesson #6: Meticulously regulate your expenses to create surplus.',
            'Leçon #7 : Refusez catégoriquement de faire des pressions financières votre priorité majeure.' => 'Lesson #7: Categorically refuse to make financial pressures your major priority.',
            'Leçon #8 : Retrouvez intelligemment l\'équilibre en transformant vos pressions financières en opportunités financières.' => 'Lesson #8: Intelligently regain balance by transforming your financial pressures into financial opportunities.',

            // --- LEÇON LESSON TITLES (module 10/24: COMMENT STIMULER VOTRE CRÉATIVITÉ...) ---
            'Leçon #1 : Encouragez spontanément la créativité autour de vous.' => 'Lesson #1: Spontaneously encourage creativity around you.',
            'Leçon #2 : Entourez-vous permanemment des personnes créatives.' => 'Lesson #2: Permanently surround yourself with creative people.',
            'Leçon #3 : Enfermez-vous habituellement pour penser et écrire. (1ère partie)' => 'Lesson #3: Habitually lock yourself away to think and write. (Part 1)',
            'Leçon #4 : Enfermez-vous habituellement pour penser et écrire. (2e partie)' => 'Lesson #4: Habitually lock yourself away to think and write. (Part 2)',
            'Leçon #5 : Envahissez incessamment votre esprit d\'informations spécialisées. (1ère partie)' => 'Lesson #5: Incessantly fill your mind with specialized information. (Part 1)',
            'Leçon #6 : Envahissez incessamment votre esprit d\'informations spécialisées. (2e partie)' => 'Lesson #6: Incessantly fill your mind with specialized information. (Part 2)',
            'Leçon #7 : Envahissez incessamment votre esprit d\'informations spécialisées. (3e partie)' => 'Lesson #7: Incessantly fill your mind with specialized information. (Part 3)',
            'Leçon #8 : Engagez-vous volontairement dans des activités qui stimulent la créativité.' => 'Lesson #8: Voluntarily engage in activities that stimulate creativity.',

            // --- LEÇON LESSON TITLES (module 12/23: LA PRATIQUE DE L'ÉPARGNE...) ---
            'Leçon #1 : Tout le monde peut épargner.' => 'Lesson #1: Everyone can save.',
            'Leçon #2 : Apprenez à faire compter chacune de vos épargnes.' => 'Lesson #2: Learn to make each of your savings count.',
            'Leçon #3 : L\'épargne est la mère nourricière de la liberté financière.' => 'Lesson #3: Savings is the nurturing mother of financial freedom.',
            'Leçon #4 : La pratique de l\'épargne crée et renforce la mentalité d\'abondance' => 'Lesson #4: The practice of saving creates and strengthens the abundance mindset',
            'Leçon #5 : La pratique de l\'épargne sépare les gagnants des perdants.' => 'Lesson #5: The practice of saving separates winners from losers.',
            'Leçon #6 : L\'épargne est plus efficace lorsqu\'elle est prédéfinie.' => 'Lesson #6: Saving is more effective when it is predefined.',
            'Leçon #7 : La pratique de l\'épargne développe la discipline financière.' => 'Lesson #7: The practice of saving develops financial discipline.',
            'Leçon #8 : Enseignez la pratique de l\'épargne à vos proches.' => 'Lesson #8: Teach the practice of saving to your loved ones.',

            // --- LEÇON LESSON TITLES (module 14/21: LA CULTURE DE L'ÉPARGNE...) ---
            'Leçon #1 : Comprendre l\'incompatibilité entre la culture de l\'épargne et la culture des dettes.' => 'Lesson #1: Understand the incompatibility between the culture of saving and the culture of debt.',
            'Leçon #2 : Quatre croyances destructives relatives aux dettes' => 'Lesson #2: Four destructive beliefs about debt',
            'Leçon #3 : Pourquoi est-il important de sortir des dettes ?' => 'Lesson #3: Why is it important to get out of debt?',
            'Leçon #4 : Deux types de dettes' => 'Lesson #4: Two types of debt',
            'Leçon #5 : Est-il juste d\'épargner lorsqu\'on est endetté ?' => 'Lesson #5: Is it right to save when you are in debt?',
            'Leçon #6 : Comment épargner lorsqu\'on est endetté ?' => 'Lesson #6: How to save when you are in debt?',
            'Leçon #7 :Comment épargner lorsqu\'on est endetté ? (2e partie)' => 'Lesson #7: How to save when you are in debt? (Part 2)',
            'Leçon #8 :Comment épargner lorsqu\'on est endetté ? (3e partie)' => 'Lesson #8: How to save when you are in debt? (Part 3)',

            // --- LEÇON LESSON TITLES (module 25: L'ENTREPRENEUR ET LE VOCABULAIRE...) ---
            'Leçon #1 : Les trois dimensions du vocabulaire de la richesse' => 'Lesson #1: The three dimensions of the vocabulary of wealth',
            'Leçon #2 : Les trois sources principales du vocabulaire de la richesse' => 'Lesson #2: The three main sources of the vocabulary of wealth',
            'Leçon #3 : Le vocabulaire de la richesse et la création des richesses' => 'Lesson #3: The vocabulary of wealth and the creation of wealth',
            'Leçon #4 : Le processus de substitution linguistique' => 'Lesson #4: The process of linguistic substitution',
            'Leçon #5 : Le processus de substitution linguistique (2e partie)' => 'Lesson #5: The process of linguistic substitution (Part 2)',
            'Leçon #6 : Encouragez le vocabulaire de la richesse autour de vous !' => 'Lesson #6: Encourage the vocabulary of wealth around you!',
            'Leçon #7 : Comment encourager le vocabulaire de la richesse autour de vous ?' => 'Lesson #7: How to encourage the vocabulary of wealth around you?',
            'Leçon #8 : Développer le vocabulaire de la richesse : une nécessité absolue' => 'Lesson #8: Developing the vocabulary of wealth: an absolute necessity',

            // --- LEÇON LESSON TITLES (module 29: LIBERTÉ FINANCIÈRE ET LEADERSHIP...) ---
            'Leçon #1 : Le pouvoir de la liberté financière' => 'Lesson #1: The power of financial freedom',
            'Leçon #2 : Le pouvoir du leadership-serviteur' => 'Lesson #2: The power of servant leadership',
            'Leçon #3 : Le pouvoir du leadership-serviteur (2e partie)' => 'Lesson #3: The power of servant leadership (Part 2)',
            'Leçon #4 : L\'absence du leadership-serviteur détourne le pouvoir financier.' => 'Lesson #4: The absence of servant leadership diverts financial power.',
            'Leçon #5 : Le leadership-serviteur vous permet de canaliser votre pouvoir financier dans la bonne direction.' => 'Lesson #5: Servant leadership allows you to channel your financial power in the right direction.',
            'Leçon #6 : Le leadership-serviteur vous permet d\'enrichir d\'autres personnes.' => 'Lesson #6: Servant leadership allows you to enrich other people.',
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

        // 2. Essayer de remplacer dans le texte (en préservant le HTML éventuel)
        //    à partir de la map statique. On nettoie d'abord le mojibake afin que
        //    les clés propres de la map puissent correspondre au texte de la base.
        $translated = fix_utf8_mojibake($text);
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
