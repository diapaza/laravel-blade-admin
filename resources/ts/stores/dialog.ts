import type { AlpineInstance, DialogOptions } from '@/types/alpine'

export interface DialogStore {
  isOpen: boolean
  mode: 'confirm' | 'alert'
  title: string
  description: string
  confirmLabel: string
  cancelLabel: string
  destructive: boolean
  icon: 'warning' | 'danger' | 'info' | 'success'
  open(mode: 'confirm' | 'alert', options: DialogOptions): Promise<boolean>
  confirm(options: DialogOptions): Promise<boolean>
  alert(options: DialogOptions): Promise<boolean>
  accept(): void
  cancel(): void
}

let pendingResolver: ((value: boolean) => void) | null = null

export function registerDialogStore(Alpine: AlpineInstance): void {
  const store: DialogStore = {
    isOpen: false,
    mode: 'confirm',
    title: 'Confirmar acción',
    description: '',
    confirmLabel: 'Confirmar',
    cancelLabel: 'Cancelar',
    destructive: false,
    icon: 'warning',
    open(mode, options) {
      this.mode = mode
      this.title = options.title ?? (mode === 'confirm' ? 'Confirmar acción' : 'Aviso')
      this.description = options.description ?? ''
      this.confirmLabel = options.confirmLabel ?? (mode === 'confirm' ? 'Confirmar' : 'Aceptar')
      this.cancelLabel = options.cancelLabel ?? 'Cancelar'
      this.destructive = options.destructive ?? false
      this.icon = options.icon ?? (this.destructive ? 'danger' : 'info')
      this.isOpen = true

      return new Promise<boolean>((resolve) => {
        pendingResolver = resolve
      })
    },
    confirm(options) {
      return this.open('confirm', options)
    },
    alert(options) {
      return this.open('alert', options)
    },
    accept() {
      this.isOpen = false
      pendingResolver?.(true)
      pendingResolver = null
    },
    cancel() {
      this.isOpen = false
      pendingResolver?.(false)
      pendingResolver = null
    },
  }

  Alpine.store('dialog', store)

  window.$dialog = {
    confirm: (opts) => Alpine.store<DialogStore>('dialog').confirm(opts),
    alert: (opts) => Alpine.store<DialogStore>('dialog').alert(opts),
  }
}
