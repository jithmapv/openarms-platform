import { test, expect } from "@playwright/test";
import { users } from "./fixtures/users";
import { login } from "./helpers/auth";

test.describe("Reviews", () => {
    test("patient can leave a review on completed booking", async ({
        page,
    }) => {
        await login(page, users.patient.email, users.patient.password);

        await page.goto("/patient/bookings?status=completed");

        const booking = page.locator("[data-e2e='booking-row']").first();
        await expect(booking).toBeVisible();

        await booking.locator("[data-e2e='leave-review']").click();

        await page.locator("[data-e2e='rating-star-5']").click();
        await page.getByLabel(/review/i).fill("Very helpful session. (E2E)");
        await page.getByRole("button", { name: /submit|publish/i }).click();

        await expect(
            page.getByText(/review submitted|thank you/i)
        ).toBeVisible();
    });
});
