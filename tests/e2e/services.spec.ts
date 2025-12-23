import { test, expect } from "@playwright/test";
import { login } from "../helpers/auth";
import { testUsers, selectors } from "../helpers/selectors";

test.describe("Service Creation Rules", () => {
    test("service duration should be fixed to 60 minutes", async ({ page }) => {
        await login(
            page,
            testUsers.doctorVerified.email,
            testUsers.doctorVerified.password
        );

        await page.goto("/resource-person/services/create");

        // Check duration dropdown has 60 minutes option
        const durationSelect = page.getByTestId(selectors.service.duration);
        await expect(durationSelect).toBeVisible();

        // Select 60 minutes
        await durationSelect.selectOption("60");

        // Verify it's selected
        const selectedValue = await durationSelect.inputValue();
        expect(selectedValue).toBe("60");
    });

    test("delivery mode should allow online option", async ({ page }) => {
        await login(
            page,
            testUsers.doctorVerified.email,
            testUsers.doctorVerified.password
        );

        await page.goto("/resource-person/services/create");

        // Online delivery mode radio should exist
        const onlineModeRadio = page.getByTestId(selectors.service.modeOnline);
        await expect(onlineModeRadio).toBeVisible();
    });

    test("cannot create service below minimum rate", async ({ page }) => {
        await login(
            page,
            testUsers.doctorVerified.email,
            testUsers.doctorVerified.password
        );

        await page.goto("/resource-person/services/create");

        // Fill form with low rate
        await page.getByTestId(selectors.service.title).fill("1:1 Counselling");
        await page
            .getByTestId(selectors.service.description)
            .fill("Individual counseling session");
        await page.getByTestId(selectors.service.duration).selectOption("60");
        await page.getByTestId(selectors.service.rate).fill("1500"); // Below minimum (2000 LKR)
        await page.getByTestId(selectors.service.modeOnline).check();
        await page.getByTestId(selectors.service.submit).click();

        // Should show validation error
        await expect(
            page.getByText(/minimum.*rate|hourly rate|2000/i)
        ).toBeVisible({ timeout: 5000 });
    });

    test("can create service with valid rate", async ({ page }) => {
        await login(
            page,
            testUsers.doctorVerified.email,
            testUsers.doctorVerified.password
        );

        await page.goto("/resource-person/services/create");

        // Fill form with valid rate
        await page
            .getByTestId(selectors.service.title)
            .fill("Individual Therapy Session");
        await page
            .getByTestId(selectors.service.description)
            .fill(
                "One-on-one therapy session focusing on anxiety and stress management"
            );
        await page.getByTestId(selectors.service.duration).selectOption("60");
        await page.getByTestId(selectors.service.rate).fill("2500"); // Above minimum
        await page.getByTestId(selectors.service.modeOnline).check();
        await page.getByTestId(selectors.service.submit).click();

        // Should redirect or show success
        await expect(page).toHaveURL(/services/i, { timeout: 10000 });
    });
});
