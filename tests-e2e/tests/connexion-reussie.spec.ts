import { test, expect } from '@playwright/test';
import { loginAs } from './fixtures/login-fixture';

test.describe('Smoke Test 1 : Connexion reussie', () => {
  test('@smoke @critical Un utilisateur valide peut se connecter et acceder au tableau de bord', async ({ page }) => {
    await loginAs(page);

    await expect(page).toHaveURL(/.*dashboard.*/);
    await expect(
      page.locator('a[href*="/u/courses"], a[href*="/u/dashboard"], a[href*="/u/settings"]').first()
    ).toBeVisible({ timeout: 60000 });
  });
});
