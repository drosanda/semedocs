<template>
  <NuxtLink :to="target"><slot /></NuxtLink>
</template>

<script setup>
import { defaultLang, withLang } from '~/data/i18n'

// NuxtLink for language-neutral prose: "/3.2/model/select" becomes
// "/3.2/<current lang>/model/select". Other paths are passed through.
const props = defineProps({
  to: { type: String, required: true }
})
const route = useRoute()
const target = computed(() => withLang(props.to, route.meta.lang || defaultLang))
</script>
