export interface CalendarEvent {
  id: string
  title: string
  start: string
  end?: string
  color?: string
}

export function createCalendarWidget(initialEvents: CalendarEvent[] = []) {
  let calendar: import('@fullcalendar/core').Calendar | null = null

  return {
    async init() {
      const el = (this as unknown as { $refs: Record<string, HTMLElement> }).$refs.calendarEl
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

      calendar = new Calendar(el, {
        plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
        initialView: 'dayGridMonth',
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay',
        },
        events: initialEvents,
        eventClick: (info) => {
          window.$toast?.info(`Evento: ${info.event.title}`)
        },
      })

      calendar.render()
    },

    destroy() {
      calendar?.destroy()
      calendar = null
    },
  }
}
