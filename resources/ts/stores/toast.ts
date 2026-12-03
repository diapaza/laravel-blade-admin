import type { AlpineInstance } from '@/types/alpine'

export type ToastType = 'success' | 'error' | 'warning' | 'info'

export interface ToastItem {
  id: number
  type: ToastType
  message: string
  description?: string
  durationMs: number
  closing: boolean
}

export interface ToastStore {
  items: ToastItem[]
  push(type: ToastType, message: string, description?: string, durationMs?: number): void
  success(message: string, description?: string): void
  error(message: string, description?: string): void
  warning(message: string, description?: string): void
  info(message: string, description?: string): void
  dismiss(id: number): void
}

const EXIT_ANIMATION_MS = 240
let nextId = 1

export function registerToastStore(Alpine: AlpineInstance): void {
  const autoTimers = new Map<number, number>()

  const removeNow = (store: ToastStore, id: number): void => {
    const timer = autoTimers.get(id)
    if (timer !== undefined) {
      window.clearTimeout(timer)
      autoTimers.delete(id)
    }
    store.items = store.items.filter((t) => t.id !== id)
  }

  const store: ToastStore = {
    items: [],
    push(type, message, description, durationMs = 4000) {
      const id = nextId++
      this.items.push({ id, type, message, description, durationMs, closing: false })

      if (this.items.length > 5) {
        const oldest = this.items[0]
        if (oldest) removeNow(this, oldest.id)
      }

      const timer = window.setTimeout(() => {
        Alpine.store<ToastStore>('toast').dismiss(id)
      }, durationMs)
      autoTimers.set(id, timer)
    },
    success(message, description) {
      this.push('success', message, description)
    },
    error(message, description) {
      this.push('error', message, description)
    },
    warning(message, description) {
      this.push('warning', message, description)
    },
    info(message, description) {
      this.push('info', message, description)
    },
    dismiss(id) {
      const target = this.items.find((t) => t.id === id)
      if (!target || target.closing) return

      const timer = autoTimers.get(id)
      if (timer !== undefined) {
        window.clearTimeout(timer)
        autoTimers.delete(id)
      }

      target.closing = true
      window.setTimeout(() => {
        removeNow(Alpine.store<ToastStore>('toast'), id)
      }, EXIT_ANIMATION_MS)
    },
  }

  Alpine.store('toast', store)

  window.$toast = {
    success: (m, d) => Alpine.store<ToastStore>('toast').success(m, d),
    error: (m, d) => Alpine.store<ToastStore>('toast').error(m, d),
    warning: (m, d) => Alpine.store<ToastStore>('toast').warning(m, d),
    info: (m, d) => Alpine.store<ToastStore>('toast').info(m, d),
  }

  window.addEventListener('toast', ((e: CustomEvent<{ type?: ToastType; message?: string; description?: string }>) => {
    const detail = Array.isArray(e.detail) ? e.detail[0] : e.detail
    if (detail?.message) {
      Alpine.store<ToastStore>('toast').push(detail.type ?? 'info', detail.message, detail.description)
    }
  }) as EventListener)
}
