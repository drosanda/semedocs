# AGENTS.md

Guidance for AI coding agents working in this repository. This is the canonical
file; tool-specific files (`CLAUDE.md`, `.github/copilot-instructions.md`,
`.clinerules/`) point back here.

## Project
Seme Framework documentation site, built with **Nuxt 4** (Vue 3, Vite, Nitro) and Yarn. Requires Node 22.22+, 24.15+ or 26+.
Published at https://seme.framework.web.id. See `readme.md` for setup and env vars.

## Commands
```bash
yarn install
cp .env.example .env   # first time only
yarn dev               # dev server on http://localhost:3001
yarn build             # production build
yarn start             # serve production build (node .output/server/index.mjs)
yarn generate          # static export
yarn lint              # ESLint (needs `nuxt prepare`, run by postinstall)
yarn test:unit         # Vitest: nav data and internal links point at real pages
yarn test:e2e          # Playwright against a production build on :3001
```
CI (`.github/workflows/ci.yml`) runs all three on every pull request to `master`; a push to `master` runs them again and then deploys (`deploy.yml`, server setup in `deploy/README-deploy.md`). Page URLs are lowercase: file names must match the sidebar links, because the server is case-sensitive.

## Structure
Sources live in `app/` (Nuxt 4 layout); static files are in `public/`.

- `app/pages/<version>/` - docs per Seme version (`3.0`-`4.0`); `app/pages/id/` is the Indonesian docs; `app/pages/issue/` for issues. **Seme 3.2 is the exception**: its content lives in `app/content/3.2/` and is served at `/3.2/<lang>/<page>` (see below).
- `app/content/<version>/<path>.<lang>.vue` - prose + `meta` of a multilingual version; `app/content/snippets/<version>/<path>/<n>.<ext>` - shared code samples. Rendered by `pages/<version>/<lang>/[...slug].vue` through `useDocPage()` and `DocPage`. Only `3.2` so far (`data/i18n.js`).
- `app/layouts/*.vue` - tiny wrappers that render `<DocLayout name="..."><slot /></DocLayout>`. Pages select one with `definePageMeta({ layout: 'v4-0' })` in a `<script setup>` block. Layout file names use dashes (`v4-0`), while keys in `data/layouts.js` keep the dot (`v4.0`).
- `app/components/DocLayout.vue` - shared page shell (sidebar, footer, head/meta). Per-layout settings are in `app/data/layouts.js`.
- `app/data/nav/*.js` - sidebar menus as data; `app/data/versions.js` holds the release number and shared "Versions" menu.
- `app/components/MacWindowCodeSnippet.vue` / `HighlightCode.vue` - code block with Mac window frame / highlight.js renderer.
- `app/plugins/legacy-head.ts` - makes the pages' Options-API `head()` and `jsonld()` work (translated to `useHead`). New pages can keep using them.
- `nuxt.config.ts` - modules (`@nuxtjs/sitemap`, `nuxt-gtag`) and env wiring. `process.env.BASE_URL` etc. are inlined at build time via `vite.define`.
- `tests/unit/` (Vitest) and `tests/e2e/` (Playwright); configs are `vitest.config.mjs`, `playwright.config.ts` and `eslint.config.mjs`.
- `deploy/` - `run.sh`, `activate-release.sh` and `semedocs.service` used by `.github/workflows/deploy.yml`; setup notes in `deploy/README-deploy.md`.
- `public/sw.js` - self-unregistering service worker that removes the old PWA worker from visitors' browsers. Keep it.

## Multilingual docs (refactor in progress)
Seme 3.2 is the pilot of the `/<version>/<lang>/<page>` structure with shared code snippets
(`docs/pilot-3.2-multilang.md`); the full plan for the other versions is `docs/refactor-plan.md`.
- **3.2 page:** edit `app/content/3.2/<path>.en.vue`. Prose and `export const meta = { title, description }` only; no layout, breadcrumb, head or `<script setup>`. Link with `<DocLink to="/3.2/...">` (never hard-code `/en`), show code with `<CodeSnippet src="3.2/<path>/<n>" />` and keep the code in `app/content/snippets/3.2/...` (plain code, not HTML-escaped). Add the sidebar entry in `app/data/nav/legacy.js`.
- **Translation:** add `<path>.id.vue` next to the English file. A language-specific code sample is `<n>.id.<ext>` beside the shared one. Missing translations fall back to English automatically.
- **Other versions (`3.1`, `3.3`, `4.0`, `id`) are unchanged for now.** When changing a code sample there, update the same sample in the matching `4.0` and `id` page (and `3.1`/`3.2` if it exists), and don't add pages that exist in only one of `4.0`/`id` without noting it in the PR.

## Conventions
- **New doc page:** add the `.vue` file under the right `pages/<version>/` folder, set the matching `layout`, and add a sidebar entry in the matching `app/data/nav/` file. Otherwise the page is unreachable from the menu.
- **Code samples:** always use `<MacWindowCodeSnippet lang="php">...</MacWindowCodeSnippet>` (or `<CodeSnippet>` in `app/content/`), never raw `<pre><code>`.
- **New layout:** add a one-line file in `app/layouts/` and its settings in `app/data/layouts.js`; do not duplicate the shell.
- **HTML must be valid:** Vue 3 and browsers are strict. Don't put `<ul>`, `<ol>`, `<div>`, `<pre>` or another `<p>` inside a `<p>`; don't write raw `<?php` in a template (use `&#x3C;?php`). Both cause build errors or hydration mismatches.
- **Images and assets:** put them in `public/` and reference by URL (`/img/...`), not `require()`. Use plain `<img>`, not `<amp-img>`.
- **Install behind a corporate proxy:** use `NODE_OPTIONS=--use-system-ca yarn install` if a self-signed certificate error breaks it.
- Keep versions consistent: docs for one Seme version must not link to or describe another version's behaviour unless explicitly comparing.
- **Page URLs are lowercase.** A page file or sidebar link with capitals 404s on the Linux server; the unit tests catch this.
- A new page must pass `yarn lint` and `yarn test:unit`; add an e2e test in `tests/e2e/` for new behaviour, not for every doc page.
- Follow `.editorconfig` (indentation, line endings).
- `@nuxt/content` and the markdown directory were removed; do not reintroduce them. Content lives in `.vue` pages (`app/pages/`, or `app/content/` for multilingual versions).

## Don'ts
- Don't commit `.env` or secrets; update `.env.example` when adding a variable (and document it in `readme.md`).
- Don't edit `.nuxt/`, `node_modules/` or `yarn.lock` by hand.
- Don't upgrade Nuxt/Vue major versions as a side effect of another task.
- Don't reintroduce AMP or the PWA modules; both were dropped on purpose.
- Don't add dependencies without a clear need.

## Git
- Pushing to `master` deploys to production after CI passes (`deploy.yml`). Land changes through pull requests; every PR must pass lint, unit and e2e.
- Deploy variables (`BASE_URL`, `CDN_URL`, `ORIGIN_URL`, `GOOGLE_ANALYTICS_ID`) and SSH secrets live in GitHub repository settings, never in the repo.
- Commit messages use an uppercase type prefix, e.g. `FIX: ...`, `REFACTOR: ...`, `CHORE: ...`.
- Default branch is `master`; work on feature branches.
