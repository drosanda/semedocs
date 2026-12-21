import { test, expect } from '@playwright/test'

// Third-party widgets (ads, fonts, badges, search) are not what we test, keep the suite offline.
test.beforeEach(async ({ page }) => {
  await page.route(/^https?:\/\/(?!localhost)/, (route) => route.abort())
})

const pages = [
  { path: '/', title: /Seme Framework/ },
  { path: '/4.0', title: /Seme Framework 4 Documentation/ },
  { path: '/4.0/controller/loadlayout', title: /loadLayout/i },
  { path: '/id', title: /Seme Framework 4/ },
  { path: '/id/controller/loadlayout', title: /loadLayout/i },
  { path: '/3.2', title: /Seme Framework/ },
  { path: '/deployment', title: /Seme Framework/ },
  { path: '/issue', title: /Seme Framework/ }
]

for (const { path, title } of pages) {
  test(`${path} renders without errors`, async ({ page }) => {
    const errors: string[] = []
    page.on('pageerror', (e) => errors.push(e.message))
    const res = await page.goto(path)
    expect(res?.status()).toBe(200)
    await expect(page).toHaveTitle(title)
    await expect(page.locator('footer.footer')).toContainText('©')
    expect(errors).toEqual([])
  })
}

test('code samples are rendered and highlighted', async ({ page }) => {
  await page.goto('/4.0/controller/loadlayout')
  await expect(page.locator('pre code.hljs').first()).toBeVisible()
})

test('sidebar opens from the menu button and navigates', async ({ page }) => {
  await page.goto('/4.0')
  await page.getByRole('button', { name: 'Toggle sidebar' }).click()
  await page.locator('#sidebar1 a[href="/4.0/requirements"]').click()
  await page.waitForURL('**/4.0/requirements**')
  await expect(page.locator('footer.footer')).toBeVisible()
})

test('unknown routes show the error page with a 404', async ({ page }) => {
  const res = await page.goto('/4.0/this-page-does-not-exist')
  expect(res?.status()).toBe(404)
})

test('sitemap and robots are served', async ({ request }) => {
  expect((await request.get('/robots.txt')).ok()).toBe(true)
  const sitemap = await request.get('/sitemap.xml')
  expect(sitemap.ok()).toBe(true)
  expect(await sitemap.text()).toContain('/4.0')
})
