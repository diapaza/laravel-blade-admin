import { expect, test } from '@playwright/test'

const adminRoutes = [
    ['/', 'Dashboard'],
    ['/calendar', 'Calendar'],
    ['/profile', 'Profile'],
    ['/configuration', 'Configuration'],
    ['/form-elements', 'Form Elements'],
    ['/form-stepper', 'Form Stepper'],
    ['/basic-tables', 'Basic Tables'],
    ['/data-tables', 'Data Tables'],
    ['/line-chart', 'Line Chart'],
    ['/bar-chart', 'Bar Chart'],
    ['/alerts', 'Alerts'],
    ['/avatars', 'Avatars'],
    ['/badge', 'Badges'],
    ['/buttons', 'Buttons'],
    ['/images', 'Images'],
    ['/videos', 'Videos'],
    ['/modal', 'Modal'],
    ['/dialogs', 'Dialogs'],
    ['/toasts', 'Toasts'],
    ['/progress', 'Progress'],
    ['/meter-group', 'Meter Group'],
    ['/tabs', 'Tabs'],
    ['/accordion', 'Accordion'],
    ['/drawer', 'Drawer'],
    ['/tooltips-popovers', 'Tooltips & Popovers'],
    ['/context-menu', 'Context Menu'],
    ['/navigation-utilities', 'Navigation & Utilities'],
    ['/timeline', 'Timeline'],
    ['/tree', 'Tree View'],
    ['/tree-table', 'Tree Table'],
    ['/pick-list', 'Pick List'],
    ['/kanban', 'Kanban Board'],
    ['/interactive-map', 'Interactive Map'],
    ['/pdf-viewer', 'PDF Viewer'],
    ['/blank', 'Blank'],
] as const

const authRoutes = [
    ['/signin', 'Sign In'],
    ['/signup', 'Sign Up'],
    ['/error-404', '404'],
] as const

test.describe('route smoke tests', () => {
    for (const [path] of adminRoutes) {
        test(`renders ${path}`, async ({ page }) => {
            const errors: string[] = []
            page.on('console', (message) => {
                if (message.type() === 'error') errors.push(message.text())
            })
            page.on('pageerror', (error) => errors.push(error.message))

            const response = await page.goto(path, { waitUntil: 'networkidle' })

            expect(response?.status()).toBe(200)
            await expect(page.locator('body')).not.toContainText('Whoops')
            await expect(page.locator('h2').first()).toBeVisible()
            expect(errors).toEqual([])
        })
    }

    for (const [path] of authRoutes) {
        test(`renders ${path}`, async ({ page }) => {
            const errors: string[] = []
            page.on('console', (message) => {
                if (message.type() === 'error') errors.push(message.text())
            })
            page.on('pageerror', (error) => errors.push(error.message))

            const response = await page.goto(path, { waitUntil: 'networkidle' })

            expect(response?.status()).toBe(200)
            await expect(page.locator('h1, h2').first()).toBeVisible()
            expect(errors).toEqual([])
        })
    }
})
