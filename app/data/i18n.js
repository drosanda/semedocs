// Languages for the versioned docs that use /<version>/<lang>/<page> URLs.
export const defaultLang = 'en'

export const langs = [
  { code: 'en', label: 'English' },
  { code: 'id', label: 'Bahasa Indonesia' }
]

// Versions already moved to /<version>/<lang>/... (see docs/pilot-3.2-multilang.md).
export const multilangVersions = ['3.2', '4.0']

// "/3.2/controller/#x" -> "/3.2/<lang>/controller/#x" for versions in multilangVersions.
const prefix = new RegExp(`^/(${multilangVersions.map((v) => v.replace(/\./g, '\\.')).join('|')})(?=[/#?]|$)`)
export const withLang = (to, lang) => to.replace(prefix, `/$1/${lang}`)
