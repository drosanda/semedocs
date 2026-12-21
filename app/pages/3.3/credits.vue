<template>
  <div class="section">
    <div class="container">
      <nav class="breadcrumb" aria-label="breadcrumbs">
        <ul class="breadcrumbs">
          <li class=""><NuxtLink to="/">Seme Framework</NuxtLink></li>
<li class=""><NuxtLink to="/3.2/en">3.2.1</NuxtLink></li>
          <li class="unavailable">Credits</li>
        </ul>
      </nav>
      <div class="columns">
        <div class="column">
          <div class="content">
            <h1>Credits</h1>
            <p>Seme Framework was originally developed by Daeng Rosanda, at first was written for achieving Undergraduate Thesis. Time after time Seme Framework used by another project on startup and company as Mini Web or main Web Application. And now Seme Framework contribute to Open Source project.</p>
            <p>And many thanks to:</p>
            <ul>
              <li>Allah SWT</li>
              <li>Adam Mukharil Bachtiar, S.Kom, M.T.</li>
              <li>Ray Rizaldy, S.T.</li>
              <li>Andi Insanudin, S.Kom</li>
              <li>Yugie Nugraha, S.Kom</li>
              <li>Mohamad Iqbal, S.Kom</li>
              <li>The Cloud Alert Team</li>
              <li>Reza Maulana Handinata, S.Kom</li>
              <li>Rezza Muhammad Iqbal</li>
            </ul>
            <p>Also another person that help Seme Framework better.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
definePageMeta({ layout: 'v3-3' })
</script>
<script>
  export default {
    data() {
      return {
        title: 'Seme Framework v3.3.0 Documentation'
      }
    },
    head() {
      return {
        title: this.title,
      }
    }
  }
</script>
