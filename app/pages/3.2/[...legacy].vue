<template>
  <div />
</template>

<script setup>
// Old URLs (/3.2/controller/input) were English-only: send them to /3.2/en/... with a 301.
definePageMeta({
  layout: 'v3-2',
  middleware: (to) => {
    const rest = to.fullPath.replace(/^\/3\.2\/?/, '')
    return navigateTo(`/3.2/en${rest ? '/' + rest : ''}`, { redirectCode: 301 })
  }
})
</script>
