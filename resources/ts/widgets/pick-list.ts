export interface PickListPermissionItem {
  id: string
  name: string
  module: string
}

export interface PickListWidgetConfig {
  source: PickListPermissionItem[]
  target: PickListPermissionItem[]
}

export function createPickListWidget(config: PickListWidgetConfig) {
  return {
    sourceFilter: '',
    targetFilter: '',
    source: [...config.source],
    target: [...config.target],

    get filteredSource(): PickListPermissionItem[] {
      const q = this.sourceFilter.trim().toLowerCase()
      if (!q) return this.source
      return this.source.filter((item) =>
        `${item.name} ${item.module}`.toLowerCase().includes(q),
      )
    },

    get filteredTarget(): PickListPermissionItem[] {
      const q = this.targetFilter.trim().toLowerCase()
      if (!q) return this.target
      return this.target.filter((item) =>
        `${item.name} ${item.module}`.toLowerCase().includes(q),
      )
    },

    moveToTarget(id: string): void {
      const index = this.source.findIndex((item) => item.id === id)
      if (index === -1) return
      const [item] = this.source.splice(index, 1)
      this.target = [...this.target, item]
    },

    moveToSource(id: string): void {
      const index = this.target.findIndex((item) => item.id === id)
      if (index === -1) return
      const [item] = this.target.splice(index, 1)
      this.source = [...this.source, item]
    },

    moveAllToTarget(): void {
      if (this.source.length === 0) return
      this.target = [...this.target, ...this.source]
      this.source = []
    },

    moveAllToSource(): void {
      if (this.target.length === 0) return
      this.source = [...this.source, ...this.target]
      this.target = []
    },
  }
}
