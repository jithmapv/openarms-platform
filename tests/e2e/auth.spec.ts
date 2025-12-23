import { test, expect } from "@playwright/test";
import { login } from "../helpers/auth";
import { testUsers } from "../helpers/selectors";

test.describe("Authentication", () => {
    test("should login as patient", async ({ page }) => {
        await login(page, testUsers.patient.email, testUsers.patient.password);

        // Should redirect to patient dashboard
        await expect(page).toHaveURL(/patient.*dashboard/i);
    });

    test("should login as verified doctor", async ({ page }) => {
        await login(
            page,
            testUsers.doctorVerified.email,
            testUsers.doctorVerified.password
        );

        // Should redirect to resource person dashboard
        await expect(page).toHaveURL(/resource-person/i);
    });

    test("should login as admin", async ({ page }) => {
        await login(page, testUsers.admin.email, testUsers.admin.password);

        // Should redirect to admin dashboard
        await expect(page).toHaveURL(/admin/i);
    });

    test("should show error for invalid credentials", async ({ page }) => {
        await page.goto("/login");

        await page.getByTestId("login-email").fill("invalid@test.com");
        await page.getByTestId("login-password").fill("wrongpassword");
        await page.getByTestId("login-submit").click();

        // Should show error message
        await expect(
            page.getByText(/invalid credentials|email|password/i)
        ).toBeVisible();
    });
});
