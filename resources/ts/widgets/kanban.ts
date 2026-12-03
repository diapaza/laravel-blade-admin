export type KanbanPriority = 'Alta' | 'Media' | 'Baja'
export type KanbanCategory = 'Infraestructura' | 'Seguridad' | 'Redes' | 'Soporte'

export interface KanbanTask {
  id: string
  code: string
  title: string
  description: string
  priority: KanbanPriority
  category: KanbanCategory
  owner: string
  avatar: string
  dueDate: string
  checklistDone: number
  checklistTotal: number
  comments: number
  attachments: number
}

export interface KanbanColumn {
  id: string
  title: string
  color: string
  items: KanbanTask[]
}

export interface KanbanEditErrors {
  editTitle?: string
  editOwner?: string
}

function formatShortDate(date: Date): string {
  const day = String(date.getDate()).padStart(2, '0')
  const months = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic']
  return `${day} ${months[date.getMonth()] ?? 'Ene'}`
}

export function createKanbanBoardWidget(initialColumns: KanbanColumn[]) {
  return {
    columns: initialColumns.map((col) => ({
      ...col,
      items: col.items.map((item) => ({ ...item })),
    })),

    search: '',
    priorityFilter: '',
    categoryFilter: '',

    createOpen: false,
    newTitle: '',
    newDescription: '',
    newPriority: 'Media' as KanbanPriority,
    newCategory: 'Soporte' as KanbanCategory,
    newColumnId: 'todo',

    editOpen: false,
    editingId: null as string | null,
    editingCode: '',
    editingMeta: '',
    editTitle: '',
    editDescription: '',
    editPriority: 'Media' as KanbanPriority,
    editCategory: 'Soporte' as KanbanCategory,
    editOwner: '',
    editErrors: {} as KanbanEditErrors,

    get filteredColumns(): KanbanColumn[] {
      const q = this.search.trim().toLowerCase()
      return this.columns.map((col) => ({
        ...col,
        items: col.items.filter((card) => {
          const matchQ =
            q === '' ||
            `${card.title} ${card.code} ${card.owner}`.toLowerCase().includes(q)
          const matchP = this.priorityFilter === '' || card.priority === this.priorityFilter
          const matchC = this.categoryFilter === '' || card.category === this.categoryFilter
          return matchQ && matchP && matchC
        }),
      }))
    },

    get totalTasks(): number {
      return this.columns.reduce((sum, col) => sum + col.items.length, 0)
    },

    get completionPct(): number {
      const total = this.totalTasks
      if (total === 0) return 0
      const doneCol = this.columns.find((col) => col.id === 'done')
      return Math.round(((doneCol?.items.length ?? 0) / total) * 100)
    },

    get filteredCount(): number {
      return this.filteredColumns.reduce((sum, col) => sum + col.items.length, 0)
    },

    get criticalCount(): number {
      return this.filteredColumns.reduce(
        (sum, col) => sum + col.items.filter((card) => card.priority === 'Alta').length,
        0,
      )
    },

    get hasActiveFilters(): boolean {
      return Boolean(this.search || this.priorityFilter || this.categoryFilter)
    },

    priorityBadgeClass(priority: KanbanPriority): string {
      if (priority === 'Alta') {
        return 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500'
      }
      if (priority === 'Media') {
        return 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-orange-400'
      }
      return 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500'
    },

    openCreate(columnId = 'todo'): void {
      this.newColumnId = columnId
      this.createOpen = true
    },

    addTask(): void {
      const title = this.newTitle.trim()
      if (!title) return

      const code = `TI-${107 + this.totalTasks}`
      const targetCol = this.columns.find((col) => col.id === this.newColumnId) ?? this.columns[0]
      if (!targetCol) return

      targetCol.items = [
        {
          id: `t-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`,
          code,
          title,
          description: this.newDescription.trim(),
          priority: this.newPriority,
          category: this.newCategory,
          owner: 'Equipo TI',
          avatar: '/images/user/user-01.jpg',
          dueDate: formatShortDate(new Date()),
          checklistDone: 0,
          checklistTotal: 1,
          comments: 0,
          attachments: 0,
        },
        ...targetCol.items,
      ]

      this.newTitle = ''
      this.newDescription = ''
      this.createOpen = false
      window.$toast?.success(`Tarea ${code} creada.`)
    },

    moveCard(cardId: string, targetColumnId: string): void {
      let moved: KanbanTask | null = null

      for (const col of this.columns) {
        const idx = col.items.findIndex((item) => item.id === cardId)
        if (idx !== -1) {
          ;[moved] = col.items.splice(idx, 1)
          break
        }
      }

      if (!moved) return

      const targetCol = this.columns.find((col) => col.id === targetColumnId)
      if (targetCol) {
        targetCol.items = [...targetCol.items, moved]
        window.$toast?.info(`${moved.code} movida correctamente.`)
      }
    },

    deleteCard(cardId: string): void {
      for (const col of this.columns) {
        col.items = col.items.filter((item) => item.id !== cardId)
      }
      window.$toast?.warning('Tarea eliminada del tablero.')
    },

    openTask(cardId: string): void {
      let card: KanbanTask | undefined
      for (const col of this.columns) {
        card = col.items.find((item) => item.id === cardId)
        if (card) break
      }
      if (!card) return

      this.editingId = cardId
      this.editingCode = card.code
      this.editingMeta = `${card.category} · ${card.owner}`
      this.editTitle = card.title
      this.editDescription = card.description
      this.editPriority = card.priority
      this.editCategory = card.category
      this.editOwner = card.owner
      this.editErrors = {}
      this.editOpen = true
    },

    saveTask(): void {
      const errors: KanbanEditErrors = {}
      if (this.editTitle.trim().length < 3) {
        errors.editTitle = 'El título debe tener al menos 3 caracteres.'
      }
      if (this.editOwner.trim() === '') {
        errors.editOwner = 'El responsable es obligatorio.'
      }
      this.editErrors = errors
      if (Object.keys(errors).length > 0 || !this.editingId) return

      for (const col of this.columns) {
        const item = col.items.find((task) => task.id === this.editingId)
        if (item) {
          item.title = this.editTitle.trim()
          item.description = this.editDescription.trim()
          item.priority = this.editPriority
          item.category = this.editCategory
          item.owner = this.editOwner.trim()
          break
        }
      }

      this.editOpen = false
      window.$toast?.success('Tarea actualizada correctamente.')
    },

    deleteEditing(): void {
      if (this.editingId) {
        this.deleteCard(this.editingId)
      }
      this.editOpen = false
    },

    clearFilters(): void {
      this.search = ''
      this.priorityFilter = ''
      this.categoryFilter = ''
    },
  }
}
