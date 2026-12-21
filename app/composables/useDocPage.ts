// Resolves a /<version>/<lang>/<slug> request to its content file and sets up
// everything the old per-page <script> block did (title, og:*, canonical,
// hreflang, JSON-LD, breadcrumbs). Content lives in app/content/<version>/.
import { defaultLang, langs } from '~/data/i18n'
import layouts from '~/data/layouts'
import { docNames, releases } from '~/data/versions'

// Lazy loaders, keyed like "../content/3.2/controller/index.en.vue".
const modules = import.meta.glob('../content/*/**/*.vue')

const find = (version: string, lang: string, path: string) => {
  const base = `../content/${version}/`
  const keys = path ? [`${base}${path}.${lang}.vue`, `${base}${path}/index.${lang}.vue`] : [`${base}index.${lang}.vue`]
  return keys.find((k) => k in modules)
}

const flatten = (items: any[], out: Record<string, string> = {}) => {
  for (const item of items) {
    if (item.to) out[item.to.replace(/\/+$/, '')] = item.text
    if (item.children) flatten(item.children, out)
  }
  return out
}

export async function useDocPage(version: string, lang: string) {
  // The Nuxt context is lost after an await, so grab what is needed before it.
  const nuxtApp = useNuxtApp()
  const route = useRoute()
  const slug = ([] as string[]).concat((route.params.slug as string[]) || []).filter(Boolean)
  const path = slug.join('/')
  const notFound = () => createError({ statusCode: 404, statusMessage: 'Page Not Found', fatal: true })
  if (path === 'index' || path.endsWith('/index')) throw notFound()

  let key = find(version, lang, path)
  let shown = lang
  if (!key && lang !== defaultLang) {
    key = find(version, defaultLang, path)
    shown = defaultLang
  }
  if (!key) throw notFound()

  const mod: any = await modules[key]!()
  const meta = mod.meta || {}
  const available = langs.map((l) => l.code).filter((code) => find(version, code, path))

  const baseUrl = process.env.BASE_URL || 'http://localhost:3001'
  const cdnUrl = process.env.CDN_URL || 'http://localhost:3001'
  const root = `/${version}/${lang}`
  const urlOf = (code: string) => `${baseUrl}/${version}/${code}${path ? '/' + path : ''}`
  const fallback = shown !== lang ? `/${version}/${shown}${path ? '/' + path : ''}` : ''

  // Breadcrumbs: home, version, every parent that has a sidebar entry, current page.
  const layout = (layouts as any)[`v${version}`]
  const names = flatten(typeof layout.nav === 'function' ? layout.nav(lang) : layout.nav)
  const crumbs: { text: string, to?: string }[] = [
    { text: 'Seme Framework', to: '/' },
    { text: `${(releases as any)[version]}${lang === defaultLang ? '' : ` (${lang.toUpperCase()})`}`, ...(path ? { to: root } : {}) }
  ]
  for (let i = 1; i < slug.length; i++) {
    const to = `${root}/${slug.slice(0, i).join('/')}`
    if (names[to]) crumbs.push({ text: names[to], to })
  }
  if (path) crumbs.push({ text: meta.title })

  const docName = meta.name || (docNames as any)[version]
  const suffix = meta.suffix ?? ` - ${docName}`
  const title = `${meta.title}${suffix}`
  const pageUrl = `${urlOf(shown)}`
  const items = crumbs.map((c, i) => ({
    '@type': 'ListItem',
    position: i + 1,
    item: { '@type': 'WebPage', '@id': c.to ? baseUrl + c.to : pageUrl, name: c.text }
  }))

  nuxtApp.runWithContext(() => useHead({
    title,
    htmlAttrs: { lang },
    meta: [
      { key: 'description', name: 'description', content: meta.description },
      { key: 'og:title', name: 'og:title', content: `${docName}: ${meta.title}` },
      { key: 'og:description', name: 'og:description', content: meta.description },
      // Untranslated pages are a copy of the default language: keep them out of the index.
      ...(fallback ? [{ key: 'robots1', name: 'robots', content: 'NOINDEX,FOLLOW' }] : [])
    ],
    link: [
      { key: 'canonical', rel: 'canonical', href: pageUrl },
      ...available.map((code) => ({ key: `alt-${code}`, rel: 'alternate', hreflang: code, href: urlOf(code) })),
      ...(available.length ? [{ key: 'alt-x-default', rel: 'alternate', hreflang: 'x-default', href: urlOf(available.includes(defaultLang) ? defaultLang : available[0]!) }] : [])
    ],
    script: [{
      key: 'ld-json',
      type: 'application/ld+json',
      innerHTML: JSON.stringify([
        { '@context': 'https://schema.org', '@type': 'BreadcrumbList', itemListElement: items },
        {
          '@type': 'NewsArticle',
          mainEntityOfPage: { '@type': 'WebPage', '@id': `${pageUrl}/` },
          headline: meta.title,
          image: [`${cdnUrl}/logo.png`],
          ...(meta.modified ? { dateModified: meta.modified } : {}),
          author: {
            '@type': 'Person',
            gender: 'Male',
            name: 'Daeng Rosanda, S.Kom',
            alternateName: 'Daeng Rosanda',
            jobTitle: 'Founder',
            worksFor: { '@type': 'Organization', name: 'Cipta Esensi Merenah', email: 'hi@cenah.co.id' }
          },
          publisher: {
            '@type': 'Organization',
            name: 'Cipta Esensi Merenah',
            description: 'Cipta Esensi Merenah (Cenah) is software house company focused on developing web-based application from Bandung, Indonesia.',
            logo: {
              '@type': 'ImageObject',
              name: 'logo Cipta Esensi Merenah',
              url: 'https://cdn.cenah.co.id/_nuxt/img/logo-wide.5420183.png',
              width: '256px',
              height: '62px'
            }
          },
          description: meta.description
        }
      ])
    }]
  }))

  return { component: markRaw(mod.default), fallback, crumbs }
}
