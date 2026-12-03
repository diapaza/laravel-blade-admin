export type PickListSide = 'source' | 'target'
export type DropPosition = 'before' | 'after'

export interface PickListItem {
  id: string
  name: string
  category?: string
  module?: string
  image?: string
  price?: string
}

export interface PickListWidgetConfig<T extends PickListItem = PickListItem> {
  source: T[]
  target: T[]
}

interface DragState {
  id: string
  fromSide: PickListSide
}

function relocateItem<T extends PickListItem>(
  sourceList: T[],
  targetList: T[],
  drag: DragState,
  toSide: PickListSide,
  targetId: string | null,
  position: DropPosition,
): { source: T[]; target: T[] } | null {
  const nextSource = [...sourceList]
  const nextTarget = [...targetList]

  const fromArr = drag.fromSide === 'source' ? nextSource : nextTarget
  const toArr = toSide === 'source' ? nextSource : nextTarget

  const fromIndex = fromArr.findIndex((item) => item.id === drag.id)
  if (fromIndex === -1) return null

  if (drag.fromSide === toSide && targetId === drag.id) {
    return null
  }

  const [moved] = fromArr.splice(fromIndex, 1)

  if (targetId === null) {
    toArr.push(moved)
  } else {
    const targetIndex = toArr.findIndex((item) => item.id === targetId)
    if (targetIndex === -1) {
      toArr.push(moved)
    } else {
      const insertAt = position === 'after' ? targetIndex + 1 : targetIndex
      toArr.splice(insertAt, 0, moved)
    }
  }

  return { source: nextSource, target: nextTarget }
}

function computeDropPosition(event: DragEvent): DropPosition {
  const el = event.currentTarget as HTMLElement | null
  if (!el) return 'after'
  const rect = el.getBoundingClientRect()
  const midpoint = rect.top + rect.height / 2
  return event.clientY < midpoint ? 'before' : 'after'
}

export function createDualPickListWidget(config: PickListWidgetConfig) {
  return {
    left: [...config.source],
    right: [...config.target],
    selLeft: [] as string[],
    selRight: [] as string[],
    qLeft: '',
    qRight: '',

    dragState: null as DragState | null,
    dragOverSide: null as PickListSide | null,
    dragOverId: null as string | null,
    dragOverPosition: 'before' as DropPosition,

    get filteredLeft(): PickListItem[] {
      const q = this.qLeft.trim().toLowerCase()
      if (!q) return this.left
      return this.left.filter((item) =>
        `${item.name} ${item.category ?? ''} ${item.module ?? ''}`.toLowerCase().includes(q),
      )
    },

    get filteredRight(): PickListItem[] {
      const q = this.qRight.trim().toLowerCase()
      if (!q) return this.right
      return this.right.filter((item) =>
        `${item.name} ${item.category ?? ''} ${item.module ?? ''}`.toLowerCase().includes(q),
      )
    },

    toggle(side: 'left' | 'right', id: string): void {
      if (side === 'left') {
        this.selLeft = this.selLeft.includes(id)
          ? this.selLeft.filter((item) => item !== id)
          : [...this.selLeft, id]
      } else {
        this.selRight = this.selRight.includes(id)
          ? this.selRight.filter((item) => item !== id)
          : [...this.selRight, id]
      }
    },

    move(side: 'left' | 'right', all = false): void {
      if (side === 'right') {
        const ids = all ? this.filteredLeft.map((item) => item.id) : this.selLeft
        this.right = [...this.right, ...this.left.filter((item) => ids.includes(item.id))]
        this.left = this.left.filter((item) => !ids.includes(item.id))
        this.selLeft = []
      } else {
        const ids = all ? this.filteredRight.map((item) => item.id) : this.selRight
        this.left = [...this.left, ...this.right.filter((item) => ids.includes(item.id))]
        this.right = this.right.filter((item) => !ids.includes(item.id))
        this.selRight = []
      }
    },

    onDragStart(side: PickListSide, id: string, event: DragEvent): void {
      this.dragState = { id, fromSide: side }
      if (event.dataTransfer) {
        event.dataTransfer.effectAllowed = 'move'
        event.dataTransfer.setData('text/plain', id)
      }
    },

    onDragOverList(side: PickListSide): void {
      if (!this.dragState) return
      this.dragOverSide = side
    },

    onDragOverItem(side: PickListSide, id: string, event: DragEvent): void {
      if (!this.dragState) return
      this.dragOverSide = side
      this.dragOverId = id
      this.dragOverPosition = computeDropPosition(event)
    },

    onDropOnItem(side: PickListSide, targetId: string, event: DragEvent): void {
      if (!this.dragState) return
      const pos = computeDropPosition(event)
      const result = relocateItem(this.left, this.right, this.dragState, side, targetId, pos)
      if (result) {
        this.left = result.source
        this.right = result.target
        this.selLeft = this.selLeft.filter((id) => this.left.some((i) => i.id === id))
        this.selRight = this.selRight.filter((id) => this.right.some((i) => i.id === id))
      }
      this.onDragEnd()
    },

    onDropOnList(side: PickListSide): void {
      if (!this.dragState) return
      const result = relocateItem(this.left, this.right, this.dragState, side, null, 'after')
      if (result) {
        this.left = result.source
        this.right = result.target
        this.selLeft = this.selLeft.filter((id) => this.left.some((i) => i.id === id))
        this.selRight = this.selRight.filter((id) => this.right.some((i) => i.id === id))
      }
      this.onDragEnd()
    },

    onDragEnd(): void {
      this.dragState = null
      this.dragOverSide = null
      this.dragOverId = null
    },

    itemDropClass(side: PickListSide, id: string): string {
      if (!this.dragState) return ''
      if (this.dragState.id === id) return 'opacity-40'
      if (this.dragOverSide === side && this.dragOverId === id) {
        return this.dragOverPosition === 'before'
          ? 'border-t-2 border-t-brand-500'
          : 'border-b-2 border-b-brand-500'
      }
      return ''
    },
  }
}

