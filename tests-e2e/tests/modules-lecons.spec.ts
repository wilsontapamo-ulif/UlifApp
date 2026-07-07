import { test, expect } from '@playwright/test';
import { loginAs } from './fixtures/login-fixture';

test.describe('Smoke Test : Modules et lecons', () => {
  test('@smoke L utilisateur peut ouvrir des modules gratuits et voir les contenus', async ({ page }) => {
    test.setTimeout(180000);

    await loginAs(page);

    await page.locator('a[href*="/u/courses"]').first().click({ noWaitAfter: true });

    const freeModuleLinks = page
      .locator('tr')
      .filter({ hasText: 'Accessible gratuitement' })
      .getByRole('link', { name: 'Suivre directement' });

    await expect(freeModuleLinks.first()).toBeVisible({ timeout: 60000 });

    const moduleCount = await freeModuleLinks.count();
    expect(moduleCount, 'Le compte de test doit avoir au moins un module gratuit accessible').toBeGreaterThan(0);

    const maxModules = 1;
    for (let i = 0; i < maxModules; i++) {
      await freeModuleLinks.nth(i).click({ noWaitAfter: true });

      await expect.poll(() => page.url(), { timeout: 60000 }).toMatch(/\/fr\/f\//i);
      await expect(page.getByRole('heading', { name: /module|contenu/i }).first()).toBeVisible({ timeout: 60000 });
      await expect(page.getByRole('button', { name: /VIDEO|PDF|EPUB|AUDIO|PPTX/i }).first()).toBeVisible({ timeout: 60000 });
    }
  });
});
