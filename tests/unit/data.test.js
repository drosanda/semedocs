import { existsSync, readdirSync, readFileSync } from 'node:fs'
import { join } from 'node:path'
import { describe, expect, it } from 'vitest'
import layouts from '../../app/data/layouts'
import { latest, versions } from '../../app/data/versions'

const pagesDir = join(process.cwd(), 'app/pages')

// Every sidebar `to` must be backed by a page file (pages/x.vue or pages/x/index.vue).
const hasPage = (to) => {
  const path = to.split(/[?#]/)[0].replace(/^\/+|\/+$/g, '')
  if (path === '') return existsSync(join(pagesDir, 'index.vue'))
  return existsSync(join(pagesDir, `${path}.vue`)) || existsSync(join(pagesDir, path, 'index.vue'))
}

const collect = (items, out = []) => {
  for (const item of items) {
    if (item.to) out.push(item.to)
    if (item.children) collect(item.children, out)
  }
  return out
}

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
    expect(Array.isArray(c.nav)).toBe(true)
  })

  it.each(entries)('%s has a layout file', (name) => {
    const file = join(process.cwd(), 'app/layouts', `${name.replace('.', '-')}.vue`)
    expect(existsSync(file), file).toBe(true)
  })

  it.each(entries)('%s sidebar links point at existing pages', (_name, c) => {
    const missing = collect(c.nav).filter((to) => !hasPage(to))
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
