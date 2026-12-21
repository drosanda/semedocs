<template>
  <div />
</template>

<script setup>
// Old URLs (/4.0/controller/input) were English-only: send them to /4.0/en/... with a 301.
definePageMeta({
  layout: 'v4-0',
  middleware: (to) => {
    const rest = to.fullPath.replace(/^\/4\.0\/?/, '')
    return navigateTo(`/4.0/en${rest ? '/' + rest : ''}`, { redirectCode: 301 })
  }
})
</script>
