import type { AlpineInstance } from '@/types/alpine'

export interface ThemeStore {
  isDark: boolean
  init(): void
  apply(): void
  toggle(): void
  set(mode: 'light' | 'dark'): void
}

export function registerThemeStore(Alpine: AlpineInstance): void {
  const store: ThemeStore = {
    isDark: false,
    init() {
      const saved = localStorage.getItem('theme')
      this.isDark =
        saved === 'dark' ||
        (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)
      this.apply()
    },
    apply() {
      document.documentElement.classList.toggle('dark', this.isDark)
      localStorage.setItem('theme', this.isDark ? 'dark' : 'light')
    },
    toggle() {
      this.isDark = !this.isDark
      this.apply()
    },
    set(mode: 'light' | 'dark') {
      this.isDark = mode === 'dark'
      this.apply()
    },
  }

  Alpine.store('theme', store)
}
