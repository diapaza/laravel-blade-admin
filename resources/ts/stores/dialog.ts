import type { AlpineInstance, DialogIcon, DialogMode, DialogOptions } from '@/types/alpine'

export interface DialogStore {
  isOpen: boolean
  mode: DialogMode
  title: string
  description: string
  confirmLabel: string
  cancelLabel: string
  destructive: boolean
  icon: DialogIcon
  placeholder: string
  promptValue: string
  open(mode: DialogMode, options: DialogOptions): Promise<boolean | string | null>
  confirm(options: DialogOptions): Promise<boolean>
  alert(options: DialogOptions): Promise<boolean>
  prompt(options: DialogOptions): Promise<string | null>
  accept(): void
  cancel(): void
}

let pendingResolver: ((value: boolean | string | null) => void) | null = null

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
    placeholder: '',
    promptValue: '',
    open(mode, options) {
      this.mode = mode
      this.title = options.title ?? (mode === 'confirm' ? 'Confirmar acción' : 'Aviso')
      this.description = options.description ?? ''
      this.confirmLabel = options.confirmLabel ?? (mode === 'confirm' ? 'Confirmar' : 'Aceptar')
      this.cancelLabel = options.cancelLabel ?? 'Cancelar'
      this.destructive = options.destructive ?? false
      this.icon = options.icon ?? (this.destructive ? 'danger' : mode === 'prompt' ? 'question' : 'info')
      this.placeholder = options.placeholder ?? ''
      this.promptValue = options.initialValue ?? ''
      this.isOpen = true
      document.documentElement.classList.add('overflow-hidden')

      if (mode === 'prompt') {
        window.requestAnimationFrame(() => {
          document.getElementById('global-dialog-prompt')?.focus()
        })
      }

      return new Promise<boolean | string | null>((resolve) => {
        pendingResolver = resolve
      })
    },
    confirm(options) {
      return this.open('confirm', options) as Promise<boolean>
    },
    alert(options) {
      return this.open('alert', options) as Promise<boolean>
    },
    prompt(options) {
      return this.open('prompt', options) as Promise<string | null>
    },
    accept() {
      const value = this.mode === 'prompt' ? this.promptValue : true
      this.isOpen = false
      document.documentElement.classList.remove('overflow-hidden')
      pendingResolver?.(value)
      pendingResolver = null
    },
    cancel() {
      this.isOpen = false
      document.documentElement.classList.remove('overflow-hidden')
      pendingResolver?.(this.mode === 'prompt' ? null : false)
      pendingResolver = null
    },
  }

  Alpine.store('dialog', store)

  window.$dialog = {
    confirm: (opts) => Alpine.store<DialogStore>('dialog').confirm(opts),
    alert: (opts) => Alpine.store<DialogStore>('dialog').alert(opts),
    prompt: (opts) => Alpine.store<DialogStore>('dialog').prompt(opts),
  }
}
