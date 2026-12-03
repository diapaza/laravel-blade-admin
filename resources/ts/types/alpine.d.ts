export interface AlpineInstance {
  store: <T = Record<string, unknown>>(name: string, value?: T) => T
  data: (name: string, callback: (...args: unknown[]) => Record<string, unknown>) => void
  plugin: (plugin: (alpine: AlpineInstance) => void) => void
  start: () => void
}

export type DialogMode = 'confirm' | 'alert' | 'prompt'
export type DialogIcon = 'warning' | 'danger' | 'error' | 'info' | 'success' | 'question'
export type DialogAnimation = 'fade' | 'bounce' | 'slide' | 'zoom'

declare global {
  interface Window {
    Alpine?: AlpineInstance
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
    $pageLoader?: {
      show: () => void
      hide: () => void
    }
  }
}

export interface DialogOptions {
  title?: string
  description?: string
  html?: string
  confirmLabel?: string
  cancelLabel?: string
  destructive?: boolean
  icon?: DialogIcon
  placeholder?: string
  initialValue?: string
  input?: 'text'
  showCancelButton?: boolean
  animation?: DialogAnimation
  timer?: number
}
