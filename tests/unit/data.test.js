import { existsSync, readdirSync, readFileSync } from 'node:fs'
import { join } from 'node:path'
import { describe, expect, it } from 'vitest'
import layouts from '../../app/data/layouts'
import { latest, versions } from '../../app/data/versions'
import { withLang } from '../../app/data/i18n'

const pagesDir = join(process.cwd(), 'app/pages')
const contentDir = join(process.cwd(), 'app/content')

// Versions served from app/content as /<version>/<lang>/<path> (see docs/pilot-3.2-multilang.md).
const hasContent = (path) => {
  const m = path.match(/^(\d+\.\d+)\/([a-z]{2})(?:\/(.*))?$/)
  if (!m) return null
  const [, version, lang, rest = ''] = m
  const files = rest
    ? [`${rest}.${lang}.vue`, `${rest}/index.${lang}.vue`]
    : [`index.${lang}.vue`]
  return files.some((f) => existsSync(join(contentDir, version, f)))
}

// Every sidebar `to` must be backed by a page file (pages/x.vue or pages/x/index.vue)
// or by a content file for /<version>/<lang>/ URLs.
const hasPage = (to) => {
  const path = to.split(/[?#]/)[0].replace(/^\/+|\/+$/g, '')
  if (path === '') return existsSync(join(pagesDir, 'index.vue'))
  const content = hasContent(path)
  if (content !== null) return content
  return existsSync(join(pagesDir, `${path}.vue`)) || existsSync(join(pagesDir, path, 'index.vue'))
}

const collect = (items, out = []) => {
  for (const item of items) {
    if (item.to) out.push(item.to)
    if (item.children) collect(item.children, out)
  }
  return out
}

// A layout's nav is a list, or a function of the language for /<version>/<lang>/ docs.
const navOf = (c) => (typeof c.nav === 'function' ? c.nav('en') : c.nav)

describe('versions', () => {
  it('latest is a semver release', () => {
    expect(latest).toMatch(/^\d+\.\d+\.\d+$/)
  })

  it('every entry of the Versions menu has a page', () => {
    for (const v of versions) expect(hasPage(v.to), v.to).toBe(true)
  })
})

describe('layouts', () => {
  const entries = Object.entries(layouts)

  it.each(entries)('%s has the required settings', (_name, c) => {
    expect(c.title).toBeTruthy()
    expect(c.description).toBeTruthy()
    expect(c.footer.copyright).toBeTruthy()
    expect(c.footer.updated).toBeTruthy()
    expect(Array.isArray(navOf(c))).toBe(true)
  })

  it.each(entries)('%s has a layout file', (name) => {
    const file = join(process.cwd(), 'app/layouts', `${name.replace('.', '-')}.vue`)
    expect(existsSync(file), file).toBe(true)
  })

  it.each(entries)('%s sidebar links point at existing pages', (_name, c) => {
    const missing = collect(navOf(c)).filter((to) => !hasPage(to))
    expect(missing).toEqual([])
  })
})

describe('page links', () => {
  it('static internal links in pages point at existing pages', () => {
    const broken = []
    const walk = (dir) => {
      for (const e of readdirSync(dir, { withFileTypes: true })) {
        const p = join(dir, e.name)
        if (e.isDirectory()) walk(p)
        else if (e.name.endsWith('.vue')) check(p)
      }
    }
    const check = (file) => {
      const src = readFileSync(file, 'utf8')
      const re = /<(?:nuxt-link|NuxtLink)\b[^>]*?\sto="(\/[^"]*)"/gi
      for (const m of src.matchAll(re)) {
        if (!hasPage(m[1])) broken.push(`${file.replace(pagesDir, 'pages')}: ${m[1]}`)
      }
    }
    walk(pagesDir)
    expect(broken).toEqual([])
  })
})

describe('content (app/content)', () => {
  const files = []
  const walk = (dir) => {
    for (const e of readdirSync(dir, { withFileTypes: true })) {
      const p = join(dir, e.name)
      if (e.isDirectory()) walk(p)
      else files.push(p)
    }
  }
  walk(contentDir)
  const rel = (f) => f.replace(contentDir + '/', '')
  const pages = files.filter((f) => f.endsWith('.vue'))
  const snippets = files.filter((f) => rel(f).startsWith('snippets/'))

  it('file names are lowercase (the server is case-sensitive)', () => {
    expect(files.map(rel).filter((f) => f !== f.toLowerCase())).toEqual([])
  })

  it('pages are named <path>.<lang>.vue with a meta title and description', () => {
    const bad = pages.filter((f) => {
      const src = readFileSync(f, 'utf8')
      return !/\.(en|id)\.vue$/.test(f) || !/export const meta = \{[\s\S]*title:[\s\S]*description:/.test(src)
    })
    expect(bad.map(rel)).toEqual([])
  })

  it('internal links (DocLink/NuxtLink) point at existing pages, with the language filled in', () => {
    const broken = []
    for (const f of pages) {
      const lang = f.match(/\.([a-z]{2})\.vue$/)[1]
      const src = readFileSync(f, 'utf8')
      for (const m of src.matchAll(/<(DocLink|NuxtLink|nuxt-link)\b[^>]*?\sto="(\/[^"]*)"/g)) {
        const to = m[1] === 'DocLink' ? withLang(m[2], lang) : m[2]
        // A missing translation falls back to the default language at runtime.
        const fallback = m[1] === 'DocLink' ? withLang(m[2], 'en') : to
        if (!hasPage(to) && !hasPage(fallback)) broken.push(`${rel(f)}: ${m[2]}`)
      }
    }
    expect(broken).toEqual([])
  })

  it('every <CodeSnippet src> exists and no snippet file is unused', () => {
    const used = new Set()
    const missing = []
    for (const f of pages) {
      for (const m of readFileSync(f, 'utf8').matchAll(/<CodeSnippet\b[^>]*?\ssrc="([^"]+)"/g)) {
        used.add(m[1])
        const dir = join(contentDir, 'snippets', m[1].split('/').slice(0, -1).join('/'))
        const name = m[1].split('/').pop()
        const found = existsSync(dir) && readdirSync(dir).some((n) => n.startsWith(`${name}.`))
        if (!found) missing.push(`${rel(f)}: ${m[1]}`)
      }
    }
    expect(missing).toEqual([])
    // 3.2/model/insert/1.php or 3.2/model/insert/1.id.php -> 3.2/model/insert/1
    const unused = snippets.map((f) => rel(f).replace(/^snippets\//, '').replace(/(\.[a-z]{2})?\.[a-z]+$/, '')).filter((id) => !used.has(id))
    expect(unused).toEqual([])
  })
})

describe('i18n', () => {
  it('withLang inserts the language only for multilingual versions', () => {
    expect(withLang('/3.2/model/select', 'id')).toBe('/3.2/id/model/select')
    expect(withLang('/3.2/controller/#SENE_Controller', 'en')).toBe('/3.2/en/controller/#SENE_Controller')
    expect(withLang('/3.2', 'en')).toBe('/3.2/en')
    expect(withLang('/3.21/x', 'en')).toBe('/3.21/x')
    expect(withLang('/4.0/controller', 'id')).toBe('/4.0/id/controller')
    expect(withLang('/4.1/controller', 'en')).toBe('/4.1/controller')
  })
})
