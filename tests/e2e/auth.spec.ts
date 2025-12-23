import { test, expect } from "@playwright/test";
import { users } from "./fixtures/users";
import { login } from "./helpers/auth";

test.describe("Authentication", () => {
  test("should login as patient", async ({ page }) => {
    await login(page, users.patient.email, users.patient.password);
    await expect(page).toHaveURL(/patient|dashboard|home/i);
    });
  });

  test("should login as verified doctor", async ({ page }) => {
    await login(page, users.providerVerified.email, users.providerVerified.password);
    await expect(page).toHaveURL(/resource-person|provider|dashboard/i);
  });

  test("should login as admin", async ({ page }) => {
    await login(page, users.admin.email, users.admin.password);
    await expect(page).toHaveURL(/admin/i);
  });

  test("should show error for invalid credentials", async ({ page }) => {
    await page.goto("/login");
    await page.getByLabel(/email/i).fill("wrong@e2e.test");
    await page.getByLabel(/password/i).fill("wrongpass");
    await page.getByRole("button", { name: /sign in|login/i }).click();

    // adjust to your validation message
    await expect(page.getByText(/invalid|credentials|failed/i)).toBeVisible();
  });

