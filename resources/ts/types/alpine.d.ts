export interface AlpineInstance {
  store: <T = Record<string, unknown>>(name: string, value?: T) => T
  data: (name: string, callback: (...args: unknown[]) => Record<string, unknown>) => void
}

export type DialogMode = 'confirm' | 'alert' | 'prompt'
export type DialogIcon = 'warning' | 'danger' | 'info' | 'success' | 'question'

declare global {
  interface Window {
    Alpine?: AlpineInstance
    Livewire?: {
      navigate: (url: string) => void
    }
    $toast?: {
      success: (message: string, description?: string) => void
      error: (message: string, description?: string) => void
      warning: (message: string, description?: string) => void
      info: (message: string, description?: string) => void
    }
    $dialog?: {
      confirm: (options: DialogOptions) => Promise<boolean>
      alert: (options: DialogOptions) => Promise<boolean>
      prompt: (options: DialogOptions) => Promise<string | null>
    }
  }
}

export interface DialogOptions {
  title?: string
  description?: string
  confirmLabel?: string
  cancelLabel?: string
  destructive?: boolean
  icon?: DialogIcon
  placeholder?: string
  initialValue?: string
}
