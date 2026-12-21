<template>
  <div class="section">
    <div class="container">
      <nav class="breadcrumb" aria-label="breadcrumbs">
        <ul class="breadcrumbs">
          <li v-for="(crumb, i) in doc.crumbs" :key="crumb.to || i" :class="{ unavailable: !crumb.to }">
            <NuxtLink v-if="crumb.to" :to="crumb.to">{{ crumb.text }}</NuxtLink>
            <template v-else>{{ crumb.text }}</template>
          </li>
        </ul>
      </nav>
      <div class="columns">
        <div class="column">
          <div class="content">
            <p v-if="doc.fallback" class="notification is-warning">
              Halaman ini belum diterjemahkan, jadi ditampilkan dalam bahasa Inggris.
              <NuxtLink :to="doc.fallback">Read in English</NuxtLink>
            </p>
            <component :is="doc.component" />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
// Shell shared by every page of a multilingual version; see useDocPage().
defineProps({
  doc: { type: Object, required: true }
})
</script>
