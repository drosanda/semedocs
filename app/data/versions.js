// Single source of truth for release numbers shown across the docs.
export const latest = '4.0.3'

// Latest release of the older lines.
export const releases = { '3.2': '3.2.5', '4.0': latest }

// Product name used in <title> and og:title of /<version>/<lang>/ pages (a page can override it with meta.name).
export const docNames = { '3.2': 'Seme Framework 3.2.5', '4.0': 'Seme Framework 4' }

// The "Versions" menu shared by the site-level sidebars.
export const versions = [
  { to: '/4.0/en', text: `${latest} (English)` },
  { to: '/4.0/id', text: `${latest} (Bahasa)` },
  { to: '/3.3', text: '3.3.x' },
  { to: '/3.2/en', text: releases['3.2'] },
  { to: '/3.1', text: '3.1.x' },
  { to: '/3.0', text: '3.0.x' }
]
