<template>
  <div />
</template>

<script setup>
// The Indonesian docs used to live at /id/...: they are /4.0/id/... now (301).
definePageMeta({
  layout: 'v4-0',
  middleware: (to) => {
    const rest = to.fullPath.replace(/^\/id\/?/, '')
    return navigateTo(`/4.0/id${rest ? '/' + rest : ''}`, { redirectCode: 301 })
  }
})
</script>
