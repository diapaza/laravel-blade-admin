import collapse from '@alpinejs/collapse'
import Alpine from 'alpinejs'
import { registerCommandPaletteStore } from '@/stores/command-palette'
import { registerDialogStore } from '@/stores/dialog'
import { initPageLoader } from '@/stores/page-loader'
import { registerSidebarStore } from '@/stores/sidebar'
import { registerThemeStore } from '@/stores/theme'
import { registerToastStore } from '@/stores/toast'
import { createCalendarWidget } from '@/widgets/calendar'
import { createCanvasMapWidget } from '@/widgets/canvas-map'
import { createApexChartWidget } from '@/widgets/chart'
import { createConfigurationPanelWidget } from '@/widgets/configuration-panel'
import { createDndListWidget } from '@/widgets/dnd'
import { createFormStepperWidget } from '@/widgets/form-stepper'
import { createKanbanBoardWidget } from '@/widgets/kanban'
import { createDualPickListWidget, createPickListWidget } from '@/widgets/pick-list'
import { createRichEditorWidget } from '@/widgets/rich-editor'

Alpine.plugin(collapse)
window.Alpine = Alpine

registerThemeStore(Alpine)
registerSidebarStore(Alpine)
registerToastStore(Alpine)
registerDialogStore(Alpine)
registerCommandPaletteStore(Alpine)

Alpine.data('richEditor', (opts?: unknown) =>
  createRichEditorWidget((opts ?? {}) as Parameters<typeof createRichEditorWidget>[0]),
)
Alpine.data('apexChart', (config?: unknown) =>
  createApexChartWidget((config ?? {}) as Record<string, unknown>),
)
Alpine.data('canvasMap', (items?: unknown) =>
  createCanvasMapWidget((items ?? []) as Parameters<typeof createCanvasMapWidget>[0]),
)
Alpine.data('dndList', (group?: unknown, selector?: unknown, eventName?: unknown) =>
  createDndListWidget(
    String(group ?? 'default'),
    String(selector ?? 'data-dnd-item'),
    String(eventName ?? 'dnd-changed'),
  ),
)
Alpine.data('fullCalendarWidget', (events?: unknown) =>
  createCalendarWidget((events ?? []) as Parameters<typeof createCalendarWidget>[0]),
)
Alpine.data('dualPickList', (config?: unknown) =>
  createDualPickListWidget(
    (config ?? { source: [], target: [] }) as Parameters<typeof createDualPickListWidget>[0],
  ),
)
Alpine.data('pickListWidget', (config?: unknown) =>
  createPickListWidget(
    (config ?? { source: [], target: [] }) as Parameters<typeof createPickListWidget>[0],
  ),
)
Alpine.data('formStepper', () => createFormStepperWidget())
Alpine.data('kanbanBoard', (columns?: unknown) =>
  createKanbanBoardWidget((columns ?? []) as Parameters<typeof createKanbanBoardWidget>[0]),
)
Alpine.data('configurationPanel', (config?: unknown) =>
  createConfigurationPanelWidget(
    config as Parameters<typeof createConfigurationPanelWidget>[0],
  ),
)

Alpine.start()
initPageLoader()

function scrollSidebarToActive(behavior: ScrollBehavior = 'auto'): void {
  const container = document.querySelector<HTMLElement>('[data-sidebar-scroll]')
  if (!container) return

  const active = container.querySelector<HTMLElement>('[aria-current="page"]')
  if (!active) return

  const containerRect = container.getBoundingClientRect()
  const activeRect = active.getBoundingClientRect()
  const isVisible =
    activeRect.top >= containerRect.top + 12 && activeRect.bottom <= containerRect.bottom - 12

  if (isVisible) return

  const offsetTop = activeRect.top - containerRect.top + container.scrollTop
  const target = Math.max(
    0,
    offsetTop - container.clientHeight / 2 + active.clientHeight / 2,
  )

  container.scrollTo({ top: target, behavior })
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => {
    window.setTimeout(() => scrollSidebarToActive('auto'), 300)
  })
} else {
  window.setTimeout(() => scrollSidebarToActive('auto'), 300)
}
