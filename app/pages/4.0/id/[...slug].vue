<template>
  <DocPage :doc="doc" />
</template>

<script setup>
definePageMeta({ layout: 'v4-0', lang: 'id' })
const doc = await useDocPage('4.0', 'id')
</script>
