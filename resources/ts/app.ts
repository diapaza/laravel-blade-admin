import { registerCommandPaletteStore } from '@/stores/command-palette'
import { registerDialogStore } from '@/stores/dialog'
import { registerSidebarStore } from '@/stores/sidebar'
import { registerThemeStore } from '@/stores/theme'
import { registerToastStore } from '@/stores/toast'
import type { AlpineInstance } from '@/types/alpine'
import { createCalendarWidget } from '@/widgets/calendar'
import { createCanvasMapWidget } from '@/widgets/canvas-map'
import { createApexChartWidget } from '@/widgets/chart'
import { createDndListWidget } from '@/widgets/dnd'
import { createRichEditorWidget } from '@/widgets/rich-editor'

document.addEventListener('alpine:init', () => {
  const Alpine = window.Alpine as AlpineInstance | undefined
  if (!Alpine) return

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
    createDndListWidget(String(group ?? 'default'), String(selector ?? 'data-dnd-item'), String(eventName ?? 'dnd-changed')),
  )
  Alpine.data('fullCalendarWidget', (events?: unknown) =>
    createCalendarWidget((events ?? []) as Parameters<typeof createCalendarWidget>[0]),
  )
})

document.addEventListener('livewire:navigated', () => {
  const saved = localStorage.getItem('theme')
  const isDark =
    saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)
  document.documentElement.classList.toggle('dark', isDark)
})
