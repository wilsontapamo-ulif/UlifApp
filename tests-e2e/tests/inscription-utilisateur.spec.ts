import { test, expect } from '@playwright/test';
import { NEW_USER, URLS } from './fixtures/test-data';

test.describe('Regression : Creation utilisateur', () => {
  test('@regression Un nouvel utilisateur peut creer un compte avec les vrais formulaires', async ({ page }) => {
    await page.goto(URLS.register, { waitUntil: 'commit', timeout: 60000 });

    await page.getByPlaceholder('Entrez votre nom').waitFor({ state: 'visible', timeout: 30000 });

    await page.getByRole('textbox', { name: 'Votre nom' }).fill('Test');
    await page.getByRole('textbox', { name: /pr.nom/i }).fill('Utilisateur');
    await page.getByRole('textbox', { name: 'Adresse e-mail' }).fill(NEW_USER.email);
    await page.getByRole('textbox', { name: /t.l.phone/i }).fill(NEW_USER.phone);
    await page.getByRole('textbox', { name: 'Mot de passe' }).fill(NEW_USER.password);
    await page.getByRole('textbox', { name: 'Confirmation' }).fill(NEW_USER.confirmPassword);

    await page.locator('select[name="day"]').selectOption('4');
    await page.locator('select[name="month"]').selectOption('1');
    await page.getByPlaceholder('YYYY').fill('2004');
    await page.getByLabel('Sexe').selectOption('H');
    await page.getByRole('textbox', { name: 'Profession' }).fill('Developpeur');
    await page.getByRole('checkbox', { name: /conditions/i }).check();

    const captchaLocator = page.locator('.d-flex .h5');
    await captchaLocator.first().waitFor({ state: 'visible', timeout: 30000 });

    const captchaText = await captchaLocator.first().textContent();
    const numbers = captchaText?.match(/\d+/g);
    if (!numbers || numbers.length < 2) {
      throw new Error(`Captcha illisible: "${captchaText || ''}"`);
    }

    await page.getByPlaceholder(/reponse|réponse/i).fill((Number(numbers[0]) + Number(numbers[1])).toString());

    const honeypotMessage = page.locator('text=Veuillez laisser ce champ vide');
    if (await honeypotMessage.isVisible().catch(() => false)) {
      await honeypotMessage.locator('..').locator('input,textarea').first().fill('');
    }

    // Pause pour permettre de remplir manuellement et observer le comportement
    await page.pause();

    await Promise.all([
      page.waitForLoadState('domcontentloaded').catch(() => {}),
      page.getByRole('button', { name: /inscris/i }).click({ noWaitAfter: true }),
    ]);

    await expect(page.locator('.text-danger, .alert-danger, .invalid-feedback')).toHaveCount(0);
    // Attendre que l'URL change (redirection vers connexion ou dashboard) ou qu'un message de succès apparaisse
    await page.waitForURL(/connexion|dashboard|activation/, { timeout: 30000 });
  });
});
