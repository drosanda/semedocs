import { latest, releases } from './versions'
import v4Nav from './nav/v4'
import idNav from './nav/id'
import legacyNav from './nav/legacy'
import { main, issues, v30, v33 } from './nav/site'

const DESC = 'Deployable and lightweight PHP MVC framework that is suitable for small and medium web app'
const MADE_EN = 'Made with Love in Bandung, Indonesia by Daeng Rosanda, S.Kom.'
const MADE_ID = 'Dibuat sepenuh cinta di Bandung, Indonesia oleh Daeng Rosanda, S.Kom.'

// One entry per layout name used by pages (`layout: '...'`).
//   suffix:    appended to the page title as "<title> - <suffix>" (omit for none)
//   badge:     { version, lang } for the sidebar badges (omit to hide them)
//   search:    show the Google CSE search box
//   analytics: render the AMP analytics tag
//   footer:    { copyright, updated, links } where links toggles Privacy/Terms
//   nav:       a list, or a function of the language for /<version>/<lang>/ docs
//   byLang:    { <lang>: { ...settings } } overrides for one language
export default {
  default: {
    title: 'Seme Framework Documentation',
    description: DESC,
    badge: { version: latest, lang: 'en' },
    search: true,
    analytics: true,
    nav: main,
    footer: { copyright: `Copyright © 2014-2026. ${MADE_EN}`, updated: 'Last updated on December 21, 2026', links: true }
  },
  'v4.0': {
    title: `Seme Framework v${latest} Documentation`,
    description: `Learn more about Seme Framework version ${latest} trough this documentation`,
    suffix: 'Seme Framework',
    badge: { version: latest, lang: 'en' },
    search: true,
    analytics: true,
    // A function of the language: /4.0/<lang>/... (see docs/version4-multilang.md).
    nav: (lang) => (lang === 'id' ? idNav('/4.0/id') : v4Nav('/4.0/en')),
    footer: { copyright: `Copyright © 2014-2026. ${MADE_EN}`, updated: 'Last updated on December 21, 2026', links: true },
    // Settings that replace the ones above when the page language matches.
    byLang: {
      id: {
        title: 'Seme Framework 4 Bahasa Indonesia',
        description: 'Dokumentasi Seme Framework 4 Bahasa Indonesia',
        badge: { version: latest, lang: 'id' },
        footer: { copyright: `Copyright © 2014-2026. ${MADE_ID}`, updated: 'Terakhir Diperbarui 21 Desember 2026', links: true }
      }
    }
  },
  issue: {
    title: 'Seme Framework Troubleshooting',
    description: 'Learn more about Seme Framework Troubleshooting trough this documentation',
    suffix: 'Seme Framework',
    analytics: true,
    nav: issues,
    footer: { copyright: `Copyright © 2014-2021. ${MADE_EN}`, updated: 'Last updated on June 10, 2021', links: true }
  },
  'v3.0': {
    title: 'Seme Framework v3.0.0 Documentation',
    description: 'Learn more about Seme Framework version 3.0.0 trough this documentation',
    suffix: 'Seme Framework',
    badge: { version: '3.0.0', lang: 'id' },
    analytics: true,
    nav: v30,
    footer: { copyright: `Copyright © 2014-2021. ${MADE_ID}`, updated: 'Diperbarui tanggal 1 Juni 2021' }
  },
  'v3.1': {
    title: 'Seme Framework Documentation v3.1.5',
    description: DESC,
    suffix: 'SemeDocs',
    badge: { version: '3.1.5', lang: 'en' },
    analytics: true,
    nav: legacyNav('/3.1', 'Version 3.1.5'),
    footer: { copyright: `Seme Framework v3.1.5 © 2014-2022. ${MADE_EN}`, updated: 'Last updated on March 8, 2022' }
  },
  'v3.2': {
    title: 'Seme Framework Documentation v3.2.5',
    description: DESC,
    suffix: 'SemeDocs',
    badge: { version: releases['3.2'], lang: 'en' },
    analytics: true,
    // A function of the language: /3.2/<lang>/... (see docs/pilot-3.2-multilang.md).
    nav: (lang) => legacyNav(`/3.2/${lang}`, `Version ${releases['3.2']}`),
    footer: { copyright: `Seme Framework v3.2.5 © 2014-2022. ${MADE_EN}`, updated: 'Last updated on March 8, 2022' }
  },
  'v3.3': {
    title: 'Seme Framework Documentation v3.3.0',
    description: DESC,
    suffix: 'Seme Framework',
    badge: { version: '3.3.0', lang: 'en' },
    nav: v33,
    footer: { copyright: `Copyright © 2014-2021. ${MADE_EN}`, updated: 'Last updated on 30 May 2021' }
  }
}
