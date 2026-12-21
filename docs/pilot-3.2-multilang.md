# Pilot: Seme 3.2 with `/3.2/{en,id}/...` URLs

Part of [`refactor-plan.md`](refactor-plan.md). Branch `feature/refactor_version3.2`
(PR target: `feature/refactor_content`). Seme 3.2 is the pilot because it is the smallest
maintained tree with real duplication (75 pages, near-copy of 3.1) and has no
Indonesian translation yet, so it exercises the fallback path.

## 1. Analysis of `app/pages/3.2` (before)

- 75 pages, 15.5k lines. Every page repeated the same shell: breadcrumb `<nav>`, section,
  container, columns, content div, and a ~100-line `<script>` with `head()` and `jsonld()`.
- 57 pages followed the standard shell exactly; 18 deviated in small ways (missing
  `container`, different breadcrumb depth, `columns` wrapper missing). All 18 hold the
  same kind of content, so a parser keyed on `<div class="content">` handles all 75.
- 212 code snippets (`MacWindowCodeSnippet`: 177 php, 14 html, 10 sql, 10 javascript, 1 plain
  text) embedded in HTML-escaped form (`-&#x3E;`), which makes them hard to edit and
  impossible to reuse.
- 260 internal links hard-code `/3.2/...`; they must change with the new URL scheme.
- `<title>` suffix was inconsistent (`3.2.5`, `3.2`, `v3.2`, `3.2.x`, even `4`).
  Normalized to ` - Seme Framework 3.2.5` (home page has none).
- The JSON-LD `NewsArticle` block copied dates (2021) and author data into every file.

## 2. Concept

### URLs
`/3.2/<lang>/<page>/<subpage>` with `lang` in `en`, `id`.

| Request | Result |
|---|---|
| `/3.2/en/controller/input` | page in English |
| `/3.2/id/controller/input` | Indonesian page if `*.id.vue` exists, otherwise the English page with a notice, `noindex` and canonical to the English URL |
| `/3.2`, `/3.2/controller/input` (legacy) | **301** to `/3.2/en/...` |
| `/3.2/en/does-not-exist` | 404 |

### Content files (`app/content/`)
```
app/content/3.2/<path>.<lang>.vue        # prose only, e.g. controller/index.en.vue
app/content/snippets/3.2/<path>/<n>.<ext>              # shared code, language-neutral
app/content/snippets/3.2/<path>/<n>.<lang>.<ext>       # optional per-language override
```
`<path>` mirrors the old page path, so `controller/index.vue` is `controller/index.en.vue`.
A route like `/3.2/en/controller` resolves to `controller.en.vue` or `controller/index.en.vue`.

A content file contains the prose template and its metadata, nothing else:

```vue
<template>
  <h1>The Controller</h1>
  <p>... <DocLink to="/3.2/controller/#SENE_Controller">SENE_Controller</DocLink> ...</p>
  <CodeSnippet src="3.2/controller/index/1" />
</template>

<script>
export const meta = { title: 'Controller', description: '...' }
</script>
```

### Shared, reusable pieces
| Piece | File | Purpose |
|---|---|---|
| `useDocPage(version, lang)` | `app/composables/useDocPage.ts` | Resolves version/lang/slug to a content module (fallback to English, 404), builds breadcrumbs from the sidebar data, and sets title, `og:*`, canonical, `hreflang`, robots and breadcrumb/article JSON-LD from route and `meta` |
| `DocPage` | `app/components/DocPage.vue` | The shell that used to be copied per page: breadcrumb, language notice, `content` wrapper |
| `CodeSnippet` | `app/components/CodeSnippet.vue` | Loads a snippet file by id (`?raw`) and renders it through `MacWindowCodeSnippet`. Checks `<id>.<lang>.<ext>` first, then `<id>.<ext>` |
| `DocLink` | `app/components/DocLink.vue` | `NuxtLink` that inserts the current language into `/3.2/...` paths, so prose is language-neutral and can be copied to `id` unchanged |
| `app/data/i18n.js` | | Languages, default language, which versions are multilingual |
| `app/data/nav/legacy.js` | | Same menu; the base is now `/3.2/<lang>` (`nav` in `layouts.js` is a function of the language) |
| `pages/3.2/{en,id}/[...slug].vue` | | Two 5-line route files, one per language |
| `pages/3.2/[...legacy].vue` | | 301 redirect for the old URLs |

The language switcher (sidebar) links to the same page in the other language.

### Adding an Indonesian translation
Copy `x.en.vue` to `x.id.vue`, translate the prose, change `meta`. Links and
`CodeSnippet` ids stay as they are. If the Indonesian page needs a different code example,
add `<n>.id.php` next to the shared snippet (see decision 2 in `refactor-plan.md`).
Nav labels are English for now; localized labels are a follow-up.

### Sitemap
Dynamic routes are not discovered by `@nuxtjs/sitemap`, so `nuxt.config.ts` lists
every `app/content/3.2/**/*.<lang>.vue` file as a URL (translated pages only).

## 3. Migration method and verification

The 75 pages were converted by a one-off script (not committed): take the inner HTML of
`<div class="content">`, move each code snippet to a snippet file (HTML entities decoded,
same de-indent as `HighlightCode.vue`), rewrite `/3.2/` links to `DocLink`, read `title`
and `description` from the old script.

Verified by rendering every page of the old and the new site on the dev server and
comparing the text of `.content`, every highlighted code block, and every link and image
`src`: **71 of 75 pages identical** (links differ only by the added `/en`). The 4 others
are intended fixes:

- `controller/getadditional`, `getadditionalafter`, `getadditionalbefore` used the 4.0
  layout (`v4-0`) by mistake, so they showed the 4.0 sidebar and footer. They now use the 3.2 layout.
- `library/seme_email` printed `{{first_name}}` as an empty string (Vue interpolation) in
  prose and in a code sample; it now shows the literal text. The same pattern (`{{cdn_url}}`,
  `{{base_url}}`) is written with HTML entities in prose.
- The three tutorial images that were bound through `data()` are plain `src` now.

Automated checks: `tests/unit/data.test.js` (content file names, meta, translations have an
English page, every `DocLink`/`CodeSnippet` target exists, no unused snippet) and
`tests/e2e/smoke.spec.ts` (301 redirects, fallback notice/noindex/canonical, language
switcher, 404s, sitemap).

## 4. Known limitations / follow-ups
- Snippet ids are numbered (`controller/index/1`); rename them to meaningful names when
  touching a page.
- JSON-LD dates were dropped (they were copy-pasted and wrong); add `modified` to `meta`
  where a real date is known.
- Nav labels are English only; no Indonesian pages exist yet for 3.2.
- Old `/3.2/...` URLs are redirected by a catch-all page (works with `yarn start`); a pure
  static export (`yarn generate`) would need server redirects instead.
- `yarn generate` only prerenders pages reachable by links from `/`; the sidebar covers
  all of them.
- 3.1 should later reuse these snippets via `extends` (refactor plan, phase 5).
- Applying this to 4.0/id means moving two trees into one `app/content/4.0/` with both
  languages and reconciling the 160 differing snippets (refactor plan, phases 3 and 4).
