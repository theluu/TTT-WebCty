import { expect, test } from '@playwright/test';

const pages = ['/en', '/en/services', '/en/about-us', '/en/careers', '/en/news', '/en/contact'];

for (const path of pages) {
    test(`${path} renders without JavaScript errors`, async ({ page }) => {
        const errors: string[] = [];
        page.on('pageerror', (e) => errors.push(e.message));
        page.on('console', (m) => m.type() === 'error' && errors.push(m.text()));
        const res = await page.goto(path);
        expect(res?.status()).toBe(200);
        await expect(page.locator('h1')).toBeVisible();
        await expect(page.locator('footer')).toBeVisible();
        expect(await page.content()).not.toContain('claude.ai/artifact');
        expect(errors).toEqual([]);
    });
}

test('server-rendered HTML contains the content (SSR)', async ({ request }) => {
    const html = await (await request.get('/en')).text();
    expect(html).toContain('<h1');
    expect(html).toContain('Software Outsourcing in Vietnam');
    expect(html).toMatch(/rel="canonical"/);
});

test('unprefixed URLs redirect to English', async ({ page }) => {
    await page.goto('/services');
    await expect(page).toHaveURL(/\/en\/services$/);
});

test('mobile menu opens and closes', async ({ page, isMobile }) => {
    test.skip(!isMobile, 'mobile only');
    await page.goto('/en');
    await page.click('.burger');
    await expect(page.locator('#dr')).toHaveClass(/open/);
    await page.keyboard.press('Escape');
    await expect(page.locator('#dr')).not.toHaveClass(/open/);
});

test('language dropdown switches to Vietnamese on the same page', async ({ page, isMobile }) => {
    test.skip(!!isMobile, 'desktop only');
    await page.goto('/en/services');
    await page.click('.lsw > button');
    await page.click('.lsw a[hreflang="vi"]');
    await expect(page).toHaveURL(/\/vi\/services$/);
    await expect(page.locator('html')).toHaveAttribute('lang', 'vi');
});

test('contact form submits and shows confirmation', async ({ page }) => {
    await page.goto('/en/contact');
    await page.waitForTimeout(2200); // humans need > 2s (time trap)
    await page.fill('#c-name', 'E2E Tester');
    await page.fill('#c-email', `e2e+${Date.now()}@example.test`);
    await page.check('.ck input');
    await page.click('button.submit');
    await expect(page.locator('.done.show')).toContainText('Thank you, E2E');
});

test('contact form shows validation without consent', async ({ page }) => {
    await page.goto('/en/contact');
    await page.fill('#c-name', 'No Consent');
    await page.fill('#c-email', 'nc@example.test');
    await page.click('button.submit');
    await expect(page.locator('.err')).toContainText('Privacy Policy');
});

test('hydrates the server-rendered DOM instead of re-rendering it', async ({ page }) => {
    await page.addInitScript(() => {
        document.addEventListener('readystatechange', () => {
            if (document.readyState === 'interactive') (window as any).__ssrH1 = document.querySelector('h1');
        });
    });
    await page.goto('/en');
    await page.waitForLoadState('networkidle');
    const same = await page.evaluate(() => (window as any).__ssrH1 !== null && (window as any).__ssrH1 === document.querySelector('h1'));
    expect(same).toBe(true);
});
