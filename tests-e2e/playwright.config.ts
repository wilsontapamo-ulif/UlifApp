import { defineConfig, devices } from '@playwright/test';

export default defineConfig({
  testDir: './tests',
  timeout: 120000,
  workers: 1,
  retries: process.env.CI ? 1 : 0,

  use: {
    // Default target: dev. Override with BASE_URL for local or production checks.
    baseURL: process.env.BASE_URL || 'https://dev.ulif.app',
    screenshot: 'only-on-failure',
    trace: 'on-first-retry',
    actionTimeout: 20000,
    navigationTimeout: 90000,
    ignoreHTTPSErrors: true,
  },

  projects: [
    {
      name: 'chromium',
      use: { ...devices['Desktop Chrome'] },
    },
  ],

  reporter: [
    ['list'],
    ['html', { outputFolder: 'playwright-report', open: 'never' }],
  ],
});
