# Seme 4.0: `/4.0/{en,id}/...` (one content tree, two languages)

Second step of [`refactor-plan.md`](refactor-plan.md), after the 3.2 pilot
([`pilot-3.2-multilang.md`](pilot-3.2-multilang.md)). Same machinery; this document only
describes what is new or different. Branch `feature/refactor_version4`.

## 1. Analysis (before)

| | `pages/4.0` (English) | `pages/id` (Indonesian) |
|---|---|---|
| pages | 132 | 126 |
| lines | 31.7k | 35.0k |
| code snippets | 364 | 422 |

- **112 pages exist in both trees, 20 only in English, 14 only in Indonesian (these 14 got an English version in section 5)**
  (`tutorial/basic-*`, `tutorial/send-email`, `tutorial/admin/*`, `controller/view`, ...).
- **Code snippets after matching them page by page** (ignoring whitespace):
  176 of the 422 Indonesian snippets are identical to the English one, 71 are the counterpart
  of an English snippet but differ (signature/return type, localized example names),
  175 have no English counterpart (Indonesian-only pages and pages whose snippet lists diverged).
- **Page-level differences that were bugs:**
  - 5 English tutorials (`tutorial/qrcode`, `xls-download-tutorial`, `notfound-page`,
    `login-register`, `navigation`) used the Indonesian layout, so they showed the Indonesian
    sidebar and footer.
  - `4.0/model/esc.vue` and `id/model/get.vue` started with stray characters (`e`,
    `&#x22;array&#x22;`) before `<template>`.
  - `{{redir}}`, `{{first_name}}` and similar text in prose was interpolated by Vue to an empty
    string (heading "Metode  (Redirect)"). `redir` is now written as `<code>redir</code>`; the
    keyword examples (`{{base_url}}`, `{{cdn_url}}`, `{{first_name}}`) are literal text.
  - `abac/index` and `library/3rd-party` are `Underconstruction` stubs without any layout.
- Features that had to be kept: the previous/next buttons (`nav-bottom`, in 241 pages, some
  outside the content div), inline `<highlight-code>` in tables, data-bound images
  (`:src="..."`), and `Seme Framework 4 Tutorial` as product name in 21 tutorial titles.

## 2. What changed

### URLs
| Old | New |
|---|---|
| `/4.0`, `/4.0/<page>` | **301** to `/4.0/en`, `/4.0/en/<page>` |
| `/id`, `/id/<page>` | **301** to `/4.0/id`, `/4.0/id/<page>` |
| (new) | `/4.0/en/<page>`, `/4.0/id/<page>` |

`/id/**` is handled by `pages/id/[...legacy].vue` and `/4.0/**` by
`pages/4.0/[...legacy].vue`; `pages/4.0/{en,id}/[...slug].vue` serve the content.

### Content
- `app/content/4.0/<path>.en.vue` and `<path>.id.vue`: 132 and 126 files, 20.6k lines in
  total (was 66.7k lines in the two page trees).
- Pages that exist in one language only keep a single file. An Indonesian-only page is a 404 under
  `/4.0/en/...`; an English-only page under `/4.0/id/...` shows the English text with the
  "belum diterjemahkan" notice (`noindex`, canonical to the English URL).
- Links between pages are `<DocLink to="/4.0/...">` in both languages (the `/id/...` links of the
  Indonesian pages became `/4.0/...` and take the page language). An Indonesian page that links to
  a page that exists only in English therefore opens the English fallback.
  Links from English pages to the Indonesian docs are plain `NuxtLink`s to `/4.0/id/...`.
- Previous/next buttons stay in the prose (`nav-bottom` markup, with `DocLink`), so each language
  keeps its own labels.
- `meta` gained two optional fields: `name` (product name for `<title>`/`og:title`, default
  `docNames['4.0']` in `data/versions.js`; the tutorials set `Seme Framework 4 Tutorial`) and
  `suffix` (the version home pages set `''` so their title has no suffix).

