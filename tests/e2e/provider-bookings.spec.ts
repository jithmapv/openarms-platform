import { test, expect } from "@playwright/test";
import { users } from "./fixtures/users";
import { login } from "./helpers/auth";

test.describe("Provider booking management", () => {
    test.beforeEach(async ({ page }) => {
        await login(
            page,
            users.providerVerified.email,
            users.providerVerified.password
        );
    });

    test("provider can view booking dashboard", async ({ page }) => {
        await page.goto("/resource-person/bookings");
        await expect(page.getByRole("heading", { level: 1 })).toHaveText(
            /bookings/i
        );
        await expect(
            page.locator("[data-e2e='booking-row']").first()
        ).toBeVisible();
    });

    test("provider can confirm a pending booking", async ({ page }) => {
        await page.goto("/resource-person/bookings?status=pending");

        const row = page.locator("[data-e2e='booking-row']").first();
        await expect(row).toBeVisible();

        await row.locator("[data-e2e='confirm-booking']").click();

        await expect(page.getByText(/confirmed/i)).toBeVisible();
    });
});
