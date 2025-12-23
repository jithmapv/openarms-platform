import { test, expect } from "@playwright/test";
import { users } from "./fixtures/users";
import { login } from "./helpers/auth";

test.describe("Admin user management", () => {
    test.beforeEach(async ({ page }) => {
        await login(page, users.admin.email, users.admin.password);
    });

    test("admin can deactivate a user", async ({ page }) => {
        await page.goto("/admin/users");

        // search user
        await page.getByPlaceholder(/search/i).fill("patient@e2e.test");
        await page.keyboard.press("Enter");

        const row = page.locator("[data-e2e='user-row']").first();
        await expect(row).toBeVisible();

        await row.locator("[data-e2e='deactivate']").click();
        await expect(page.getByText(/deactivated|inactive/i)).toBeVisible();
    });
});
