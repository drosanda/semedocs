import { test, expect } from '@playwright/test'

// Third-party widgets (ads, fonts, badges, search) are not what we test, keep the suite offline.
test.beforeEach(async ({ page }) => {
  await page.route(/^https?:\/\/(?!localhost)/, (route) => route.abort())
})

const pages = [
  { path: '/', title: /Seme Framework/ },
  { path: '/4.0/en', title: /Seme Framework 4 Documentation/ },
  { path: '/4.0/en/controller/loadlayout', title: /loadLayout/i },
  { path: '/4.0/id', title: /Seme Framework 4/ },
  { path: '/4.0/id/controller/loadlayout', title: /loadLayout/i },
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
  await page.goto('/4.0/en/controller/loadlayout')
  await expect(page.locator('pre code.hljs').first()).toBeVisible()
})

test('sidebar opens from the menu button and navigates', async ({ page }) => {
  await page.goto('/4.0/en')
  await page.getByRole('button', { name: 'Toggle sidebar' }).click()
  await page.locator('#sidebar1 a[href="/4.0/en/requirements"]').click()
  await page.waitForURL('**/4.0/en/requirements**')
  await expect(page.locator('footer.footer')).toBeVisible()
})

test('legacy /3.2 URLs redirect (301) to /3.2/en', async ({ request }) => {
  for (const [from, to] of [['/3.2', '/3.2/en'], ['/3.2/controller/input', '/3.2/en/controller/input'], ['/3.2/model/', '/3.2/en/model/']]) {
    const res = await request.get(from, { maxRedirects: 0 })
    expect(res.status(), from).toBe(301)
    expect(res.headers().location, from).toBe(to)
  }
})

test('legacy /4.0 and /id URLs redirect (301) to /4.0/{en,id}', async ({ request }) => {
  for (const [from, to] of [
    ['/4.0', '/4.0/en'], ['/4.0/controller/loadlayout', '/4.0/en/controller/loadlayout'],
    ['/id', '/4.0/id'], ['/id/controller/loadlayout', '/4.0/id/controller/loadlayout']
  ]) {
    const res = await request.get(from, { maxRedirects: 0 })
    expect(res.status(), from).toBe(301)
    expect(res.headers().location, from).toBe(to)
  }
})

test('4.0 pages missing in Indonesian fall back to English; formerly Indonesian-only pages exist in English', async ({ page }) => {
  await page.goto('/4.0/id/controller/geticon')
  await expect(page.locator('.content .notification')).toContainText('belum diterjemahkan')
  expect((await page.goto('/4.0/en/tutorial/basic-mvc'))?.status()).toBe(200)
  expect((await page.goto('/4.0/id/tutorial/basic-mvc'))?.status()).toBe(200)
  expect((await page.goto('/4.0/en/tutorial/admin/login'))?.status()).toBe(200)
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
  expect(xml).toContain('/4.0/en/controller/loadlayout')
  expect(xml).toContain('/4.0/id/controller/loadlayout')
  expect(xml).toContain('/3.2/en/controller/input')
})
