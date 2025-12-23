import { test, expect } from "@playwright/test";

test.describe("Prescription verification (public)", () => {
    test("can verify prescription by code", async ({ page }) => {
        const code = process.env.E2E_PRESCRIPTION_CODE || "MC-2025-000123";

        await page.goto(`/prescriptions/verify/${code}`);

        await expect(page.getByRole("heading", { level: 1 })).toHaveText(
            /prescription verification/i
        );
        await expect(page.getByText(/valid|expired|revoked/i)).toBeVisible();
    });
});