### Shared code
`app/content/snippets/4.0/<path>/<n>.<ext>` is the shared sample, and:
- an Indonesian snippet identical to the English one (ignoring whitespace) uses the shared file;
- one that differs but sits at the same position on a page with the same number of snippets is
  `<n>.id.<ext>` (an override, 71 of them);
- all other Indonesian snippets are `<n>.id.<ext>` with a number that English does not use
  (175, the "id-only" snippets).

Overrides and id-only snippets are the **reconciliation backlog**: the goal (decision 2 in
`refactor-plan.md`) is to delete them over time, so that one file serves both languages.
`find app/content/snippets/4.0 -name '*.id.*'` lists them (246 files).

### Layout and navigation
- The `id` layout is gone. `v4.0` is used by both languages; its `nav` is a function of the
  language (`v4Nav('/4.0/en')` or `idNav('/4.0/id')`), and `byLang.id` in `data/layouts.js`
  overrides title, description, badge and footer for Indonesian.
- The breadcrumb is built from the sidebar labels, so Indonesian pages get Indonesian
  breadcrumbs.
- `data/versions.js`: the Versions menu lists `/4.0/en` and `/4.0/id`; `releases` and `docNames`
  hold the release numbers and product names per version.
- Pages outside the docs trees (home, `version.vue`, `3.1`, `3.3`, `issue`) now link directly to
  `/4.0/en/...` and `/4.0/id`.

## 3. Verification
All 258 old pages (132 + 126) and their new counterparts were rendered on the dev server and compared:
text of the content area, previous/next buttons, every highlighted code block, and every link and
image. **247 of 258 are identical.** The 11 others are intended:
- `abac` and `library/3rd-party` (en) and `library/3rd-party` (id): now show "Underconstruction"
  inside the content area (the old pages had no content area).
- `globals`, `globals/functions`, `view/redir_method` (en/id), `library/seme_email` (en): the
  interpolation bugs above.
- `model/get`, `model/get_first`, `model/between` (id): code differs only in spaces (`=0` vs
  `= 0`) from the English sample and now uses it.

Footers of the five English tutorials changed from the Indonesian to the English footer.

Automated: `tests/unit/data.test.js` (content names/meta, links with fallback to English, snippet
files, `withLang`) and `tests/e2e/smoke.spec.ts` (301s for `/4.0` and `/id`, fallback, Indonesian-only
404, sitemap).

## 4. Follow-ups
- Decide the open snippet questions listed in section 5.
- Write Indonesian pages for the 20 English-only pages (or accept the fallback).
- Rename numbered snippet ids to meaningful names when touching a page.
- Phase 5 of the plan: `3.1` and `3.3`, then remove `legacy-head`, the unused layouts and the
  per-version `legacy` navs.

## 5. Second round: English pages and snippet reconciliation

### The 14 Indonesian-only pages now have an English version
`tutorial/basic-php`, `basic-mvc`, `basic-routing`, `basic-static`, `basic-form`, `send-email`,
`tutorial/admin/{introduction,login,perusahaan-master-data}`, `controller/view`,
`view/{creating-template,redir_method}`, `view/theme-content/{index,js}`. Totals are now 146 English
and 126 Indonesian pages; every Indonesian page has an English page (the 20 English-only pages
still fall back to English for Indonesian visitors). `tutorial/index.en.vue` has a new "Basic
Concepts" list linking to the basic-* pages. The pages were translated from the Indonesian text;
please review them, in particular:
- Code samples: comments and user-visible strings are English; identifiers the prose refers to
  (`produk`, `perusahaan/masterdata`, `nama`/`kode`, enum values `Pusat`/`Cabang`) were kept.
  If a snippet had Indonesian text, the English text is the shared file and the Indonesian original
  stays as `<n>.id.<ext>`; if it had none, the shared file is used by both.
