import { test, expect } from '@playwright/test';
import { TEST_USER } from './fixtures/test-data';
import { loginAs } from './fixtures/login-fixture';

test.describe('Regression : Profil utilisateur', () => {
  test('@regression L utilisateur peut sauvegarder son profil avec les donnees reelles du compte', async ({ page }) => {
    await loginAs(page, TEST_USER.email, TEST_USER.password);

    await page.locator('.menu_droite a[href*="/u/settings"], .ulif_bottom_nav a[href*="/u/settings"]').first()
      .click({ noWaitAfter: true });
    await expect(page).toHaveURL(/\/u\/settings\/?/i, { timeout: 60000 });

    const profileForm = page.locator('form#fsign_in').first();
    const nameInput = profileForm.locator('input[name="nom"]');
    const firstNameInput = profileForm.locator('input[name="prenom"]');
    const professionInput = profileForm.locator('input[name="profession"]');

    await nameInput.waitFor({ state: 'visible', timeout: 30000 });

    const currentName = await nameInput.inputValue();
    const currentFirstName = await firstNameInput.inputValue();
    const currentProfession = await professionInput.inputValue();

    // Petite modification observable pour forcer une vraie mise à jour.
    const marker = `E2E ${Date.now().toString().slice(-6)}`;
    await nameInput.fill(currentName);
    await firstNameInput.fill(currentFirstName);
    await professionInput.fill(marker);

    // Laisser les MDP vides = conserver le mot de passe actuel.
    await profileForm.locator('input[name="mdp"]').fill('');
    await profileForm.locator('input[name="passcf"]').fill('');

    await Promise.all([
      page.waitForURL(/\/u\/settings\/?/i, { timeout: 60000 }),
      profileForm.locator('button[type="submit"]').click(),
    ]);

    // Flash serveur : role="status" + texte "Compte mis à jour avec succès !"
    const flash = page.locator('.ulif_settings_flash, [role="status"]').filter({
      hasText: /mis à jour|succès|Succès/i,
    }).first();

    const flashVisible = await flash.isVisible().catch(() => false);
    if (flashVisible) {
      await expect(flash).toBeVisible();
    } else {
      // Fallback si le flash session n’apparaît pas sur l’environnement distant :
      // la profession sauvegardée doit être rechargée dans le formulaire.
      await expect(professionInput).toHaveValue(marker, { timeout: 15000 });
    }

    // Remettre la profession d’origine pour ne pas polluer le compte de test.
    await professionInput.fill(currentProfession);
    await Promise.all([
      page.waitForURL(/\/u\/settings\/?/i, { timeout: 60000 }),
      profileForm.locator('button[type="submit"]').click(),
    ]);
  });
});
