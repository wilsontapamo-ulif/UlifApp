import { test, expect } from '@playwright/test';
import { loginAs } from './fixtures/login-fixture';

test.describe('Smoke Test : Modules et lecons', () => {
  test('@smoke L utilisateur peut ouvrir des modules gratuits et voir les contenus', async ({ page }) => {
    test.setTimeout(180000);

    await loginAs(page);

    await page.locator('.menu_droite a[href*="/u/courses"], .ulif_bottom_nav a[href*="/u/courses"]').first()
      .click({ noWaitAfter: true });

    const freeModuleLinks = page
      .locator('[data-testid="course-card"][data-access="free"]')
      .getByRole('link', { name: 'Suivre directement' });

    await expect(freeModuleLinks.first()).toBeVisible({ timeout: 60000 });

    const moduleCount = await freeModuleLinks.count();
    expect(moduleCount, 'Le compte de test doit avoir au moins un module gratuit accessible').toBeGreaterThan(0);

    const maxModules = 1;
    for (let i = 0; i < maxModules; i++) {
      await freeModuleLinks.nth(i).click({ noWaitAfter: true });

      await expect.poll(() => page.url(), { timeout: 60000 }).toMatch(/\/fr\/f\//i);
      await expect(page.locator('#course-reader')).toBeVisible({ timeout: 60000 });
      await expect(page.locator('#course-outline')).toBeVisible({ timeout: 60000 });
      await expect(page.locator('[data-reader-format]').first()).toBeVisible({ timeout: 60000 });
      await expect(page.locator('[data-reader-player]')).toBeVisible({ timeout: 60000 });
      await expect(page.getByRole('button', { name: /J'ai terminé/i })).toBeVisible({ timeout: 60000 });
    }
  });
});
