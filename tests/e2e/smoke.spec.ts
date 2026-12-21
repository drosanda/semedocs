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
  { path: '/3.2/en', title: /Seme Framework version 3.2.5/ },
  { path: '/3.2/en/controller/input', title: /Seme Framework 3.2.5/ },
  { path: '/3.2/id/controller/input', title: /Seme Framework 3.2.5/ },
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

test('legacy /3.2 URLs redirect (301) to /3.2/en', async ({ request }) => {
  for (const [from, to] of [['/3.2', '/3.2/en'], ['/3.2/controller/input', '/3.2/en/controller/input'], ['/3.2/model/', '/3.2/en/model/']]) {
    const res = await request.get(from, { maxRedirects: 0 })
    expect(res.status(), from).toBe(301)
    expect(res.headers().location, from).toBe(to)
  }
})

test('untranslated /3.2/id pages fall back to English with a notice and noindex', async ({ page }) => {
  await page.goto('/3.2/id/controller/input')
  await expect(page.locator('.content .notification')).toContainText('belum diterjemahkan')
  await expect(page.locator('meta[name="robots"]')).toHaveAttribute('content', /NOINDEX/)
  await expect(page.locator('link[rel="canonical"]')).toHaveAttribute('href', /\/3\.2\/en\/controller\/input$/)
  await expect(page.locator('pre code.hljs').first()).toBeVisible()
})

test('language switcher and in-page links keep the language', async ({ page }) => {
  await page.goto('/3.2/en/controller')
  await expect(page.locator('#sidebar1 .lang-switch a[hreflang="id"]')).toHaveAttribute('href', '/3.2/id/controller')
  await expect(page.locator('.content p:not(.notification) a[href^="/3.2/"]').first()).toHaveAttribute('href', /^\/3\.2\/en\//)
  await page.goto('/3.2/id/controller')
  await expect(page.locator('.content p:not(.notification) a[href^="/3.2/"]').first()).toHaveAttribute('href', /^\/3\.2\/id\//)
})

test('unknown 3.2 pages are 404', async ({ page }) => {
  expect((await page.goto('/3.2/en/does-not-exist'))?.status()).toBe(404)
  expect((await page.goto('/3.2/en/controller/index'))?.status()).toBe(404)
})

test('unknown routes show the error page with a 404', async ({ page }) => {
  const res = await page.goto('/4.0/this-page-does-not-exist')
  expect(res?.status()).toBe(404)
})

test('sitemap and robots are served', async ({ request }) => {
  expect((await request.get('/robots.txt')).ok()).toBe(true)
  const sitemap = await request.get('/sitemap.xml')
  expect(sitemap.ok()).toBe(true)
  const xml = await sitemap.text()
  expect(xml).toContain('/4.0')
  expect(xml).toContain('/3.2/en/controller/input')
})
