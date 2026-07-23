import { test, expect } from '@playwright/test';
import { loginAs } from './fixtures/login-fixture';

const PRODUCT_PATH = '/fr/product/1686142588';

test.describe('Fiche formation redesignée', () => {
  test('@smoke @mobile le partage, les favoris et les actions mobiles restent accessibles', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto(PRODUCT_PATH, { waitUntil: 'domcontentloaded', timeout: 90000 });

    await expect(page.locator('#product-title')).toBeVisible();
    await expect(page.locator('.ulif-product-cover')).toBeVisible();

    const firstLesson = page.locator('#product-program .ulif-product-lesson').first();
    await expect(firstLesson).toHaveAttribute('href', /\/fr\/f\/[^/]+\/[^/]+\/1$/);
    await expect(page.locator('.ulif-product-lesson-modal')).toHaveCount(0);

    const metaImage = await page.locator('meta[property="og:image"]').getAttribute('content');
    const coverImage = await page.locator('.ulif-product-cover').getAttribute('src');
    expect(metaImage).toBeTruthy();
    expect(metaImage).toBe(coverImage);
    expect(metaImage).toContain('mod1686142588');

    const mobileActions = page.locator('.ulif-product-mobile-actions');
    await expect(mobileActions).toBeVisible();
    const startButton = mobileActions.getByRole('link', { name: 'Commencer le cours' });
    await expect(startButton).toBeVisible();
    await expect(startButton).toHaveCSS('background-color', 'rgb(224, 150, 32)');

    // data-favorite-button : le aria-label passe de "Ajouter" à "Retirer" après clic.
    const favoriteButton = mobileActions.locator('[data-favorite-button]');
    await expect(favoriteButton).toBeVisible();
    const pressedBefore = await favoriteButton.getAttribute('aria-pressed');
    if (pressedBefore !== 'true') {
      await favoriteButton.click();
      await expect(favoriteButton).toHaveAttribute('aria-pressed', 'true');
      await expect(page.locator('#product-action-toast')).toContainText(/favoris/i);
    }

    const hasNativeShare = await page.evaluate(() => typeof navigator.share === 'function');
    if (!hasNativeShare) {
      await mobileActions.locator('[data-share-button]').click();
      await expect(page.locator('#product-share-layer')).toBeVisible();
      await expect(page.locator('.ulif-product-share-preview img')).toHaveAttribute('src', coverImage || '');
    }

    const hasHorizontalOverflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth);
    expect(hasHorizontalOverflow).toBe(false);
  });

  test('@smoke connecté la fiche utilise le shell utilisateur sur desktop et mobile', async ({ page }) => {
    await page.setViewportSize({ width: 1280, height: 900 });
    await loginAs(page);
    await page.goto(PRODUCT_PATH, { waitUntil: 'domcontentloaded', timeout: 90000 });

    await expect(page.locator('.menu_droite')).toBeVisible();
    await expect(page.locator('.menu_droite a[href*="/u/courses"]')).toBeVisible();
    await expect(page.locator('.menu_principal')).toHaveCount(0);
    await expect(page.locator('.ulif-dashboard-topbar-shell, .ulif-user-sidebar, #ulif-user-sidebar').first()).toBeVisible();

    await page.setViewportSize({ width: 390, height: 844 });
    const mobileActions = page.locator('.ulif-product-mobile-actions');
    const bottomNav = page.locator('.ulif_bottom_nav');
    await expect(mobileActions).toBeVisible();
    await expect(bottomNav).toBeVisible();

    const positions = await page.evaluate(() => {
      const actions = document.querySelector('.ulif-product-mobile-actions')!.getBoundingClientRect();
      const nav = document.querySelector('.ulif_bottom_nav')!.getBoundingClientRect();
      return { actionsBottom: actions.bottom, navTop: nav.top };
    });
    expect(positions.actionsBottom).toBeLessThanOrEqual(positions.navTop + 2);
  });
});
