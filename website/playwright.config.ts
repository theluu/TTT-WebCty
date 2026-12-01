import { defineConfig, devices } from '@playwright/test';

// Run against a running site: BASE_URL=http://localhost:8080 npx playwright test
export default defineConfig({
    testDir: './tests/e2e',
    timeout: 30_000,
    retries: process.env.CI ? 1 : 0,
    use: { baseURL: process.env.BASE_URL ?? 'http://localhost:8000', trace: 'retain-on-failure' },
    projects: [
        { name: 'desktop', use: { ...devices['Desktop Chrome'] } },
        { name: 'mobile', use: { ...devices['Pixel 7'] } },
    ],
});
