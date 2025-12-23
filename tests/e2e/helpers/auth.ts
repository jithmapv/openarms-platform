import { expect, Page } from "@playwright/test";

export async function login(page: Page, email: string, password: string) {
    await page.goto("/login", { waitUntil: "domcontentloaded" });

    await page.getByLabel(/email/i).fill(email);
    await page.getByLabel(/password/i).fill(password);
    await page.getByRole("button", { name: /sign in|login/i }).click();

    // Adjust based on your app: dashboard redirect, navbar profile, etc.
    await expect(page).not.toHaveURL(/\/login/);
}

export async function logout(page: Page) {
    // Adjust selectors to your UI
    await page.getByRole("button", { name: /account|profile/i }).click();
    await page.getByRole("menuitem", { name: /logout/i }).click();
    await expect(page).toHaveURL(/\/(login|)$/);
}
