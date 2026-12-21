<template>
  <DocPage :doc="doc" />
</template>

<script setup>
definePageMeta({ layout: 'v3-2', lang: 'id' })
const doc = await useDocPage('3.2', 'id')
</script>
