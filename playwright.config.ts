import { defineConfig, devices } from '@playwright/test';
import dotenv from 'dotenv';
import path from 'path';

dotenv.config({ path: path.resolve(process.cwd(), '.env.e2e'), override: true });

const e2eUrl = process.env.APP_URL || 'http://127.0.0.1:8010';

export default defineConfig({
  testDir: './tests',
  testMatch: ['**/*.spec.ts'],
  fullyParallel: false,
  workers: 1,
  reporter: [
    ['html', { outputFolder: 'playwright-report', open: 'never' }],
    ['list']
  ],
  use: {
    baseURL: e2eUrl,
    trace: 'on-first-retry',
    screenshot: 'only-on-failure',
  },
  webServer: {
    command: 'php scripts/e2e-prepare.php && php artisan migrate:fresh --force --env=e2e && php artisan db:seed --class=E2eTestSeeder --force --env=e2e && php artisan serve --host=127.0.0.1 --port=8010 --env=e2e',
    url: e2eUrl,
    reuseExistingServer: false,
    timeout: 120000,
  },
  projects: [
    {
      name: 'chromium',
      use: { ...devices['Desktop Chrome'] },
    },
  ],
});
