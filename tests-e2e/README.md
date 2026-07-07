# 🎭 Tests E2E avec Playwright pour UlifApp

> **⚠️ ATTENTION : Les tests utilisent des données RÉELLES (compte de production).**
> Ne modifiez pas le fichier `tests/fixtures/test-data.ts` sans coordination avec l'équipe.



Chaque développeur doit faire ces étapes **une seule fois** sur sa machine :

### Étape 1 : Cloner le projet et installer les dépendances
```bash
# 1. Aller dans le dossier du projet
cd c:/xampp/htdocs/ulifApp   # ou votre dossier local

# 2. Installer les dépendances Playwright
cd tests-e2e
npm install

# 3. Installer le navigateur Chromium (uniquement Chromium, pas les 3 navigateurs)
npx playwright install chromium

# 4. Vérifier que tout est OK
npx playwright test --list
```
> ⏱️ Cette installation prend ~2 minutes la première fois.

### Étape 2 : Configuration

1. Ouvrez le fichier `tests-e2e/tests/fixtures/test-data.ts`
2. Vérifiez que les identifiants sont les bons (⚠️ données réelles)

### Étape 3 : Vérifier que le site est accessible
```bash
# Testez que dev.ulif.app répond dans votre navigateur
# Si ce n'est pas le cas, vous pouvez :
# - Utiliser un VPN si nécessaire
# - Lancer votre serveur local et modifier playwright.config.ts
```

---

## 🏃 Lancement des tests

### Mode visible (navigateur s'affiche) - RECOMMANDÉ
```bash
cd tests-e2e
npx playwright test --headed
```
> Le navigateur s'ouvre, vous voyez les actions en direct.

### Mode invisible (headless) - PLUS RAPIDE
```bash
cd tests-e2e
npx playwright test
```
> Les tests s'exécutent en arrière-plan, idéal pour GitHub Actions.

### Un seul test spécifique
```bash
npx playwright test tests/connexion-reussie.spec.ts --headed
```

### Voir le rapport HTML après exécution
```bash
npx playwright show-report
```

---

## 🎬 Codegen vs Playwright Test

### Codegen : pour ENREGISTRER un nouveau test
```bash
npx playwright codegen https://dev.ulif.app
```
- Ouvre le navigateur + un inspecteur
- Vous cliquez/naviguez, le code se génère automatiquement
- À utiliser pour **créer le squelette** d'un nouveau test
- Copiez ensuite le code généré dans un fichier `.spec.ts` dans `tests/`

### Playwright Test : pour EXÉCUTER les tests existants
```bash
npx playwright test --headed
```
- Exécute les tests déjà écrits
- À utiliser pour **vérifier que tout fonctionne** après un changement

---

## 📁 Éviter les fichiers inutiles sur Git

Le fichier `.gitignore` à la racine du projet contient déjà ces entrées :
```gitignore
# Playwright - Tests E2E
tests-e2e/node_modules/     # Dépendances npm (lourdes)
tests-e2e/playwright-report/ # Rapports HTML générés
tests-e2e/test-results/     # Captures d'écran, vidéos d'échec
```

**Ce qui est commité :**
- ✅ `tests-e2e/package.json` (dépendances)
- ✅ `tests-e2e/package-lock.json` (versions exactes)
- ✅ `tests-e2e/playwright.config.ts` (configuration)
- ✅ `tests-e2e/tests/` (les tests)
- ✅ `tests-e2e/README.md` (documentation)

**Ce qui N'EST PAS commité :**
- ❌ `tests-e2e/node_modules/` (~200 Mo, se régénère avec `npm install`)
- ❌ `tests-e2e/test-results/` (captures d'échec)
- ❌ `tests-e2e/playwright-report/` (rapports HTML)

> Quand vous faites `git status`, vous ne verrez que les fichiers de test, pas les fichiers générés.

---

├── node_modules/             # ❌ IGNORÉ par Git
├── playwright-report/        # ❌ IGNORÉ par Git (rapports générés)
└── test-results/             # ❌ IGNORÉ par Git (captures d'échec)
```

---

## ✏️ Écrire un nouveau test

### Avec Codegen (RECOMMANDÉ pour les nouveaux tests)
```bash
npx playwright codegen https://dev.ulif.app
```
1. Effectuez les actions dans le navigateur
2. Le code se génère automatiquement
3. Copiez-le dans un fichier `tests/06-mon-test.spec.ts`

### Structure d'un test
```typescript
import { test, expect } from '@playwright/test';

test.describe('Ma catégorie', () => {
  test('Description du test', async ({ page }) => {
    await page.goto('https://dev.ulif.app/fr/connexion/');
    await page.fill('input[name="email"]', 'email@test.com');
    await page.click('button[type="submit"]');
    await expect(page.locator('h1')).toContainText('Tableau de bord');
  });
});
```

---

## 🤖 GitHub Actions (CI/CD)

Quand vous pushez sur `dev` :
1. GitHub clone le projet
2. Installe les dépendances avec `npm ci`
3. **Restaure les navigateurs depuis le cache** (2 min économisées)
4. Exécute tous les tests
5. Publie le rapport HTML en artifact

> Le fichier de workflow est dans `.github/workflows/e2e-tests.yml`

---

## ❓ Questions fréquentes

### "J'ai une erreur `TimeoutError`"
→ Le site `dev.ulif.app` est peut-être lent ou inaccessible. Réessayez plus tard.

### "Le navigateur s'ouvre puis se ferme tout seul"
→ Signifie que le test a échoué très rapidement (site inaccessible ou timeout).

### "Comment voir ce qui s'est passé pendant un test ?"
→ Lancez avec `--headed` pour voir le navigateur, ou ouvrez le rapport après :
```bash
npx playwright show-report
```

### "Je veux tester sur ma machine locale"
→ Modifiez `playwright.config.ts` : `baseURL: 'http://localhost/ulifApp'`

### "Mes changements ne sont pas pris en compte"
→ Vérifiez que vous êtes bien dans `tests-e2e/` et pas à la racine.