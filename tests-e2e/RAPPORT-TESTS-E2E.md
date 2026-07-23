# Rapport — Tests automatiques E2E UlifApp (Playwright + Codegen)

**Destinataires :** membres de l’équipe Ulif Dev  
**Périmètre :** suite E2E dans `tests-e2e/`  
**Cible par défaut :** [https://dev.ulif.app](https://dev.ulif.app)  
**Date du rapport :** 23 juillet 2026  

---

## 1. Objectif

Les tests automatiques E2E (End-to-End) vérifient les parcours critiques de l’espace **utilisateur** Ulif dans un vrai navigateur, après déploiement ou avant fusion de changements UI.

Ils servent à :

- détecter rapidement les régressions (connexion, accès protégé, cours, fiche produit, profil) ;
- documenter les parcours attendus via du code exécutable ;
- accélérer la création de nouveaux scénarios grâce à **Playwright Codegen** (enregistrement d’actions).

> **Important :** la suite actuelle cible surtout l’**espace membre / utilisateur**, pas encore l’admin complet (hub « + », tableaux admin, etc.).

---

## 2. Stack technique

| Élément | Détail |
|--------|--------|
| Outil | [Playwright](https://playwright.dev/) `@playwright/test` ^1.61 |
| Langage | TypeScript |
| Dossier | `tests-e2e/` à la racine du repo UlifApp |
| Navigateur | **Chrome installé localement** (`channel: 'chrome'`) |
| URL de base | `BASE_URL` ou `https://dev.ulif.app` |
| Rapport | HTML (`playwright-report/`) + captures d’échec |

### Pourquoi Chrome local plutôt que Chromium Playwright ?

Sur certains réseaux (proxy / instabilité), `npm install` et `npx playwright install chromium` échouent avec `ECONNRESET`.  
La config utilise donc le Chrome déjà présent sur la machine :

```ts
use: { ...devices['Desktop Chrome'], channel: 'chrome' }
```

---

## 3. Organisation des fichiers

```
tests-e2e/
├── package.json              # Scripts npm (test, smoke, codegen…)
├── playwright.config.ts      # Config (baseURL, timeouts, Chrome)
├── README.md                 # Guide d’installation rapide
├── RAPPORT-TESTS-E2E.md      # Ce rapport équipe
└── tests/
    ├── fixtures/
    │   ├── test-data.ts      # Comptes / URLs (⚠️ données réelles)
    │   └── login-fixture.ts  # Helper de connexion réutilisable
    ├── acces-restreint.spec.ts
    ├── connexion-reussie.spec.ts
    ├── inscription-utilisateur.spec.ts
    ├── modules-lecons.spec.ts
    ├── navigation-edition-profil.spec.ts
    └── product-redesign.spec.ts
```

**Non versionné (gitignore) :** `node_modules/`, `test-results/`, `playwright-report/`.

---

## 4. Catalogue des tests

Les tests sont classés par **tags** dans le titre :

| Tag | Usage | Commande |
|-----|--------|----------|
| `@smoke` | Contrôles post-déploiement rapides | `npm run test:smoke` |
| `@critical` | Parcours bloquants (auth / accès) | `npm run test:critical` |
| `@regression` | Scénarios plus lourds (inscription, profil) | `npm run test:regression` |
| `@mobile` | Viewport mobile | inclus dans smoke produit |

### 4.1 Smoke / Critical

| Fichier | Scénario | Ce qui est vérifié |
|---------|----------|--------------------|
| `acces-restreint.spec.ts` | Visiteur non connecté | Redirection vers connexion depuis dashboard, paramètres, cours |
| `connexion-reussie.spec.ts` | Connexion valide | Accès au dashboard + navigation visible (sidebar / bottom nav) |
| `modules-lecons.spec.ts` | Modules gratuits | Ouverture d’un module, lecteur `#course-reader` |
| `product-redesign.spec.ts` | Fiche formation | Mobile : CTA, favoris, partage ; connecté : shell user + bottom nav |

### 4.2 Regression

| Fichier | Scénario | Ce qui est vérifié |
|---------|----------|--------------------|
| `inscription-utilisateur.spec.ts` | Création de compte | Formulaire auth redesigné (floating labels + captcha) |
| `navigation-edition-profil.spec.ts` | Mise à jour profil | Sauvegarde paramètres (profession) sans casser le mot de passe |

### 4.3 Helper commun

`loginAs()` dans `fixtures/login-fixture.ts` :

- se connecte via `/fr/connexion/` ;
- attend l’URL espace user (`/u/dashboard|courses|settings`) ;
- attend un lien **visible** de la sidebar ou du bottom nav (évite les `role=menuitem` cachés des dropdowns).

---

## 5. Installation (une fois par machine)

```bash
cd tests-e2e
npm install
```

Si `registry.npmjs.org` coupe la connexion :

```bash
npm install --registry=https://registry.npmmirror.com
```

Vérifier la liste des tests :

```bash
npx playwright test --list
```

> L’installation de Chromium Playwright (`npx playwright install chromium`) est **optionnelle** tant que Chrome est installé et que `channel: 'chrome'` est actif.

---

## 6. Lancer les tests

Depuis `tests-e2e/` :

```bash
# Toute la suite
npm run test

# Smoke seulement (recommandé après un déploiement)
npm run test:smoke

# Regression
npm run test:regression

# Mode visible (navigateur ouvert)
npm run test:headed

# Mode debug pas-à-pas
npm run test:debug

# Interface Playwright UI
npm run test:ui

# Rapport HTML du dernier run
npm run show-report
```

Cible locale (XAMPP) :

```bash
# PowerShell
$env:BASE_URL="http://localhost/UlifApp"; npm run test:smoke
```

Identifiants de test (optionnel, sinon valeurs dans `test-data.ts`) :

```bash
$env:TEST_USER_EMAIL="..."
$env:TEST_USER_PASSWORD="..."
```

---

## 7. Playwright Codegen — créer un nouveau test

**Codegen** enregistre vos clics et génère du code Playwright. C’est l’outil recommandé pour démarrer un scénario.

### 7.1 Lancer Codegen

```bash
cd tests-e2e
npm run codegen
# équivalent :
npx playwright codegen https://dev.ulif.app/fr/
```

Deux fenêtres s’ouvrent :

1. le navigateur (vous jouez le parcours) ;
2. l’inspecteur Playwright (le code se génère en direct).

### 7.2 Bonne pratique d’équipe

1. **Enregistrer** le parcours avec Codegen.  
2. **Copier** le code dans un nouveau fichier `tests/mon-scenario.spec.ts`.  
3. **Nettoyer** le code généré :
   - remplacer les URLs absolues par `baseURL` / `URLS` de `test-data.ts` ;
   - réutiliser `loginAs()` au lieu de rejouer la connexion à la main ;
   - préférer des sélecteurs stables (`name=`, `data-*`, `.menu_droite a[href*="..."]`) ;
   - **éviter** les liens cachés des menus dropdown (`role=menuitem` non ouverts).  
4. **Ajouter un tag** dans le titre : `@smoke`, `@regression`, `@critical`, `@mobile`.  
5. **Exécuter** en headed puis headless.  
6. **Commit** uniquement les fichiers `.spec.ts` / fixtures (pas `test-results/`).

### 7.3 Exemple de squelette après Codegen

```typescript
import { test, expect } from '@playwright/test';
import { loginAs } from './fixtures/login-fixture';

test.describe('Mon parcours', () => {
  test('@smoke Description claire du comportement attendu', async ({ page }) => {
    await loginAs(page);
    await page.goto('/fr/u/courses');
    await expect(page.locator('.menu_droite a[href*="/u/courses"]')).toBeVisible();
  });
});
```

### 7.4 Codegen vs exécution

| Besoin | Commande |
|--------|----------|
| Créer / explorer un parcours | `npm run codegen` |
| Vérifier la suite existante | `npm run test` ou `npm run test:smoke` |
| Comprendre un échec | `npm run test:headed` ou `npm run show-report` |

---

## 8. Règles à respecter (équipe)

1. **Ne pas modifier `test-data.ts` sans accord** — comptes réels de test partagés.  
2. **Ne pas laisser `page.pause()`** dans un test commité (bloque le run headless).  
3. **Ne pas remplir le mot de passe profil** avec un MDP trop court (< 8 car.) : laisser vide pour conserver l’actuel.  
4. **Cibler la navigation visible** (`.menu_droite` / `.ulif_bottom_nav`), pas les items de dropdown fermés.  
5. **Après un redesign UI**, mettre à jour les sélecteurs (ex. floating labels `placeholder=" "` sur inscription).  
6. **Ne pas committer** `node_modules/`, `test-results/`, `playwright-report/`.

---

## 9. Problèmes fréquents et solutions

| Symptôme | Cause probable | Action |
|----------|----------------|--------|
| `ECONNRESET` sur `npm install` | Réseau / registry npm | `npm install --registry=https://registry.npmmirror.com` |
| Échec download Chromium | CDN Playwright bloqué | Garder `channel: 'chrome'` |
| Timeout sur lien `/u/settings` « hidden » | Dropdown topbar, pas la sidebar | Utiliser `.menu_droite a[...]` / `loginAs()` |
| Inscription : placeholder introuvable | Formulaire auth redesigné | Utiliser `input[name="nom"]`, etc. |
| Profil : match sur texte « Profil » caché | Regex trop large | Chercher `.ulif_settings_flash` ou valeur sauvegardée |
| `net::ERR_CONNECTION_CLOSED` | Instabilité réseau vers `dev.ulif.app` | Relancer ; retry déjà actif dans la config |

---

## 10. État connu (juillet 2026)

Après alignement des sélecteurs sur l’UI actuelle :

- **Smoke :** 7/7 OK (accès restreint, connexion, modules, fiche produit).  
- **Regression profil :** OK (assertion flash ou profession rechargée).  
- **Inscription :** scénario adapté au formulaire floating labels + captcha.

Points d’attention restants :

- le flash « Compte mis à jour » n’apparaît pas toujours côté `dev` ; le test profil a un fallback sur la valeur sauvegardée ;  
- la couverture **admin** (menu réduit, hub « + », tableaux) n’est pas encore dans cette suite ;  
- les comptes de test sont **réels** : à manipuler avec prudence.

---

## 11. Checklist avant une PR qui touche l’UI user

- [ ] `cd tests-e2e && npm run test:smoke`  
- [ ] Si vous avez touché auth / profil / inscription → aussi `npm run test:regression`  
- [ ] En cas d’échec → `npm run test:headed` puis `npm run show-report`  
- [ ] Si nouveau parcours → le créer d’abord avec `npm run codegen`, puis le stabiliser  

---

## 12. Contacts / suite

Pour toute question sur la suite E2E : canal équipe Ulif Dev / auteur des specs dans `tests-e2e/`.

**Prochaines évolutions suggérées :**

1. tests smoke admin (bottom nav hub « + », collapse menu latéral) ;  
2. variables d’environnement documentées (sans mots de passe en clair dans le repo) ;  
3. branche CI dédiée si le workflow `.github/workflows/e2e-tests.yml` est actif.

---

*Document interne Ulif — à mettre à jour quand de nouveaux scénarios ou une nouvelle UI cassent les sélecteurs.*
