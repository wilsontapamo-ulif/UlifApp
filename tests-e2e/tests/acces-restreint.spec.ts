import { test, expect } from '@playwright/test';
import { URLS } from './fixtures/test-data';

test.describe('Smoke Test : Acces restreint', () => {
  const protectedPages = [
    { name: 'Tableau de bord', url: URLS.dashboard },
    { name: 'Parametres', url: URLS.settings },
    { name: 'Cours', url: URLS.courses },
  ];

  for (const pageInfo of protectedPages) {
    test(`@smoke @critical Un visiteur non connecte est redirige depuis ${pageInfo.name}`, async ({ page }) => {
      await page.goto(pageInfo.url, { waitUntil: 'commit', timeout: 90000 });

      await expect(page).toHaveURL(/connexion|login|sign_in/i, { timeout: 60000 });
    });
  }
});
