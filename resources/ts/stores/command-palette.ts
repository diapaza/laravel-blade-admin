import type { AlpineInstance } from '@/types/alpine'

export interface CommandItem {
  id: string
  label: string
  group: string
  url: string
  description?: string
}

export interface CommandPaletteStore {
  isOpen: boolean
  query: string
  activeIndex: number
  items: CommandItem[]
  readonly filtered: CommandItem[]
  setItems(items: CommandItem[]): void
  open(): void
  close(): void
  toggle(): void
  move(delta: number): void
  select(item?: CommandItem): void
}

export function registerCommandPaletteStore(Alpine: AlpineInstance): void {
  const store: CommandPaletteStore = {
    isOpen: false,
    query: '',
    activeIndex: 0,
    items: [],
    get filtered() {
      const q = this.query.trim().toLowerCase()
      if (!q) return this.items
      return this.items.filter(
        (item) =>
          item.label.toLowerCase().includes(q) ||
          item.group.toLowerCase().includes(q) ||
          (item.description ?? '').toLowerCase().includes(q),
      )
    },
    setItems(items) {
      this.items = items
      this.activeIndex = 0
    },
    open() {
      this.query = ''
      this.activeIndex = 0
      this.isOpen = true
    },
    close() {
      this.isOpen = false
    },
    toggle() {
      if (this.isOpen) this.close()
      else this.open()
    },
    move(delta) {
      const count = this.filtered.length
      if (count === 0) return
      this.activeIndex = (this.activeIndex + delta + count) % count
    },
    select(item) {
      const target = item ?? this.filtered[this.activeIndex]
      if (!target) return
      this.close()
      if (window.Livewire?.navigate) {
        window.Livewire.navigate(target.url)
      } else {
        window.location.href = target.url
      }
    },
  }

  Alpine.store('commandPalette', store)

  window.addEventListener('keydown', (e: KeyboardEvent) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault()
      Alpine.store<CommandPaletteStore>('commandPalette').toggle()
    } else if (e.key === 'Escape' && Alpine.store<CommandPaletteStore>('commandPalette').isOpen) {
      Alpine.store<CommandPaletteStore>('commandPalette').close()
    }
  })
}
