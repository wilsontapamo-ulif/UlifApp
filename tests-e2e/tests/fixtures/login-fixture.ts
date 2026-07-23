import { expect, Page } from '@playwright/test';
import { URLS, TEST_USER } from './test-data';

/** Liens de navigation réellement visibles (sidebar desktop ou bottom nav mobile). */
function visibleAppNav(page: Page) {
  return page.locator(
    [
      '.menu_droite a[href*="/u/dashboard"]',
      '.menu_droite a[href*="/u/courses"]',
      '.menu_droite a[href*="/u/settings"]',
      '.ulif_bottom_nav a[href*="/u/dashboard"]',
      '.ulif_bottom_nav a[href*="/u/courses"]',
      '.ulif_bottom_nav a[href*="/u/settings"]',
    ].join(', ')
  ).first();
}

export async function loginAs(
  page: Page,
  email: string = TEST_USER.email,
  password: string = TEST_USER.password
) {
  await page.goto(URLS.login, { waitUntil: 'commit', timeout: 60000 });

  const emailInput = page.locator('input[name="email"], input[type="email"], input[placeholder*="mail"]').first();
  const passwordInput = page.locator('input[name="password"], input[type="password"]').first();

  await emailInput.waitFor({ state: 'visible', timeout: 30000 });
  await passwordInput.waitFor({ state: 'visible', timeout: 30000 });

  await emailInput.fill(email);
  await passwordInput.fill(password);
  await page.getByRole('checkbox', { name: 'Sauvegarder ma session' }).check().catch(() => {});

  const submit = page.getByRole('button', { name: 'Connexion' });
  await expect(submit).toBeEnabled({ timeout: 30000 });

  await submit.click({ noWaitAfter: true });

  // La connexion réussit dès que l’URL espace user est atteinte.
  await expect(page).toHaveURL(/\/u\/(dashboard|courses|settings)/i, { timeout: 90000 });
  // Ne pas cibler les liens role=menuitem cachés des dropdowns topbar/mobile.
  await expect(visibleAppNav(page)).toBeVisible({ timeout: 30000 });
}

export { visibleAppNav };
