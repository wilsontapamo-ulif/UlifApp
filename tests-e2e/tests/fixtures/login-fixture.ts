import { expect, Page } from '@playwright/test';
import { URLS, TEST_USER } from './test-data';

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
  await page.locator('a[href*="/u/courses"], a[href*="/u/dashboard"], a[href*="/u/settings"]').first()
    .waitFor({ state: 'visible', timeout: 90000 });
}
