// Single source of truth for release numbers shown across the docs.
export const latest = '4.0.3'

// Latest release of the older lines.
export const releases = { '3.2': '3.2.5' }

// The "Versions" menu shared by the site-level sidebars.
export const versions = [
  { to: '/4.0', text: `${latest} (English)` },
  { to: '/id', text: `${latest} (Bahasa)` },
  { to: '/3.3', text: '3.3.x' },
  { to: '/3.2/en', text: releases['3.2'] },
  { to: '/3.1', text: '3.1.x' },
  { to: '/3.0', text: '3.0.x' }
]
