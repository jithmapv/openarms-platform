import { defineConfig } from "@playwright/test";

export default defineConfig({
  testDir: "./tests/e2e",

  timeout: 60_000,
  fullyParallel: false,
  retries: process.env.CI ? 2 : 0,
  workers: 1,


  outputDir: "test-results",


  reporter: [
    ["html", { outputFolder: "playwright-report", open: "never" }],
    ["list"],
  ],

  use: {
    baseURL:
      process.env.BASE_URL ||
      process.env.PLAYWRIGHT_BASE_URL ||
      "https://consultancy.test",
    headless: true,
    screenshot: "only-on-failure",
    video: "retain-on-failure",
    trace: "retain-on-failure",
    viewport: { width: 1280, height: 720 },
  },
});
