import { test, expect } from '@playwright/test';
import { loginAs, visibleAppNav } from './fixtures/login-fixture';

test.describe('Smoke Test 1 : Connexion reussie', () => {
  test('@smoke @critical Un utilisateur valide peut se connecter et acceder au tableau de bord', async ({ page }) => {
    await loginAs(page);

    await expect(page).toHaveURL(/.*dashboard.*/);
    await expect(visibleAppNav(page)).toBeVisible({ timeout: 60000 });
  });
});
