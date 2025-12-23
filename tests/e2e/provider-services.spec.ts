import { test, expect } from "@playwright/test";
import { users } from "./fixtures/users";
import { login } from "./helpers/auth";

test.describe("Provider service management", () => {
    test.beforeEach(async ({ page }) => {
        await login(
            page,
            users.providerVerified.email,
            users.providerVerified.password
        );
    });

    test("provider can create service program", async ({ page }) => {
        await page.goto("/resource-person/services");

        await page.getByRole("button", { name: /new service|create/i }).click();

        await page.getByLabel(/title|name/i).fill("E2E Therapy Session");
        await page
            .getByLabel(/category/i)
            .selectOption({ label: "Individual Therapy" });

        // duration fixed? if fixed, assert disabled
        const duration = page.getByLabel(/duration/i);
        if (await duration.count()) {
            await expect(duration).toBeDisabled();
        }

        await page.getByLabel(/price|rate/i).fill("25");
        await page.getByRole("button", { name: /save|create/i }).click();

        await expect(page.getByText(/service created|saved/i)).toBeVisible();
    });

    test("cannot create service below minimum rate", async ({ page }) => {
        await page.goto("/resource-person/services");
        await page.getByRole("button", { name: /new service|create/i }).click();

        await page.getByLabel(/title|name/i).fill("Invalid Service");
        await page.getByLabel(/category/i).selectOption({ index: 1 });
        await page.getByLabel(/price|rate/i).fill("1");

        await page.getByRole("button", { name: /save|create/i }).click();

        await expect(page.getByText(/minimum|too low|invalid/i)).toBeVisible();
    });
});
