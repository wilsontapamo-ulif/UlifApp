# ULiF — Université de la Liberté Financière

Plateforme web d'éducation financière, de croissance personnelle et de développement entrepreneurial.

- **Production** : [https://ulif.app](https://ulif.app)
- **Dev** : [https://dev.ulif.app](https://dev.ulif.app)
- **Test** : [https://test.ulif.app](https://test.ulif.app)

---

## Sommaire

- [Présentation](#présentation)
- [Stack technique](#stack-technique)
- [Prérequis](#prérequis)
- [Installation locale (XAMPP)](#installation-locale-xampp)
- [Configuration](#configuration)
- [Structure du projet](#structure-du-projet)
- [Routes principales](#routes-principales)
- [Base de données](#base-de-données)
- [Paiements](#paiements)
- [PWA](#pwa)
- [Déploiement](#déploiement)
- [Documentation complémentaire](#documentation-complémentaire)

---

## Présentation

ULiF permet aux utilisateurs de :

- Parcourir et acheter des **cours** (modules, leçons, PDF, audio, vidéo, ePub, PowerPoint)
- S'abonner via des **plans d'abonnement**
- Suivre leur progression dans un **espace personnel** (`/u/`)
- Participer au programme **d'affiliation / parrainage**
- Payer via **Stripe** (carte bancaire) ou **CamPay** (Mobile Money)

Les administrateurs disposent d'un back-office (`/a/`) pour gérer le contenu, les utilisateurs, les paiements et les paramètres.

---

## Stack technique

| Composant | Technologie |
|-----------|-------------|
| Framework | CodeIgniter 3.1.5 |
| Langage | PHP ≥ 5.3.7 (déploiement CI : PHP 7.4) |
| Base de données | MySQL / MariaDB (driver `mysqli`) |
| Paiements | Stripe, CamPay |
| Email | SMTP (librairie `Mailer`) |
| Front | Bootstrap, Font Awesome, assets dans `importations/` |
| PWA | `manifest.json`, Service Worker (`sw.js`) |

---

## Prérequis

- **XAMPP** (Apache + MySQL + PHP) ou équivalent
- **Composer** (optionnel, pour les dépendances de dev)
- Base de données MySQL importée (ex. `ulif_db`)
- Fichiers de config locaux non versionnés (voir [Configuration](#configuration))

---

## Installation locale (XAMPP)

### 1. Cloner le dépôt

```bash
git clone https://github.com/UlifDevTeam/UlifApp.git
cd UlifApp
```

Placer le projet dans `C:\xampp\htdocs\UlifApp` (Windows) ou `/var/www/html/UlifApp` (Linux).

### 2. Installer les dépendances Composer (optionnel)

```bash
composer install
```

### 3. Créer la base de données

Importer votre dump SQL dans phpMyAdmin ou via la ligne de commande :

```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS ulif_db CHARACTER SET utf8 COLLATE utf8_general_ci;"
mysql -u root -p ulif_db < chemin/vers/dump.sql
```

Appliquer les migrations incrémentales du dossier `database/` si nécessaire.

### 4. Configurer l'application

Créer les fichiers de configuration locaux (voir section [Configuration](#configuration)).

### 5. Démarrer XAMPP

Démarrer **Apache** et **MySQL**, puis ouvrir :

```
http://localhost/UlifApp/
```

> En local, `.htaccess` peut rediriger vers HTTPS. Acceptez l'avertissement de certificat ou ajustez la règle HTTPS pour le développement.

---

## Configuration

Les fichiers sensibles sont **exclus de Git** (`.gitignore`) et doivent être créés manuellement sur chaque environnement.

### `application/config/database.php`

Fichier absent du dépôt. Exemple pour XAMPP local :

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;

$db['default'] = array(
    'dsn'       => '',
    'hostname'  => getenv('DB_HOST') ?: 'localhost',
    'username'  => getenv('DB_USER') ?: 'root',
    'password'  => getenv('DB_PASS') ?: '',
    'database'  => getenv('DB_NAME') ?: 'ulif_db',
    'dbdriver'  => 'mysqli',
    'dbprefix'  => '',
    'pconnect'  => FALSE,
    'db_debug'  => (ENVIRONMENT !== 'production'),
    'cache_on'  => FALSE,
    'cachedir'  => '',
    'char_set'  => 'utf8',
    'dbcollat'  => 'utf8_general_ci',
    'swap_pre'  => '',
    'encrypt'   => FALSE,
    'compress'  => FALSE,
    'stricton'  => FALSE,
    'failover'  => array(),
    'save_queries' => TRUE
);
```

### `.env` (racine, optionnel)

```env
BASE_URL=http://localhost/UlifApp/

DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=ulif_db

CAMPAY_APP_ID=
CAMPAY_APP_USERNAME=
CAMPAY_APP_PASSWORD=
CAMPAY_PERMANENT_ACCESS_TOKEN=
CAMPAY_WEBHOOK_KEY=
CAMPAY_ENV=development
```

Le fichier `.env` est chargé automatiquement par `application/config/config.php`.

### `application/config/config.php`

Configurer notamment :

- `$config['base_url']` — URL de base du site
- Clés **Stripe** (`stripe_key`, `stripe_secret`)
- Paramètres **SMTP** (envoi d'emails)
- **Facebook Pixel / CAPI** (optionnel)

> Ce fichier est aussi exclu du déploiement automatique. Chaque serveur conserve sa propre version.

### `application/config/campay.php`

Variables CamPay lues depuis `.env` :

- `CAMPAY_APP_ID`
- `CAMPAY_APP_USERNAME`
- `CAMPAY_APP_PASSWORD`
- `CAMPAY_PERMANENT_ACCESS_TOKEN`
- `CAMPAY_WEBHOOK_KEY`
- `CAMPAY_ENV` (`development` / `production`)

### Environnement

Dans `index.php` :

```php
define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');
```

Valeurs possibles : `development`, `testing`, `production`.

---

## Structure du projet

```
UlifApp/
├── index.php                    # Point d'entrée CodeIgniter
├── manifest.json                # Manifest PWA
├── sw.js                        # Service Worker
├── composer.json
├── .env                         # Variables d'environnement (local, gitignored)
│
├── application/
│   ├── config/                  # Configuration (routes, DB, campay, menus…)
│   ├── controllers/
│   │   ├── Pages.php            # Site public + espace utilisateur
│   │   ├── Admin.php            # Back-office admin
│   │   ├── Methods.php          # Méthodes utilitaires / API JSON
│   │   ├── StripePaymentController.php
│   │   ├── Cron.php             # Tâches planifiées (CLI)
│   │   └── Ebook.php            # Lecteur EPUB sécurisé
│   ├── models/
│   │   ├── Admin_model.php
│   │   ├── Plan_model.php
│   │   ├── Article_model.php
│   │   └── Subscription_reminder_model.php
│   ├── views/                   # Vues PHP
│   ├── libraries/               # Stripe SDK, Mailer, REST_Controller, QR code
│   ├── language/                # Traductions (french/, english/)
│   └── templates/               # Templates emails HTML
│
├── system/                      # Core CodeIgniter
├── importations/                # CSS, JS, images, webfonts
├── database/                    # Scripts SQL de migration
├── uploads/                     # Médias uploadés (gitignored)
└── .github/workflows/           # CI/CD déploiement SSH
```

---

## Routes principales

Préfixe de langue optionnel : `/fr/` ou `/en/`.

### Site public

| URL | Description |
|-----|-------------|
| `/` | Page d'accueil |
| `/connexion`, `/inscription` | Authentification |
| `/shop`, `/product/{id}` | Boutique / détail cours |
| `/events`, `/category`, `/testimony` | Événements, catégories, témoignages |
| `/faq`, `/terms`, `/about`, `/contact` | Pages institutionnelles |
| `/abonnement` | Plans d'abonnement |
| `/f/{module}/{leçon}` | Lecteur de cours |
| `/ebook/serve` | Lecteur EPUB |

### Espace utilisateur (`/u/`)

| URL | Description |
|-----|-------------|
| `/u/dashboard` | Tableau de bord |
| `/u/courses` | Mes cours |
| `/u/stats` | Statistiques |
| `/u/messages` | Messagerie |
| `/u/paiements` | Historique paiements |
| `/u/affiliation` | Programme parrainage |
| `/u/settings` | Paramètres compte |

### Back-office admin (`/a/`)

| URL | Description |
|-----|-------------|
| `/a/adashboard` | Dashboard admin |
| `/a/acourses` | Gestion des cours |
| `/a/acategories` | Catégories |
| `/a/alist` | Utilisateurs |
| `/a/apaiements` | Paiements |
| `/a/asettings` | Paramètres |

### Paiements

| URL | Description |
|-----|-------------|
| `/pay`, `/collect` | Paiement CamPay |
| `/make-stripe-payment` | Checkout Stripe |
| `/pay_notification` | Webhook CamPay |

### Cron (CLI uniquement)

```bash
php index.php cron renewal_reminders
```

---

## Base de données

Base par défaut en local : **`ulif_db`**

### Tables principales

| Table | Rôle |
|-------|------|
| `user` | Utilisateurs (type : `user` / `admin`) |
| `module`, `leçon` | Contenu pédagogique |
| `categorie`, `rel_cat_module` | Organisation des cours |
| `acheter`, `paiement` | Achats et transactions |
| `subscription_plans`, `subscription_reminder` | Abonnements et rappels |
| `affiliation` | Programme parrainage |
| `message`, `question`, `faq` | Communication |
| `event`, `temoignage`, `partner`, `citation` | Contenu site |
| `gadget`, `newsletter`, `article` | Extras |

### Migrations SQL (`database/`)

| Fichier | Description |
|---------|-------------|
| `subscription_reminder.sql` | Table rappels d'abonnement |
| `message_read_user.sql` | Colonne `is_read_user` sur `message` |
| `add_payout_transaction_id.sql` | Colonnes CamPay sur `affiliation` |
| `add_unique_payout_transaction_id.sql` | Anti-doublon des commissions CamPay (après la migration précédente) |
| `update_ulif_branding.sql` | Mise à jour branding |

---

## Paiements

### Stripe

- SDK embarqué : `application/libraries/stripe-php/`
- Contrôleur : `StripePaymentController.php`
- Clés configurées dans `config.php`

### CamPay (Mobile Money)

- Config : `application/config/campay.php`
- Webhook : `/pay_notification`
- Décaissements affiliation automatiques

---

## PWA

L'application est installable en tant que Progressive Web App :

- **`manifest.json`** — nom, icônes, thème `#E09620`, mode standalone
- **`sw.js`** — cache réseau-first, mise à jour automatique
- Bannière d'installation (Android) et guide iOS « Sur l'écran d'accueil »

Guide de vérification détaillé : [PWA_VERIFICATION_GUIDE.md](./PWA_VERIFICATION_GUIDE.md)

---

## Déploiement

Déploiement automatique via **GitHub Actions** (SSH + rsync) :

| Branche | Environnement | Cible |
|---------|---------------|-------|
| `main` | test.ulif.app | `/home/sc2lhng6673/test.ulif.app` |
| `dev` | dev.ulif.app | `/home/sc2lhng6673/dev.ulif.app` |

**Secrets GitHub requis** : `SSH_PRIVATE_KEY`, `SSH_USER`

**Fichiers exclus du déploiement** :

- `application/config/database.php`
- `application/config/config.php`
- `application/cache/`, `application/logs/`

Pipeline : checkout → PHP 7.4 → `composer install --no-dev` → rsync SSH.

---

## Langues

| Code | Langue | Fichier |
|------|--------|---------|
| `fr` | Français (défaut) | `application/language/french/vc_lang.php` |
| `en` | Anglais | `application/language/english/vc_lang.php` |

Changement de langue : `/change_language/{fr|en}`

---

## Documentation complémentaire

| Fichier | Contenu |
|---------|---------|
| [PWA_VERIFICATION_GUIDE.md](./PWA_VERIFICATION_GUIDE.md) | Tests et vérification PWA |
| [contributing.md](./contributing.md) | Guide de contribution CodeIgniter |

---

## Équipe

**UlifDevTeam** — [devteam@ulif.app](mailto:devteam@ulif.app)

---

## Licence

Basé sur le framework [CodeIgniter](https://codeigniter.com) — licence MIT.
