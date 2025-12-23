import { test, expect } from "@playwright/test";
import { users } from "./fixtures/users";
import { login } from "./helpers/auth";

test.describe("Patient booking flow", () => {
    test.beforeEach(async ({ page }) => {
        await login(page, users.patient.email, users.patient.password);
    });

    test("patient can browse providers and open provider profile", async ({
        page,
    }) => {
        await page.goto("/professionals");

        // pick first card (adjust selectors to your UI)
        const firstCard = page.locator("[data-e2e='provider-card']").first();
        await expect(firstCard).toBeVisible();
        await firstCard.click();

        await expect(page).toHaveURL(/professionals\/\d+|resource-person\/\d+/);
        await expect(page.getByRole("heading", { level: 1 })).toBeVisible();
    });

    test("patient can create a booking request", async ({ page }) => {
        await page.goto("/professionals");

        const firstCard = page.locator("[data-e2e='provider-card']").first();
        await firstCard.click();

        // choose service
        await page.locator("[data-e2e='service-program']").first().click();

        // select first available slot
        await page.locator("[data-e2e='slot']").first().click();

        await page.getByRole("button", { name: /book|confirm/i }).click();

        await expect(
            page.getByText(/booking created|pending|request submitted/i)
        ).toBeVisible();
    });

    test("patient can view booking history", async ({ page }) => {
        await page.goto("/patient/bookings");
        await expect(page.getByRole("heading", { level: 1 })).toHaveText(
            /bookings/i
        );
        await expect(
            page.locator("[data-e2e='booking-row']").first()
        ).toBeVisible();
    });
});
