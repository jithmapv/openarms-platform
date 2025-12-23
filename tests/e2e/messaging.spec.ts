import { test, expect } from "@playwright/test";
import { users } from "./fixtures/users";
import { login } from "./helpers/auth";

test.describe("Messaging", () => {
    test("patient can send message to provider", async ({ page }) => {
        await login(page, users.patient.email, users.patient.password);

        await page.goto("/messages");

        // Select a conversation or start new one
        const firstConversation = page
            .locator("[data-e2e='conversation-item']")
            .first();
        await expect(firstConversation).toBeVisible();
        await firstConversation.click();

        // Send message
        await page
            .locator("[data-e2e='message-input']")
            .fill("E2E test message");
        await page.locator("[data-e2e='send-message']").click();

        await expect(page.getByText(/e2e test message/i)).toBeVisible();
    });

    test("provider can send message to patient", async ({ page }) => {
        await login(
            page,
            users.providerVerified.email,
            users.providerVerified.password
        );

        await page.goto("/messages");

        const firstConversation = page
            .locator("[data-e2e='conversation-item']")
            .first();
        await expect(firstConversation).toBeVisible();
        await firstConversation.click();

        await page
            .locator("[data-e2e='message-input']")
            .fill("Provider E2E reply");
        await page.locator("[data-e2e='send-message']").click();

        await expect(page.getByText(/provider e2e reply/i)).toBeVisible();
    });
});
