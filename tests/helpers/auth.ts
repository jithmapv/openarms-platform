import { Page, expect } from "@playwright/test";

/**
 * Helper function to login as a user
 * @param page Playwright page object
 * @param email User email
 * @param password User password
 */
export async function login(page: Page, email: string, password: string) {
    await page.goto("/login");

    // Fill login form using data-testid selectors
    await page.getByTestId("login-email").fill(email);
    await page.getByTestId("login-password").fill(password);
    await page.getByTestId("login-submit").click();

    // Wait for navigation after login
    await page.waitForURL(/dashboard|patient|resource-person|admin/i, {
        timeout: 10000,
    });
}

/**
 * Helper function to register a new user
 * @param page Playwright page object
 * @param name Full name
 * @param email Email address
 * @param password Password
 * @param role User role (patient or resource-person)
 */
export async function register(
    page: Page,
    name: string,
    email: string,
    password: string,
    role: "patient" | "resource-person" = "patient"
) {
    await page.goto(`/register?role=${role}`);

    await page.getByTestId("register-name").fill(name);
    await page.getByTestId("register-email").fill(email);
    await page.getByTestId("register-password").fill(password);
    await page.getByTestId("register-password-confirmation").fill(password);
    await page.getByTestId("register-submit").click();

    // Wait for successful registration
    await page.waitForURL(/dashboard|verify-email/i, { timeout: 10000 });
}

/**
 * Helper function to logout
 * @param page Playwright page object
 */
export async function logout(page: Page) {
    // Find and click logout button (may need adjustment based on your UI)
    const logoutButton = page
        .locator('button:has-text("Logout"), a:has-text("Logout")')
        .first();
    if (await logoutButton.isVisible()) {
        await logoutButton.click();
    }

    // Wait for redirect to login page
    await page.waitForURL(/login/i, { timeout: 5000 });
}
