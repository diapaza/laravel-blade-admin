import { expect, test } from '@playwright/test'

test.describe('navigation and shell', () => {
    test('sidebar highlights and bolds the active route', async ({ page }) => {
        await page.goto('/calendar')

        const active = page.locator('aside a[aria-current="page"]').filter({ hasText: 'Calendar' }).first()

        await expect(active).toBeVisible()
        await expect(active).toHaveCSS('font-weight', '600')
    })

    test('command palette opens, filters and navigates', async ({ page }) => {
        await page.goto('/')

        await page.getByRole('button', { name: /Abrir búsqueda rápida/ }).click()

        const dialog = page.getByRole('dialog', { name: 'Command palette' })
        const input = page.locator('#command-palette-input')

        await expect(dialog).toBeVisible()
        await expect(input).toBeFocused()

        await input.fill('calendar')

        const firstOption = dialog.getByRole('option').first()
        await expect(firstOption).toContainText('Calendar')
        await firstOption.click()

        await expect(page).toHaveURL(/\/calendar$/)
        await expect(page.locator('aside a[aria-current="page"]').filter({ hasText: 'Calendar' })).toBeVisible()
    })

    test('command palette opens with Ctrl+K', async ({ page }) => {
        await page.goto('/')

        await page.keyboard.press('Control+K')

        await expect(page.getByRole('dialog', { name: 'Command palette' })).toBeVisible()
    })

    test('theme toggle persists dark mode', async ({ page }) => {
        await page.addInitScript(() => localStorage.setItem('theme', 'light'))
        await page.goto('/')

        await expect(page.locator('html')).not.toHaveClass(/dark/)

        await page.getByRole('button', { name: 'Cambiar tema' }).click()

        await expect(page.locator('html')).toHaveClass(/dark/)
        await expect.poll(() => page.evaluate(() => localStorage.getItem('theme'))).toBe('dark')
    })

    test('mobile sidebar opens from the header toggle', async ({ page }) => {
        await page.setViewportSize({ width: 390, height: 844 })
        await page.goto('/')

        await page.getByRole('button', { name: 'Toggle sidebar' }).click()

        await expect
            .poll(() => page.evaluate(() => (window as any).Alpine.store('sidebar').isMobileOpen))
            .toBe(true)
    })
})

test.describe('overlays', () => {
    test('modal opens and closes with escape', async ({ page }) => {
        await page.goto('/modal')

        await page.getByRole('button', { name: 'Abrir modal' }).click()
        await expect(page.locator('[role="dialog"]:visible').first()).toBeVisible()

        await page.keyboard.press('Escape')
        await expect(page.locator('[role="dialog"]:visible')).toHaveCount(0)
    })

    test('drawer opens from the right and closes', async ({ page }) => {
        await page.goto('/drawer')

        await page.getByRole('button', { name: 'Abrir Derecha' }).click()
        await expect(page.locator('[role="dialog"]:visible').getByText('Detalle de Equipo TI').first()).toBeVisible()

        await page.locator('[role="dialog"]:visible').getByRole('button', { name: 'Cerrar', exact: true }).last().click()
        await expect(page.locator('[role="dialog"]:visible')).toHaveCount(0)
    })

    test('confirm dialog resolves and reports the result', async ({ page }) => {
        await page.goto('/dialogs')

        await page.getByRole('button', { name: 'Delete' }).click()
        await expect(page.getByRole('dialog')).toContainText('Delete item?')

        await page.getByRole('dialog').getByRole('button', { name: 'Cancelar' }).click()

        await expect(page.getByText('Last dialog response:')).toContainText('Cancelled')
    })

    test('prompt dialog focuses the input and returns the value', async ({ page }) => {
        await page.goto('/dialogs')

        await page.getByRole('button', { name: 'Prompt' }).click()

        const input = page.locator('#global-dialog-prompt')
        await expect(input).toBeFocused()
        await input.fill('Ada Lovelace')

        await page.getByRole('dialog').getByRole('button', { name: 'Aceptar' }).click()

        await expect(page.getByText('Last dialog response:')).toContainText('Hello, Ada Lovelace')
    })
})

test.describe('form controls', () => {
    test('select search filters options and updates the trigger', async ({ page }) => {
        await page.goto('/form-elements')

        await page.getByText('Search a framework...').click()

        const search = page.locator('input[placeholder="Filtrar opciones..."]:visible').first()
        await expect(search).toBeVisible()
        await search.fill('Vue')

        const dropdown = page.locator('div.absolute').filter({ has: search }).first()
        await dropdown.getByRole('button', { name: 'Vue.js' }).click()

        await expect(page.getByText('Vue.js', { exact: true }).first()).toBeVisible()
    })

    test('OTP input advances focus and accepts a code', async ({ page }) => {
        await page.goto('/form-elements')

        const first = page.getByLabel('Verification code digit 1').first()
        const second = page.getByLabel('Verification code digit 2').first()

        await first.fill('4')
        await expect(second).toBeFocused()

        await second.fill('2')
        await expect(page.getByLabel('Verification code digit 3').first()).toBeFocused()
    })

    test('data table headers sort rows both ways', async ({ page }) => {
        await page.goto('/data-tables')

        const nameHeader = page.locator('table').first().getByRole('button', { name: 'Name' })
        await nameHeader.click()

        await expect(page.locator('th[aria-sort="ascending"]')).toContainText('Name')
        await expect(page.locator('th[aria-sort="ascending"]')).toHaveCount(1)

        await nameHeader.click()
        await expect(page.locator('th[aria-sort="descending"]')).toContainText('Name')
    })

    test('tree filter keeps matching branches visible', async ({ page }) => {
        await page.goto('/tree')

        await page.getByPlaceholder('Filtrar nodos...').fill('environ')

        await expect(page.getByText('Environments', { exact: true }).first()).toBeVisible()
    })
})

test.describe('context menu', () => {
    test('opens nested submenus on hover', async ({ page }) => {
        await page.goto('/context-menu')

        await page.getByText('Right-click to open nested submenus').click({ button: 'right' })

        const share = page.getByRole('button', { name: 'Share' })
        await expect(share).toBeVisible()
        await share.hover()

        await expect(page.getByRole('button', { name: 'Email' })).toBeVisible()

        await page.getByRole('button', { name: 'Export' }).hover()
        await page.getByRole('button', { name: 'Spreadsheet' }).hover()

        await expect(page.getByRole('button', { name: 'CSV (.csv)' })).toBeVisible()
    })
})
