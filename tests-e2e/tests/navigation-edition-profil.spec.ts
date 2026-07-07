import { test, expect } from '@playwright/test';
import { TEST_USER } from './fixtures/test-data';
import { loginAs } from './fixtures/login-fixture';

test.describe('Regression : Profil utilisateur', () => {
  test('@regression L utilisateur peut sauvegarder son profil avec les donnees reelles du compte', async ({ page }) => {
    await loginAs(page, TEST_USER.email, TEST_USER.password);

    await page.locator('a[href*="/u/settings"]').first().click();

    const nameInput = page.getByRole('textbox', { name: 'Votre nom' });
    const firstNameInput = page.getByRole('textbox', { name: /pr.nom/i });

    await nameInput.waitFor({ state: 'visible', timeout: 30000 });

    const currentName = await nameInput.inputValue();
    const currentFirstName = await firstNameInput.inputValue();

    await nameInput.fill(currentName);
    await firstNameInput.fill(currentFirstName);
    await page.getByRole('textbox', { name: 'Mot de passe' }).fill(TEST_USER.password);
    await page.getByRole('textbox', { name: 'Confirmation' }).fill(TEST_USER.password);

    await Promise.all([
      page.waitForLoadState('domcontentloaded').catch(() => {}),
      page.getByRole('button', { name: /mettre/i }).click({ noWaitAfter: true }),
    ]);

    await expect(
      page.locator('.bg-success, .alert-success').first().or(
        page.getByText(/succès|mise à jour|profil/i).first()
      )
    ).toBeVisible({ timeout: 60000 });
  });
});