export function createPickListWidget(config: PickListWidgetConfig) {
  return {
    sourceFilter: '',
    targetFilter: '',
    source: [...config.source],
    target: [...config.target],

    dragState: null as DragState | null,
    dragOverSide: null as PickListSide | null,
    dragOverId: null as string | null,
    dragOverPosition: 'before' as DropPosition,

    get filteredSource(): PickListItem[] {
      const q = this.sourceFilter.trim().toLowerCase()
      if (!q) return this.source
      return this.source.filter((item) =>
        `${item.name} ${item.module ?? ''}`.toLowerCase().includes(q),
      )
    },

    get filteredTarget(): PickListItem[] {
      const q = this.targetFilter.trim().toLowerCase()
      if (!q) return this.target
      return this.target.filter((item) =>
        `${item.name} ${item.module ?? ''}`.toLowerCase().includes(q),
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

    onDragStart(side: PickListSide, id: string, event: DragEvent): void {
      this.dragState = { id, fromSide: side }
      if (event.dataTransfer) {
        event.dataTransfer.effectAllowed = 'move'
        event.dataTransfer.setData('text/plain', id)
      }
    },

    onDragOverList(side: PickListSide): void {
      if (!this.dragState) return
      this.dragOverSide = side
    },

    onDragOverItem(side: PickListSide, id: string, event: DragEvent): void {
      if (!this.dragState) return
      this.dragOverSide = side
      this.dragOverId = id
      this.dragOverPosition = computeDropPosition(event)
    },

    onDropOnItem(side: PickListSide, targetId: string, event: DragEvent): void {
      if (!this.dragState) return
      const pos = computeDropPosition(event)
      const result = relocateItem(this.source, this.target, this.dragState, side, targetId, pos)
      if (result) {
        this.source = result.source
        this.target = result.target
      }
      this.onDragEnd()
    },

    onDropOnList(side: PickListSide): void {
      if (!this.dragState) return
      const result = relocateItem(this.source, this.target, this.dragState, side, null, 'after')
      if (result) {
        this.source = result.source
        this.target = result.target
      }
      this.onDragEnd()
    },

    onDragEnd(): void {
      this.dragState = null
      this.dragOverSide = null
      this.dragOverId = null
    },

    itemDropClass(side: PickListSide, id: string): string {
      if (!this.dragState) return ''
      if (this.dragState.id === id) return 'opacity-40'
      if (this.dragOverSide === side && this.dragOverId === id) {
        return this.dragOverPosition === 'before'
          ? 'border-t-2 border-t-brand-500'
          : 'border-b-2 border-b-brand-500'
      }
      return ''
    },
  }
}