- Bugs of the originals were left as they were: `echo anggota[$kunci]` (missing `$`) in
  `basic-php` snippet 27, the `app/controlller/` and `app/controler/` typos in prose, `a_pengguna`
  in a comment of `admin/perusahaan-master-data` snippet 4, and the `controller/view.id.vue` meta
  title ("Metode putThemeContent") that looks copy-pasted.

### The 71 overrides (`<n>.id.<ext>` next to a shared `<n>.<ext>`)
38 were reconciled, and the Indonesian file was removed:
- **Indonesian version became the shared one (12)**, because the English one was wrong:
  `publicchar(...)` and `public $core_*`/`@public` in `login-register` (should be `varchar`, `var`),
  the `where(` signature on the `where_as` page, the duplicated `$open_bracket` in `where`,
  `update_as` optional-parameter notation, `esc(mixed $val)`, and the union comment numbering
  (`1st, 2nd, 3rd, 4th` instead of `2nd, 2nd, 3nd`) on four union pages.
- **English version kept (24)**, because the difference was comments, spacing, a namespace
  backslash, a return-type notation (`$this` vs `controllerObject`) or a typo on the Indonesian
  side (`select_as` was documented as `select`): `configuration/url/2`, `seme_email/2,4`, `cdn_url`,
  `config/3`, `putjscontent/2`, `loadcss`, `constructor/2`, `delete/2`, `group_by/2`, `order_by/2`,
  `composite_create/2`, `from/1`, `get_first/3`, `select_as/1`, `join/3`, `downloads/1-6`,
  `update_as/2`, `esc/2`, `render/2`, `gettitle/3`. Indonesian pages now show the English comments there.
- **Merged (2)**: `setTitle`/`getTitle` signatures now start with `$this->` like the other methods.
- Typos fixed in two that stay as overrides: `$thiss->` (en `getJsContent`) and `$thi->` (id `putThemeContent`).

33 stay as overrides on purpose, because the two pages teach with different examples that their
prose refers to (`katalog/detail` routes, the Perusahaan QR-code tutorial, `cli/2` cron command,
`from/2`, `get_first/2`, `where_as/2`, `insert_multi/3,4`, `select_as/2`, `query/2`,
`putthemecontent/2-4`, `getjscontent/2`, `getjsready/3`, `view/theme/1`, `library/index/1`,
`configuration/url/3`).

**Decided by the maintainer** (from the Seme source), all applied and the Indonesian overrides removed:
- `getJsReady()`, `getJsContent()` and `getJsFooter()` return `void`.
- `putJsFooter(string $src[, int $ext=0]): $this` (`$ext` 1 = external URL with extension, 0 = internal
  file without `.js`). Both pages' parameter sections were rewritten (the Indonesian one documented
  `$content_location`/`$data`, the English one `$utype`).
- `putJsContent` and `putThemeContent` take `$content_location[, array $data=array()]` and return
  `$this`. The English `putThemeContent` page said "returns 0 on success", which was removed; the
  English `putJsContent` page had copy-pasted `putThemeContent` text and an Indonesian sentence, fixed.
- `union_select(string $col_name, string $alias)`: the alias is mandatory.
- `composite_create(string $table1_column, string $operator, string $table2_column): $this->db`
  returns the current object (prose of both languages updated; the English headings used upper-case names).

### Current state of the snippet backlog
`find app/content/snippets/4.0 -name '*.id.*'` lists 157 files: about 88 overrides (67 in `tutorial/`,
mostly the localized tutorials) and 69 Indonesian-only snippets (mostly on pages where the two
languages explain different examples).

### Verification
All 272 pages return 200 (146 + 126). Compared with the pre-refactor pages, the only differences
are the snippets listed above (36 pages), the `Underconstruction` stubs, the interpolation fixes of
section 3, and the new "Basic Concepts" list on the English tutorial index. Lint, unit and e2e
tests pass (e2e now expects `/4.0/en/tutorial/basic-mvc` and `/4.0/en/tutorial/admin/login` to exist).
