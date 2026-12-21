import { defineConfig, devices } from '@playwright/test'

const PORT = 3001
const URL = `http://localhost:${PORT}`

// Runs the production build, the same thing that is deployed.
// Locally an already running server on :3001 is reused.
export default defineConfig({
  testDir: './tests/e2e',
  fullyParallel: true,
  forbidOnly: Boolean(process.env.CI),
  retries: process.env.CI ? 1 : 0,
  reporter: process.env.CI ? [['list'], ['html', { open: 'never' }]] : [['list']],
  use: { baseURL: URL, trace: 'retain-on-failure' },
  projects: [
    { name: 'desktop', use: { ...devices['Desktop Chrome'] } },
    { name: 'mobile', use: { ...devices['Pixel 7'] } }
  ],
  webServer: {
    command: 'yarn build && yarn start',
    url: URL,
    reuseExistingServer: !process.env.CI,
    timeout: 240_000,
    env: {
      PORT: String(PORT),
      BASE_URL: URL,
      CDN_URL: URL,
      ORIGIN_URL: URL,
      GOOGLE_ANALYTICS_ID: ''
    }
  }
})
