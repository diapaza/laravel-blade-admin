export interface CalendarEvent {
  id: string
  title: string
  start: string
  end?: string
  allDay?: boolean
  extendedProps?: {
    calendar?: string
  }
}

const eventColors: Record<string, string> = {
  Danger: 'danger',
  Success: 'success',
  Primary: 'primary',
  Warning: 'warning',
}

function renderEventContent(eventInfo: any) {
  const calendar = String(eventInfo.event.extendedProps?.calendar || 'Primary').toLowerCase()
  const tone = eventColors[calendar] ?? calendar

  const container = document.createElement('div')
  container.className = `event-fc-color flex fc-event-main fc-bg-${tone} p-1 rounded-sm`

  const dot = document.createElement('div')
  dot.className = 'fc-daygrid-event-dot'

  const title = document.createElement('div')
  title.className = 'fc-event-title'
  title.textContent = eventInfo.event.title

  container.append(dot, title)
  return { domNodes: [container] }
}

export function createCalendarWidget(initialEvents: CalendarEvent[] = []) {
  let calendar: import('@fullcalendar/core').Calendar | null = null

  return {
    modalOpen: false,
    editingId: null as string | null,
    form: { title: '', start: '', end: '', calendar: 'Primary' },
    eventColors: ['Danger', 'Success', 'Primary', 'Warning'],

    async init() {
      const refs = (this as unknown as { $refs: Record<string, HTMLElement> }).$refs
      const el = refs.calendarEl ?? refs.calendar
      if (!el) return

      const [
        { Calendar },
        { default: dayGridPlugin },
        { default: timeGridPlugin },
        { default: interactionPlugin },
      ] = await Promise.all([
        import('@fullcalendar/core'),
        import('@fullcalendar/daygrid'),
        import('@fullcalendar/timegrid'),
        import('@fullcalendar/interaction'),
      ])

      const widget = this

      calendar = new Calendar(el, {
        plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
        initialView: 'dayGridMonth',
        height: 'auto',
        headerToolbar: {
          left: 'prev,next addEventButton',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay',
        },
        customButtons: {
          addEventButton: {
            text: 'Add Event +',
            click: () => widget.openCreate(),
          },
        },
        events: initialEvents,
        selectable: true,
        select: (info: any) => widget.openCreate(info.startStr, info.endStr || info.startStr),
        eventClick: (info: any) => widget.openEdit(info.event),
        eventContent: renderEventContent,
      })

      calendar.render()
    },

    openCreate(start = '', end = '') {
      this.editingId = null
      this.form = {
        title: '',
        start: start ? start.slice(0, 10) : new Date().toISOString().slice(0, 10),
        end: end ? end.slice(0, 10) : '',
        calendar: 'Primary',
      }
      this.modalOpen = true
    },

    openEdit(event: any) {
      this.editingId = event.id
      this.form = {
        title: event.title ?? '',
        start: event.startStr ? event.startStr.slice(0, 10) : '',
        end: event.endStr ? event.endStr.slice(0, 10) : '',
        calendar: event.extendedProps?.calendar ?? 'Primary',
      }
      this.modalOpen = true
    },

    save() {
      if (!calendar || !this.form.title.trim()) return

      const payload = {
        title: this.form.title.trim(),
        start: this.form.start || undefined,
        end: this.form.end || undefined,
        allDay: true,
        extendedProps: { calendar: this.form.calendar },
      }

      if (this.editingId) {
        const existing = calendar.getEventById(this.editingId)
        if (existing) {
          existing.setProp('title', payload.title)
          if (payload.start) existing.setStart(payload.start)
          if (payload.end) existing.setEnd(payload.end)
          existing.setExtendedProp('calendar', payload.extendedProps.calendar)
        }
        window.$toast?.success('Evento actualizado', payload.title)
      } else {
        calendar.addEvent({ id: String(Date.now()), ...payload })
        window.$toast?.success('Evento creado', payload.title)
      }

      this.close()
    },

    remove() {
      if (!calendar || !this.editingId) return
      calendar.getEventById(this.editingId)?.remove()
      window.$toast?.warning('Evento eliminado')
      this.close()
    },

    close() {
      this.modalOpen = false
      this.editingId = null
      this.form = { title: '', start: '', end: '', calendar: 'Primary' }
    },

    destroy() {
      calendar?.destroy()
      calendar = null
    },
  }
}
