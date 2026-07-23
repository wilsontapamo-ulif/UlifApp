import { test, expect } from '@playwright/test';
import { NEW_USER, URLS } from './fixtures/test-data';

test.describe('Regression : Creation utilisateur', () => {
  test('@regression Un nouvel utilisateur peut creer un compte avec les vrais formulaires', async ({ page }) => {
    await page.goto(URLS.register, { waitUntil: 'domcontentloaded', timeout: 60000 });

    // Formulaire auth redesigné : floating labels (placeholder=" "), plus de date/sexe/profession.
    await page.locator('input[name="nom"]').waitFor({ state: 'visible', timeout: 30000 });

    await page.locator('input[name="nom"]').fill('Test');
    await page.locator('input[name="prenom"]').fill('Utilisateur');
    await page.locator('input[name="email"]').fill(NEW_USER.email);
    await page.locator('input[name="telephone"]').fill(NEW_USER.phone);
    await page.locator('input[name="mdp"]').fill(NEW_USER.password);
    await page.locator('input[name="passcf"]').fill(NEW_USER.confirmPassword);
    await page.locator('input[name="terms"]').check();

    const captchaLabel = page.locator('.ulif-captcha span').first();
    await captchaLabel.waitFor({ state: 'visible', timeout: 30000 });
    const captchaText = (await captchaLabel.textContent()) || '';
    const numbers = captchaText.match(/\d+/g);
    if (!numbers || numbers.length < 2) {
      throw new Error(`Captcha illisible: "${captchaText}"`);
    }

    await page.locator('input[name="captcha_answer"]').fill(
      (Number(numbers[0]) + Number(numbers[1])).toString()
    );

    await page.locator('input[name="honeypot_email"]').fill('');

    await Promise.all([
      page.waitForLoadState('domcontentloaded').catch(() => {}),
      page.locator('button.ulif-auth-submit, button[type="submit"]').first().click({ noWaitAfter: true }),
    ]);

    await page.waitForURL(/connexion|dashboard|activation|inscription/i, { timeout: 60000 });
  });
});
