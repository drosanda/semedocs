<template>
  <DocPage :doc="doc" />
</template>

<script setup>
definePageMeta({ layout: 'v3-2', lang: 'en' })
const doc = await useDocPage('3.2', 'en')
</script>
