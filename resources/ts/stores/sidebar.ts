import type { AlpineInstance } from '@/types/alpine'

export interface SidebarStore {
  isExpanded: boolean
  isHovered: boolean
  isMobileOpen: boolean
  openSubmenu: string | null
  readonly isOpen: boolean
  toggle(): void
  toggleMobile(): void
  closeMobile(): void
  setHovered(value: boolean): void
  toggleSubmenu(key: string): void
}

const EXPANDED_KEY = 'tailadmin-sidebar-expanded'

function readExpanded(): boolean {
  try {
    const saved = localStorage.getItem(EXPANDED_KEY)
    return saved === null ? true : saved === 'true'
  } catch {
    return true
  }
}

function saveExpanded(value: boolean): void {
  if (value) {
    document.documentElement.removeAttribute('data-sidebar-collapsed')
  } else {
    document.documentElement.setAttribute('data-sidebar-collapsed', 'true')
  }
  try {
    localStorage.setItem(EXPANDED_KEY, String(value))
  } catch {
    // Storage may be unavailable (private mode); ignore.
  }
}

export function registerSidebarStore(Alpine: AlpineInstance): void {
  const store: SidebarStore = {
    isExpanded: readExpanded(),
    isHovered: false,
    isMobileOpen: false,
    openSubmenu: null,
    get isOpen() {
      return this.isExpanded || this.isHovered || this.isMobileOpen
    },
    toggle() {
      if (window.innerWidth >= 1024) {
        this.isExpanded = !this.isExpanded
        saveExpanded(this.isExpanded)
      } else {
        this.isMobileOpen = !this.isMobileOpen
      }
    },
    toggleMobile() {
      this.isMobileOpen = !this.isMobileOpen
    },
    closeMobile() {
      this.isMobileOpen = false
    },
    setHovered(value: boolean) {
      if (!this.isExpanded) {
        this.isHovered = value
      }
    },
    toggleSubmenu(key: string) {
      this.openSubmenu = this.openSubmenu === key ? null : key
    },
  }

  Alpine.store('sidebar', store)
}
