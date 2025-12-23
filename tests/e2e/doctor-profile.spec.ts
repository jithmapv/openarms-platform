import { test, expect } from "@playwright/test";
import { login } from "../helpers/auth";
import { testUsers } from "../helpers/selectors";

test.describe("Doctor Profile Completion", () => {
    test("new doctor can complete profile", async ({ page }) => {
        await login(
            page,
            testUsers.doctorNew.email,
            testUsers.doctorNew.password
        );

        // Navigate to profile edit page
        await page.goto("/resource-person/profile/edit");

        // Bio should be a textarea
        const bioField = page.getByTestId("bio");
        await expect(bioField).toHaveAttribute("rows");

        // Fill required fields
        await bioField.fill(
            "Experienced clinical psychologist with 10+ years in anxiety and depression treatment."
        );
        await page
            .getByTestId("specialization")
            .fill("Clinical Psychology, CBT");
        await page.getByTestId("years-of-experience").fill("10");
        await page.getByTestId("languages").fill("English, Sinhala");
        await page
            .getByTestId("education")
            .fill("MBBS - University of Colombo (2010-2015)");
        await page
            .getByTestId("certifications")
            .fill(
                "Licensed Clinical Psychologist - Medical Council of Sri Lanka"
            );
        await page.getByTestId("hourly-rate").fill("2500");

        // Save profile
        await page.getByTestId("profile-save").click();

        // Should see success message or status change
        await expect(page.getByText(/success|saved|updated/i)).toBeVisible({
            timeout: 10000,
        });
    });

    test("doctor profile shows verification status", async ({ page }) => {
        await login(
            page,
            testUsers.doctorUnverified.email,
            testUsers.doctorUnverified.password
        );

        await page.goto("/resource-person/profile/edit");

        // Verification status badge should be visible
        const statusBadge = page.getByTestId("verification-status");
        await expect(statusBadge).toBeVisible();
        await expect(statusBadge).toContainText(/pending|unverified/i);
    });

    test("bio field must be textarea not input", async ({ page }) => {
        await login(
            page,
            testUsers.doctorVerified.email,
            testUsers.doctorVerified.password
        );

        await page.goto("/resource-person/profile/edit");

        const bioField = page.getByTestId("bio");
        const tagName = await bioField.evaluate((el) =>
            el.tagName.toLowerCase()
        );
        expect(tagName).toBe("textarea");
    });
});
