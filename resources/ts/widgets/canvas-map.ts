export interface MapAssetItem {
  id: string
  type: 'rect' | 'circle' | 'zone'
  label: string
  code?: string
  category?: string
  status?: 'Disponible' | 'Asignado' | 'Mantenimiento' | 'Baja'
  assignedTo?: string
  x: number
  y: number
  width: number
  height: number
  fill: string
  locked?: boolean
}

const STATUS_DOT: Record<string, string> = {
  Disponible: '#10B981',
  Asignado: '#465FFF',
  Mantenimiento: '#F59E0B',
  Baja: '#EF4444',
}

export function createCanvasMapWidget(initialItems: MapAssetItem[] = []) {
  let stage: import('konva/lib/Stage').Stage | null = null
  let layer: import('konva/lib/Layer').Layer | null = null
  let konvaMod: typeof import('konva').default | null = null

  return {
    items: structuredClone(initialItems) as MapAssetItem[],
    selectedId: null as string | null,
    scale: 1,
    showGrid: true,
    snapToGrid: true,
    gridSize: 20,
    history: [] as string[],
    future: [] as string[],

    get canUndo(): boolean {
      return this.history.length > 0
    },

    get canRedo(): boolean {
      return this.future.length > 0
    },

    pushHistory() {
      this.history.push(JSON.stringify(this.items))
      if (this.history.length > 30) this.history.shift()
      this.future = []
    },

    undo() {
      const previous = this.history.pop()
      if (!previous) return
      this.future.push(JSON.stringify(this.items))
      this.items = JSON.parse(previous)
      this.selectedId = null
      this.render()
    },

    redo() {
      const next = this.future.pop()
      if (!next) return
      this.history.push(JSON.stringify(this.items))
      this.items = JSON.parse(next)
      this.selectedId = null
      this.render()
    },

    get selectedItem(): MapAssetItem | null {
      return this.items.find((i) => i.id === this.selectedId) ?? null
    },

    get kpis() {
      const assets = this.items.filter((i) => i.type !== 'zone')
      return {
        total: assets.length,
        available: assets.filter((i) => i.status === 'Disponible').length,
        assigned: assets.filter((i) => i.status === 'Asignado').length,
        maintenance: assets.filter((i) => i.status === 'Mantenimiento').length,
      }
    },

    async init() {
      const container = (this as unknown as { $refs: Record<string, HTMLDivElement> }).$refs.canvasHost
      if (!container) return
      const { default: Konva } = await import('konva')
      konvaMod = Konva

      const width = container.clientWidth || 860
      const height = 520

      stage = new Konva.Stage({ container, width, height })
      layer = new Konva.Layer()
      stage.add(layer)

      stage.on('click tap', (e) => {
        if (e.target === stage) {
          this.selectedId = null
          this.render()
        }
      })

      this.render()
    },

    destroy() {
      stage?.destroy()
      stage = null
      layer = null
    },

    render() {
      if (!stage || !layer || !konvaMod) return
      const Konva = konvaMod
      layer.destroyChildren()

      const w = stage.width()
      const h = stage.height()

      // Grid
      if (this.showGrid) {
        const step = this.gridSize
        for (let x = 0; x < w / this.scale; x += step) {
          layer.add(
            new Konva.Line({
              points: [x, 0, x, h / this.scale],
              stroke: 'rgba(148,163,184,0.18)',
              strokeWidth: 1,
              listening: false,
            }),
          )
        }
        for (let y = 0; y < h / this.scale; y += step) {
          layer.add(
            new Konva.Line({
              points: [0, y, w / this.scale, y],
              stroke: 'rgba(148,163,184,0.18)',
              strokeWidth: 1,
              listening: false,
            }),
          )
        }
      }

      // Draw zones first, then assets
      const ordered = [
        ...this.items.filter((i) => i.type === 'zone'),
        ...this.items.filter((i) => i.type !== 'zone'),
      ]

      for (const item of ordered) {
        const isSelected = item.id === this.selectedId
        const group = new Konva.Group({
          x: item.x,
          y: item.y,
          draggable: !item.locked,
        })

        const rect = new Konva.Rect({
          width: item.width,
          height: item.height,
          fill: item.type === 'zone' ? `${item.fill}1A` : item.fill,
          stroke: isSelected ? '#111827' : item.type === 'zone' ? item.fill : 'rgba(255,255,255,0.25)',
          strokeWidth: isSelected ? 2.5 : item.type === 'zone' ? 1.5 : 1,
          dash: item.type === 'zone' ? [6, 4] : undefined,
          cornerRadius: item.type === 'zone' ? 12 : 8,
        })
        group.add(rect)

        group.add(
          new Konva.Text({
            x: 10,
            y: item.type === 'zone' ? 8 : 8,
            width: item.width - 24,
            text: item.label,
            fontSize: item.type === 'zone' ? 12 : 11,
            fontStyle: 'bold',
            fill: item.type === 'zone' ? item.fill : '#FFFFFF',
            listening: false,
          }),
        )

        if (item.type !== 'zone' && item.code) {
          group.add(
            new Konva.Text({
              x: 10,
              y: 24,
              width: item.width - 20,
              text: item.code,
              fontSize: 10,
              fill: 'rgba(255,255,255,0.85)',
              listening: false,
            }),
          )
        }

        if (item.type !== 'zone' && item.status) {
          group.add(
            new Konva.Circle({
              x: item.width - 10,
              y: 10,
              radius: 4.5,
              fill: STATUS_DOT[item.status] ?? '#10B981',
              stroke: '#FFFFFF',
              strokeWidth: 1.5,
              listening: false,
            }),
          )
        }

        group.on('click tap', (e) => {
          e.cancelBubble = true
          this.selectedId = item.id
          this.render()
        })

        group.on('dragend', () => {
          this.pushHistory()
          let nx = group.x()
          let ny = group.y()
          if (this.snapToGrid) {
            nx = Math.round(nx / this.gridSize) * this.gridSize
            ny = Math.round(ny / this.gridSize) * this.gridSize
          }
          item.x = nx
          item.y = ny
          this.render()
        })

        layer.add(group)
      }

      stage.scale({ x: this.scale, y: this.scale })
      layer.batchDraw()
    },

    addPreset(kind: 'rack' | 'pc' | 'server' | 'zone') {
      const id = `asset-${Date.now()}`
      const presets: Record<string, MapAssetItem> = {
        rack: { id, type: 'rect', label: 'Rack TI', code: `INV-RCK-${this.items.length}`, category: 'Rack', status: 'Disponible', assignedTo: 'Infraestructura', x: 80, y: 80, width: 120, height: 54, fill: '#0EA5E9' },
        pc: { id, type: 'rect', label: 'Equipo PC', code: `INV-PC-${this.items.length}`, category: 'Workstation', status: 'Disponible', assignedTo: 'Soporte TI', x: 120, y: 120, width: 120, height: 52, fill: '#465FFF' },
        server: { id, type: 'rect', label: 'Servidor', code: `INV-SRV-${this.items.length}`, category: 'Servidor', status: 'Asignado', assignedTo: 'DataCenter', x: 160, y: 140, width: 130, height: 54, fill: '#1D2D44' },
        zone: { id, type: 'zone', label: `Zona Nueva`, x: 40, y: 40, width: 220, height: 150, fill: '#10B981' },
      }
      this.items.push(presets[kind])
      this.selectedId = id
      this.render()
      window.$toast?.success(`Elemento "${presets[kind].label}" agregado al plano.`)
    },

    deleteSelected() {
      if (!this.selectedId) return
      this.pushHistory()
      this.items = this.items.filter((i) => i.id !== this.selectedId)
      this.selectedId = null
      this.render()
    },

    zoom(delta: number) {
      this.scale = Math.min(1.8, Math.max(0.6, Number((this.scale + delta).toFixed(2))))
      this.render()
    },

    resetZoom() {
      this.scale = 1
      this.render()
    },

    exportPng() {
      if (!stage) return
      const uri = stage.toDataURL({ pixelRatio: 2 })
      const a = document.createElement('a')
      a.href = uri
      a.download = 'plano-almacen-ti.png'
      a.click()
      window.$toast?.success('Plano exportado como PNG.')
    },

    copyJson() {
      navigator.clipboard?.writeText(JSON.stringify(this.items, null, 2))
      window.$toast?.info('JSON del plano copiado al portapapeles.')
    },
  }
}
