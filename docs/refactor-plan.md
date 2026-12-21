# Refactor plan: one content source, many versions and languages

Status (2026-12-21): **3.2 is migrated** ([`pilot-3.2-multilang.md`](pilot-3.2-multilang.md)) and **4.0 `en`+`id` are migrated**
([`version4-multilang.md`](version4-multilang.md)). Not yet done: 3.1, 3.3/3.0 stubs and cleanup (phase 5, 6).
The sections below are the original analysis and design; where they differ, the two documents above describe
what was built (e.g. content files are `<path>.<lang>.vue` with `export const meta`, not `<page>/en.vue` + `meta.js`).

## Goal

Move to URLs of the form

```
https://seme.framework.web.id/<version>/<lang>/<page>/<subpage>
e.g. /4.0/en/controller/input     /4.0/id/controller/input     /3.2/en/model/select
```

so that English and Indonesian are maintained side by side, and code snippets,
parameters and examples are written **once**. Seme 3.x is still maintained, so it
stays in scope. `@nuxt/content` stays out (see `AGENTS.md`); content remains plain
files rendered by our own components.

Today `/id/...` means "Seme 4.0.3 in Indonesian" and `/4.0/...` means "Seme 4.0.3 in
English". In the new scheme both become `/4.0/id/...` and `/4.0/en/...`.

## Findings (measured on branch `feature/refactor_content`)

| Area | Pages | Lines | Note |
|---|---|---|---|
| `pages/4.0` | 132 | 31.7k | English, latest |
| `pages/id` | 126 | 35.0k | Indonesian, same release as 4.0 |
| `pages/3.2` | 75 | 15.5k | English |
| `pages/3.1` | 63 | 11.9k | English |
| `pages/3.0`, `3.3` | 1, 2 | 0.4k | stubs |
| `pages/issue`, `deployment` | 11, 2 | 2.3k | site-level, not versioned |

1. **Boilerplate is ~44% of all lines.** The `<script>` block (head, `og:*`, JSON-LD,
   breadcrumbs) is about 42k of ~97k lines in the four doc trees (~105 lines per page,
   ~30 per page of it is the same `NewsArticle` author/publisher block). Every value in it
   can be derived from the route plus one title and one description. `dateCreated`,
   `datePublished` and `dateModified` are copy-pasted (2021) and wrong for most pages.
2. **Prose and code are interleaved in one `.vue` file**, so a translator edits HTML to
   reach the text, and a code fix must be made in every copy.
3. **`4.0` and `id` have drifted, and not only in language.** Of 329 code snippets on the
   112 shared pages, only **169 (51%) are identical** (whitespace ignored); just 29 of 98
   pages with snippets match completely. Differences seen:
   - signatures differ: `insert(...): bool` (en) vs `insert(...): $this->db` (id),
     `loadLayout(...): $this` vs `: controllerObject`;
   - example values are localized: `catalog/product_lookup` vs `katalog/detail`;
   - some pages have snippets in one language only (`tutorial/static-page`,
     `uri_routing/index`).
   So "code is the same in both languages" is the *target*, not today's state; see
   decision 2 for how this is handled.
4. **Coverage gap.** `id` lacks ~20 `controller/*` pages that exist in `4.0` (`setauthor`,
   `geticon`, `getlang`, ...). `id` has pages `4.0` lacks (`tutorial/basic-*`,
   `tutorial/admin/*`, `tutorial/send-email`, `controller/view`). Nothing tracks this.
5. **3.1 vs 3.2 are 97% identical in code** (164 of 168 snippets) but differ in 61 of 63
   files only by version strings. 3.2 adds `model/union_*`, `library/wideimage`,
   `view/base_url`, `view/cdn_url`, `view/script_json`, `view/theme_json`. 3.2 vs 4.0
   share 62 page paths but only 64% of snippets.
6. **Version numbers are hard-coded and inconsistent**: `data/versions.js` says 3.2 is
   `3.2.1`, pages say `3.2.5`. Layout key `v3-2`, breadcrumbs, `<NuxtLink to="/3.2/...">`
   and the JSON-LD URLs all repeat the version.
7. **Nav is three hand-maintained lists** (`legacy.js` shared by 3.1/3.2, `v4.js`, `id.js`)
   with different item labels and ordering; unit tests only check that links resolve.
8. 345 pages use `fa fa-` icon markup; `public/robots.txt` is empty. Not part of this plan.

## Target design

### Content layout (no new dependency)

```
app/content/
  <version>/                      # 3.0 3.1 3.2 3.3 4.0
    <page>/<subpage>/
      meta.js                     # shared: order, nav label keys, since/until, snippet ids
      en.vue                      # prose, English (required)
      id.vue                      # prose, Indonesian (optional; falls back to a notice)
  snippets/
    <version>/<page>/<name>.php   # code, language-neutral, loaded with Vite `?raw`
```

