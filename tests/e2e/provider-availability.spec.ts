import { test, expect } from "@playwright/test";
import { users } from "./fixtures/users";
import { login } from "./helpers/auth";

test.describe("Provider availability", () => {
    test.beforeEach(async ({ page }) => {
        await login(
            page,
            users.providerVerified.email,
            users.providerVerified.password
        );
    });

    test("provider can add a weekly availability slot", async ({ page }) => {
        await page.goto("/resource-person/availability");

        await page.getByRole("button", { name: /add slot|new slot/i }).click();

        await page.getByLabel(/day/i).selectOption({ label: "Monday" });
        await page.getByLabel(/start/i).fill("09:00");
        await page.getByLabel(/end/i).fill("12:00");

        await page.getByRole("button", { name: /save|add/i }).click();
        await expect(page.getByText(/saved|availability added/i)).toBeVisible();
    });

    test("provider can add an exception day", async ({ page }) => {
        await page.goto("/resource-person/availability/exceptions");
        await page
            .getByRole("button", { name: /add exception|new exception/i })
            .click();

        await page.getByLabel(/date/i).fill("2025-12-30");
        await page.getByLabel(/reason/i).fill("E2E time off");
        await page.getByRole("button", { name: /save|add/i }).click();

        await expect(page.getByText(/saved|exception added/i)).toBeVisible();
    });
});
