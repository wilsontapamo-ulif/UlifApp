# État du projet UlifApp

## 1. Présentation

UlifApp est une plateforme web de formation financière et de développement entrepreneurial basée sur CodeIgniter 3. Le projet propose un catalogue de cours, des abonnements, un espace utilisateur, un back-office administratif et des paiements via Stripe et CamPay.

## 2. Ce qui a déjà été fait

### Fonctionnalités principales
- Application construite sur **CodeIgniter 3** avec structure MVC.
- Gestion des utilisateurs, authentification et espace personnel (`/u/`).
- Interface administrateur accessible via `/a/` pour gérer le contenu et les paiements.
- Support des **cours** : modules, leçons, PDF, audio, vidéo, ePub, PowerPoint.
- Prise en charge des **plans d'abonnement**.
- Intégration des paiements **Stripe** et **CamPay**.
- Système d'affiliation / parrainage implémenté.
- PWA basique supportée avec `manifest.json` et `sw.js`.
- Asset management via `importations/` pour CSS, JS et polices.
- Dossier `uploads/` pour le contenu utilisateur et médias.

### Documentation et configuration
- Documentation principale présente dans `README.md`.
- Guide spécifique PWA dans `PWA_VERIFICATION_GUIDE.md`.
- Documentation des tests E2E dans `tests-e2e/README.md`.
- Exemple de configuration `.env.example` fourni.
- Fichiers de configuration CodeIgniter présents dans `application/config/`.
- Fichiers SQL de migration et initialisation dans `database/`.

### Tests et automatisation
- Présence d'une suite **Playwright E2E** dans `tests-e2e/`.
- Workflow GitHub Actions visible dans `.github/workflows/e2e-tests.yml` (selon documentation de test E2E).
- `package-lock.json` et `tests-e2e/package.json` indiquent un environnement Node/Playwright configuré.

### Contenu du dépôt
- Le dépôt contient le framework CodeIgniter dans `system/`.
- Le projet inclut des fichiers statiques, des proxies (`epub_proxy.php`, `media_proxy.php`), et des ressources de site (manifest, `sitemap.xml`, `sw.js`).

## 3. Ce qui reste à faire

### À terminer ou à vérifier
- Traductions incomplètes : au moins une chaîne REST n'est pas traduite dans `application/language/french/rest_controller_lang.php` et d'autres langues semblent également contenir la même note `//todo translate`.
- Validation des configurations locales : les fichiers `.env` réels et les paramètres de `application/config/*.php` doivent être complétés pour chaque environnement.
- Passage en revue des migrations SQL : vérifier que la base de données cible est bien à jour avec les fichiers du dossier `database/`.
- Exécution et couverture des tests E2E : les tests existent, mais il faut s'assurer qu'ils sont bien exécutés et complets pour toutes les fonctionnalités critiques.
- Documentation opérationnelle : le README est détaillé, mais un backlog formel ou une liste de tâches de développement n'est pas présente dans le dépôt.

### Améliorations techniques possibles
- Mise à jour / audit de sécurité : CodeIgniter 3 et les dépendances PHP sont anciens, il convient de vérifier la compatibilité avec les versions actuelles de PHP et les meilleures pratiques de sécurité.
- Gestion des secrets : il faut s'assurer que les clés Stripe/CamPay et les identifiants SMTP ne sont pas committés et sont définis uniquement en environnement.
- Revue des fichiers `bootstrap.js` et `bootstrap.bundle.js` : ils contiennent des TODOs upstream, mais celles-ci viennent de la bibliothèque Bootstrap et ne sont pas nécessairement des points bloquants du projet.
- Nettoyage des sessions et des fichiers temporaires : le dossier `cisessions/` contient des sessions actives, ce qui est normal en fonctionnement mais mérite un contrôle sur le runtime et la sécurité.
- Tests unitaires / intégration : le dépôt ne semble pas contenir de tests PHP unitaires ou d’intégration backend, uniquement des tests E2E.

### Points de suivi recommandés
- Créer un fichier de backlog ou un board d’issues si ce n’est pas déjà fait.
- Lister précisément les cas d’usage non couverts par les tests existants.
- Vérifier le statut des environnements `dev`, `test` et `production` par rapport à la configuration locale.
- Confirmer le fonctionnement du système de paiement en mode sandbox et production.

## 4. Notes importantes

- Le statut présent dans ce document est basé sur les fichiers visibles dans le dépôt à l’instant.
- Sans accès à un tracker d’issues ou à un environnement de déploiement, il n’est pas possible de savoir exactement quelles tâches internes ont été réalisées en dehors du code source.
- Ce fichier doit être mis à jour après chaque nouveau développement ou validation en environnement réel.
