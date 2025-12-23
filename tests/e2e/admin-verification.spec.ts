import { test, expect } from "@playwright/test";
import { users } from "./fixtures/users";
import { login } from "./helpers/auth";

test.describe("Admin verification queue", () => {
    test.beforeEach(async ({ page }) => {
        await login(page, users.admin.email, users.admin.password);
    });

    test("admin can view provider verification queue", async ({ page }) => {
        await page.goto("/admin/verification/providers");
        await expect(page.getByRole("heading", { level: 1 })).toHaveText(
            /verification/i
        );
        await expect(
            page.locator("[data-e2e='verification-row']").first()
        ).toBeVisible();
    });

    test("admin can approve a provider (smoke)", async ({ page }) => {
        await page.goto("/admin/verification/providers?status=pending");

        const row = page.locator("[data-e2e='verification-row']").first();
        await expect(row).toBeVisible();

        await row.locator("[data-e2e='approve-provider']").click();
        await expect(page.getByText(/approved|verified/i)).toBeVisible();
    });
});
