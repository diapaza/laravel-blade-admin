export function createDndListWidget(group: string, selector: string, onEndEvent = 'dnd-changed') {
  return {
    async init() {
      const parent = (this as unknown as { $el: HTMLElement }).$el
      const { dragAndDrop, animations } = await import('@formkit/drag-and-drop')

      const getIds = () =>
        Array.from(parent.querySelectorAll<HTMLElement>(`[${selector}]`)).map(
          (el) => el.getAttribute('data-id') ?? '',
        )

      dragAndDrop({
        parent,
        getValues: getIds,
        setValues: (newValues: string[]) => {
          parent.dispatchEvent(
            new CustomEvent(onEndEvent, {
              detail: {
                columnId: parent.getAttribute('data-column-id'),
                ids: newValues,
              },
              bubbles: true,
            }),
          )
        },
        config: {
          group,
          plugins: [animations()],
          draggable: (el) => el.hasAttribute(selector),
          dragPlaceholderClass: 'opacity-40',
        },
      })
    },
  }
}
