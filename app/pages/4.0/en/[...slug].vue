<template>
  <DocPage :doc="doc" />
</template>

<script setup>
definePageMeta({ layout: 'v4-0', lang: 'en' })
const doc = await useDocPage('4.0', 'en')
</script>
