import { expect, test } from '@playwright/test'

test.describe('navigation and shell', () => {
    test('sidebar highlights the active route and bolds its icon', async ({ page }) => {
        await page.goto('/calendar')

        const active = page.locator('aside a[aria-current="page"]').filter({ hasText: 'Calendar' }).first()
        const icon = active.locator('.menu-item-icon-active svg').first()

        await expect(active).toBeVisible()
        await expect(active).toHaveCSS('font-weight', '600')
        await expect(icon).toHaveCSS('stroke-width', '3px')
    })

    test('sidebar bolds the active parent icon on submenu routes', async ({ page }) => {
        await page.goto('/form-elements')

        const icon = page.locator('aside button .menu-item-icon-active svg').first()

        await expect(icon).toHaveCSS('stroke-width', '3px')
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

    test('desktop icon mode adapts main shell, header, and body width', async ({ page }) => {
        await page.setViewportSize({ width: 1280, height: 800 })
        await page.addInitScript(() => {
            if (localStorage.getItem('tailadmin-sidebar-expanded') === null) {
                localStorage.setItem('tailadmin-sidebar-expanded', 'true')
            }
        })
        await page.goto('/')

        const sidebar = page.locator('[data-sidebar-shell]')
        const mainShell = page.locator('[data-main-shell]')
        const header = page.locator('[data-main-shell] header')
        const main = page.locator('[data-main-shell] main')

        await expect(sidebar).toHaveCSS('width', '290px')
        await expect(mainShell).toHaveCSS('margin-left', '290px')

        // Collapse sidebar into icon mode
        await page.getByRole('button', { name: 'Toggle sidebar' }).click()

        await expect(sidebar).toHaveCSS('width', '90px')
        await expect(mainShell).toHaveCSS('margin-left', '90px')
        await expect(mainShell).not.toHaveClass(/lg:ml-\[290px\]/)
        await expect(mainShell).toHaveClass(/lg:ml-\[90px\]/)
        await expect(page.locator('html')).toHaveAttribute('data-sidebar-collapsed', 'true')

        const headerBox = await header.boundingBox()
        const mainBox = await main.boundingBox()
        expect(headerBox?.x).toBeCloseTo(90, 0)
        expect(headerBox?.width).toBeCloseTo(1190, 0)
        expect(mainBox?.x).toBeCloseTo(90, 0)
        expect(mainBox?.width).toBeCloseTo(1190, 0)

        // Persisted icon mode after reload keeps layout adapted
        await page.reload()
        await expect(sidebar).toHaveCSS('width', '90px')
        await expect(mainShell).toHaveCSS('margin-left', '90px')

        // Expand back to full width
        await page.getByRole('button', { name: 'Toggle sidebar' }).click()
        await expect(sidebar).toHaveCSS('width', '290px')
        await expect(mainShell).toHaveCSS('margin-left', '290px')
        await expect(page.locator('html')).not.toHaveAttribute('data-sidebar-collapsed', 'true')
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

        const popup = page.locator('.swal2-popup')
        await expect(popup).toBeVisible()
        await expect(popup).toContainText('Delete item?')

        await popup.getByRole('button', { name: 'Cancel' }).click()

        await expect(popup).toBeHidden()
        await expect(page.getByText('Last dialog response:')).toContainText('Cancelled')
    })

    test('prompt dialog focuses the input and returns the value', async ({ page }) => {
        await page.goto('/dialogs')

        await page.getByRole('button', { name: 'Prompt' }).click()

        const popup = page.locator('.swal2-popup')
        const input = popup.locator('.swal2-input')

        await expect(popup).toBeVisible()
        await expect(input).toBeFocused()
        await input.fill('Ada Lovelace')

        await popup.getByRole('button', { name: 'OK' }).click()

        await expect(popup).toBeHidden()
        await expect(page.getByText('Last dialog response:')).toContainText('Hello, Ada Lovelace')
    })

    test('animated dialog applies the selected SweetAlert animation', async ({ page }) => {
        await page.goto('/dialogs')

        await page.locator('#dialog-animation').selectOption('zoom')
        await page.getByRole('button', { name: 'Preview animation' }).click()

        const popup = page.locator('.swal2-popup')
        await expect(popup).toBeVisible()
        await expect(popup).toHaveClass(/swal-animate-zoom/)

        await popup.getByRole('button', { name: 'Nice!' }).click()
        await expect(popup).toBeHidden()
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

    test('organization tree table filters and selects rows', async ({ page }) => {
        await page.goto('/tree-table')

        await page.getByPlaceholder('Filter departments or leads...').fill('frontend')

        await expect(page.getByText('Frontend SPA', { exact: true })).toBeVisible()
        await expect(page.getByText('Backend API', { exact: true })).toBeHidden()

        await page.getByText('Frontend SPA', { exact: true }).click()
        await expect(page.getByText('Frontend SPA', { exact: true }).locator('xpath=ancestor::tr')).toHaveClass(/bg-brand-50/)
    })

    test('tree filter keeps matching branches visible', async ({ page }) => {
        await page.goto('/tree')

        await page.getByPlaceholder('Search nodes...').first().fill('environ')

        await expect(page.getByText('Environments', { exact: true }).first()).toBeVisible()
    })

    test('tree tri-state selection toggles all descendants', async ({ page }) => {
        await page.goto('/tree')

        const card = page
            .locator('h3', { hasText: 'Multiple Selection & Filter' })
            .locator('xpath=ancestor::div[contains(@class, "rounded-2xl")]')

        await expect(card.getByText('Selected:')).toContainText('1')

        await card.getByText('Documents', { exact: true }).click()
        await expect(card.getByText('Selected:')).toContainText('3')

        await card.getByText('Documents', { exact: true }).click()
        await expect(card.getByText('Selected:')).toContainText('0')
    })

    test('file explorer shows the selected node', async ({ page }) => {
        await page.goto('/tree')

        await page.getByText('BaseTree.vue', { exact: true }).click()

        await expect(page.getByText('Selected Item')).toBeVisible()
        await expect(page.getByText('src-tree', { exact: true })).toBeVisible()
    })
})

test.describe('context menu', () => {
    test('only one context menu stays open at a time', async ({ page }) => {
        await page.goto('/context-menu')

        await page.getByText('Right-click anywhere in this area').click({ button: 'right' })
        await expect(page.getByRole('button', { name: 'View Details' })).toBeVisible()

        await page.getByText('Right-click to open nested submenus').click({ button: 'right' })

        await expect(page.getByRole('button', { name: 'View Details' })).toBeHidden()
        await expect(page.getByRole('button', { name: 'Share' })).toBeVisible()
    })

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

test.describe('progress', () => {
    test('process status banner renders its loading bar', async ({ page }) => {
        await page.goto('/progress')

        const card = page.locator('h4', { hasText: 'Syncing database records...' }).locator('xpath=ancestor::div[contains(@class, "rounded-2xl")]')

        await expect(card.locator('[role="progressbar"]')).toHaveCount(2)
        await expect(card.locator('.progress-indeterminate')).toBeVisible()
    })
})

test.describe('migrated blade + typescript widgets', () => {
    test('role permissions picklist moves items between lists', async ({ page }) => {
        await page.goto('/pick-list')

        await page.getByText('users.view', { exact: true }).click()
        await expect(page.getByText('Permisos asignados').locator('xpath=ancestor::div[contains(@class, "rounded-xl")]').getByText('users.view', { exact: true })).toBeVisible()
    })

    test('picklist supports same-list reorder and cross-list drag and drop', async ({ page }) => {
        await page.goto('/pick-list')

        const firstCard = page.locator('h3', { hasText: 'Basic' }).locator('xpath=ancestor::div[contains(@class, "rounded-2xl")]')
        const sourcePanel = firstCard.getByText('Available Products').locator('xpath=ancestor::div[contains(@class, "rounded-xl")]')
        const targetPanel = firstCard.getByText('Selected Products').locator('xpath=ancestor::div[contains(@class, "rounded-xl")]')

        const firstSourceItem = sourcePanel.locator('li[draggable="true"]').nth(0)
        const thirdSourceItem = sourcePanel.locator('li[draggable="true"]').nth(2)
        const movedName = (await firstSourceItem.locator('p').first().textContent())?.trim() ?? ''

        // Reorder within same list
        await firstSourceItem.dragTo(thirdSourceItem)
        await expect(sourcePanel.locator('li[draggable="true"]').nth(0)).not.toContainText(movedName)

        // Drag across to target list
        const draggedItem = sourcePanel.locator('li[draggable="true"]', { hasText: movedName }).first()
        const firstTargetItem = targetPanel.locator('li[draggable="true"]').first()
        await draggedItem.dragTo(firstTargetItem)

        await expect(targetPanel.locator('li[draggable="true"]', { hasText: movedName })).toBeVisible()
    })

    test('onboarding form stepper validates and advances steps', async ({ page }) => {
        await page.goto('/form-stepper')

        await page.getByRole('button', { name: 'Continue' }).click()
        await expect(page.getByText('Full name must be at least 2 characters.')).toBeVisible()

        await page.locator('#step-name').fill('Elena Rostova')
        await page.locator('#step-email').fill('elena@company.com')
        await page.getByRole('button', { name: 'Continue' }).click()

        await expect(page.locator('#step-org')).toBeVisible()
    })

    test('kanban board filters tasks and opens edit drawer', async ({ page }) => {
        await page.goto('/kanban')

        await page.getByPlaceholder('Buscar código, título o responsable...').fill('R750')
        await expect(page.getByText('1 Resultados')).toBeVisible()

        await page.getByText('Mantenimiento Servidor R750').click()
        await expect(page.getByRole('button', { name: 'Guardar cambios' })).toBeVisible()
    })

    test('configuration panel switches tabs and tracks dirty state', async ({ page }) => {
        await page.goto('/configuration')

        await expect(page.getByText('Sincronizado')).toBeVisible()
        await page.locator('#cfg-workspace').fill('TailAdmin Classic Blade')
        await expect(page.getByText('Sin guardar')).toBeVisible()

        await page.getByRole('button', { name: /Seguridad/ }).click()
        await expect(page.getByText('Sesiones Activas')).toBeVisible()
    })

    test('page loader hides cleanly after load and restores on navigation', async ({ page }) => {
        await page.goto('/')

        const loader = page.locator('[data-page-loader]')
        await expect(loader).toHaveAttribute('data-state', 'hidden')
        await expect(page.locator('html')).not.toHaveAttribute('data-app-loading', 'true')

        await page.locator('aside a[href="/calendar"]').click()
        await expect(page).toHaveURL(/\/calendar$/)
        await expect(loader).toHaveAttribute('data-state', 'hidden')
    })
})
