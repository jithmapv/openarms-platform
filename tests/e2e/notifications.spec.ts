import { test, expect } from "@playwright/test";
import { users } from "./fixtures/users";
import { login } from "./helpers/auth";

test.describe("Notifications", () => {
    test("patient can view notifications", async ({ page }) => {
        await login(page, users.patient.email, users.patient.password);

        // Click notification bell/icon
        await page.locator("[data-e2e='notifications-toggle']").click();

        // Check if notifications panel opens
        const notificationsPanel = page.locator(
            "[data-e2e='notifications-panel']"
        );
        await expect(notificationsPanel).toBeVisible();

        // Check for notification items
        const firstNotification = page
            .locator("[data-e2e='notification-item']")
            .first();
        await expect(firstNotification).toBeVisible();
    });

    test("patient can mark notification as read", async ({ page }) => {
        await login(page, users.patient.email, users.patient.password);

        await page.locator("[data-e2e='notifications-toggle']").click();

        const firstNotification = page
            .locator("[data-e2e='notification-item']")
            .first();
        await expect(firstNotification).toBeVisible();

        // Click to mark as read or click specific button
        await firstNotification.click();

        // Verify notification is marked as read (adjust based on your UI)
        await expect(firstNotification).not.toHaveClass(/unread/);
    });

    test("provider can view notifications", async ({ page }) => {
        await login(
            page,
            users.providerVerified.email,
            users.providerVerified.password
        );

        await page.locator("[data-e2e='notifications-toggle']").click();

        const notificationsPanel = page.locator(
            "[data-e2e='notifications-panel']"
        );
        await expect(notificationsPanel).toBeVisible();
    });
});
