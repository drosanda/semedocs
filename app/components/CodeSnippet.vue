<template>
  <MacWindowCodeSnippet :lang="language">{{ code }}</MacWindowCodeSnippet>
</template>

<script setup>
import { defaultLang } from '~/data/i18n'

// Code sample stored in app/content/snippets/<src>.<ext>, shared by every language.
// A language may override it with <src>.<lang>.<ext> (e.g. 1.id.php).
const props = defineProps({
  src: { type: String, required: true }
})

const files = import.meta.glob('../content/snippets/**/*', { query: '?raw', import: 'default' })
const langByExt = { js: 'javascript', txt: 'plaintext', sh: 'shell' }

const lang = useRoute().meta.lang || defaultLang
const prefix = `../content/snippets/${props.src}.`
const rest = Object.keys(files)
  .filter((k) => k.startsWith(prefix))
  .map((k) => k.slice(prefix.length))
const pick = rest.find((r) => r.startsWith(`${lang}.`)) || rest.find((r) => !r.includes('.'))

const language = pick ? (langByExt[pick.split('.').pop()] || pick.split('.').pop()) : 'plaintext'
const code = pick ? await files[prefix + pick]() : `Missing code snippet: ${props.src}`
</script>
