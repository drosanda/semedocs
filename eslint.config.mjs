// @ts-check
import withNuxt from './.nuxt/eslint.config.mjs'

export default withNuxt({
  ignores: ['app/content/snippets/', '.output/', 'test-results/', 'playwright-report/', 'deploy/', 'public/']
}, {
  // Pages are hand-written docs; the formatting rules would only add noise.
  files: ['app/pages/**/*.vue', 'app/content/**/*.vue'],
  rules: {
    'vue/html-self-closing': 'off',
    'vue/first-attribute-linebreak': 'off',
    'vue/no-v-html': 'off'
  }
}, {
  // Pages use Nuxt 2 style options and the head plugin handles untyped objects.
  files: ['app/plugins/**', 'app/composables/**', 'app/components/HighlightCode.vue'],
  rules: {
    '@typescript-eslint/no-explicit-any': 'off',
    'vue/no-v-html': 'off'
  }
}, {
  rules: {
    'vue/html-self-closing': 'off',
    '@typescript-eslint/no-unused-vars': ['error', { argsIgnorePattern: '^_', varsIgnorePattern: '^_' }]
  }
})