Prose files use `<CodeSnippet id="controller/input/get-post" />` instead of embedding code.
The component loads the shared snippet, so a fix is made once and appears in all languages.
Localized comments inside a snippet are the exception: allowed as `name.id.php` override.

A single dynamic route `app/pages/[version]/[lang]/[...slug].vue` resolves the file via
`import.meta.glob`, wraps it in `DocLayout`, and generates title, `og:*`, canonical,
`hreflang` alternates, breadcrumbs and JSON-LD from route + `meta.js`. This removes the
per-page `<script>` block and the per-version layout files (`app/layouts/v*.vue` become
config entries in `data/layouts.js` keyed by version).

Version inheritance (optional, phase 4): a 3.2 page may declare
`extends: '3.1'` in `meta.js` and only override what changed, which collapses the
3.1/3.2 duplication.

### Navigation

One nav definition per version in `app/data/nav/`, with labels as `{ en, id }`, and
`lang` taken from the route. The language switcher links to the same page in the other
language, or to the section index with a "not translated yet" notice.

### URLs, redirects and SEO

Old URLs are indexed and linked externally; they must keep working with a 301
(`routeRules` in `nuxt.config.ts`, so it works with `yarn build` and the Nitro server):

| Old | New |
|---|---|
| `/4.0/**` | `/4.0/en/**` |
| `/id/**` | `/4.0/id/**` |
| `/3.1/**`, `/3.2/**`, `/3.3/**`, `/3.0/**` | `/<v>/en/**` |
| `/4.0`, `/id` (index) | `/4.0/en`, `/4.0/id` |

Also: update the sitemap source, canonical and `og:url` to the new URLs, add
`<link rel="alternate" hreflang>` between en/id of the same page, keep page URLs
lowercase (existing rule), and keep `/issue`, `/deployment`, `/credits` unversioned.
`/id` stays a redirect (decision 1), since it is the most-linked legacy prefix.

## Migration phases (each is its own PR; all keep lint, unit and e2e green)

0. **Decide and freeze** (this document; decisions below).
1. **Tooling, no content moved.** Add a script that reports, per page pair, missing
   translations and snippet mismatches (the numbers above come from such a script).
   Add unit tests: every `en` page has an `id` page or is listed in a
   `not-translated.json` manifest; every snippet id resolves.
2. **Shared head/JSON-LD.** Introduce `useDocMeta()` and replace the script block in
   each page with one line. Mechanical codemod, same URLs. Removes ~40k lines.
3. **Extract snippets**, 4.0/id first: move identical snippets (169 today) into
   `content/snippets/` as shared files; keep the ~160 differing ones as `name.id.php`
   overrides, and reduce them over time (decision 2). `CodeSnippet` loads by id.
4. **New route and redirects.** Move pages into `app/content/<version>/...`, switch to
   the dynamic route, add the 301 table, sitemap and hreflang, e2e tests for old and
   new URLs. Do this for 4.0 en+id first, then 3.x.
5. **3.x consolidation.** Fold 3.1 into 3.2 using `extends`, retire the 3.0 and 3.3 stubs
   (redirect to the nearest real version), unify version strings in `versions.js`.
6. **Docs and cleanup.** Remove old layouts, update `AGENTS.md`, `readme.md` and
   `deploy/README-deploy.md` conventions to the new structure.

## Risks

- **SEO loss** if a redirect is missed: generate the redirect table from the old file
  list and test it in e2e.
- **Silent snippet divergence** during phase 3: do not auto-merge differing snippets;
  keep them as overrides and reconcile with a reviewer later.
- **`import.meta.glob` bundle size**: load content lazily per route; check the build size
  before and after phase 4.
- **Hydration/HTML validity** rules in `AGENTS.md` still apply to every prose file.
- Dynamic route and static `generate`: the prerender route list must be built from the
  content tree, or `yarn generate` will miss pages.

## Decisions (maintainer, 2026-12-21)

1. **`/id` redirects (301) to `/4.0/id`.** Same for every other legacy prefix in the table above.
2. **Code may differ between languages for now; consistency is a later goal.** Snippets are
   shared by default, but a language may override one (`name.id.php`). The mismatch report
   from phase 1 lists the overrides to remove over time; reconciliation is ongoing work, not
   a blocker for the URL move. Where both exist, the English snippet is the one to converge
   to, unless a reviewer decides the Indonesian one is correct.
3. **The latest 3.2 release is `3.2.5`.** `data/versions.js` (currently `3.2.1`) is to be
   corrected to `3.2.5` during phase 5 (a code change, not done yet).
