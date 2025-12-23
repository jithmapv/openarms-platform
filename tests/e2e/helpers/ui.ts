import { expect, Page } from "@playwright/test";

export async function gotoAndAssert(
    page: Page,
    path: string,
    titleOrH1?: RegExp
) {
    await page.goto(path, { waitUntil: "domcontentloaded" });
    await expect(page).toHaveURL(
        new RegExp(path.replace(/[.*+?^${}()|[\]\\]/g, "\\$&"))
    );
    if (titleOrH1) {
        await expect(page.getByRole("heading", { level: 1 })).toHaveText(
            titleOrH1
        );
    }
}

export async function expectToast(page: Page, text: RegExp) {
    // Adjust selector to your toast component (Flowbite / custom)
    const toast = page.locator("[role='alert']").filter({ hasText: text });
    await expect(toast.first()).toBeVisible();
}

export async function clickByText(page: Page, text: string) {
    await page.getByRole("link", { name: text }).click();
}
