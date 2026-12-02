import type { Editor } from '@tiptap/core'

export interface RichEditorOptions {
  initialContent?: string
  placeholder?: string
  enableTables?: boolean
  enableImages?: boolean
  onUpdate?: (html: string) => void
}

export function createRichEditorWidget(options: RichEditorOptions = {}) {
  let editor: Editor | null = null

  return {
    html: options.initialContent ?? '',
    ready: false,
    words: 0,
    chars: 0,
    tick: 0,
    imageUrl: '',
    imagePopoverOpen: false,

    async init() {
      const target = (this as unknown as { $refs: Record<string, HTMLElement> }).$refs.editorEl
      if (!target) return

      const [
        { Editor: TiptapEditor },
        { default: StarterKit },
        { default: Placeholder },
        { default: TextAlign },
        { Table, TableCell, TableHeader, TableRow },
        { default: Image },
      ] = await Promise.all([
        import('@tiptap/core'),
        import('@tiptap/starter-kit'),
        import('@tiptap/extension-placeholder'),
        import('@tiptap/extension-text-align'),
        import('@tiptap/extension-table'),
        import('@tiptap/extension-image'),
      ])

      editor = new TiptapEditor({
        element: target,
        content: this.html,
        extensions: [
          StarterKit.configure({ link: { openOnClick: false } }),
          Placeholder.configure({ placeholder: options.placeholder ?? 'Escribe aquí tu contenido...' }),
          TextAlign.configure({ types: ['heading', 'paragraph'] }),
          ...(options.enableImages !== false ? [Image.configure({ inline: false, allowBase64: true })] : []),
          ...(options.enableTables !== false
            ? [Table.configure({ resizable: true }), TableRow, TableHeader, TableCell]
            : []),
        ],
        onUpdate: ({ editor: inst }) => {
          this.html = inst.getHTML()
          this.updateCounts(inst)
          this.tick++
          options.onUpdate?.(this.html)
          const el = (this as unknown as { $el: HTMLElement }).$el
          el.dispatchEvent(new CustomEvent('rich-editor-change', { detail: this.html, bubbles: true }))
        },
        onSelectionUpdate: () => {
          this.tick++
        },
      })

      this.updateCounts(editor)
      this.ready = true
    },

    destroy() {
      editor?.destroy()
      editor = null
    },

    updateCounts(inst: Editor) {
      const text = inst.getText()
      this.chars = text.length
      const trimmed = text.trim()
      this.words = trimmed ? trimmed.split(/\s+/).length : 0
    },

    isActive(name: string | Record<string, unknown>, attrs?: Record<string, unknown>): boolean {
      void this.tick
      if (!editor) return false
      return typeof name === 'string' ? editor.isActive(name, attrs) : editor.isActive(name)
    },

    cmd(action: string, arg?: unknown) {
      if (!editor) return
      const chain = editor.chain().focus()
      switch (action) {
        case 'undo': chain.undo().run(); break
        case 'redo': chain.redo().run(); break
        case 'bold': chain.toggleBold().run(); break
        case 'italic': chain.toggleItalic().run(); break
        case 'underline': chain.toggleUnderline().run(); break
        case 'strike': chain.toggleStrike().run(); break
        case 'code': chain.toggleCode().run(); break
        case 'h1': chain.toggleHeading({ level: 1 }).run(); break
        case 'h2': chain.toggleHeading({ level: 2 }).run(); break
        case 'h3': chain.toggleHeading({ level: 3 }).run(); break
        case 'bulletList': chain.toggleBulletList().run(); break
        case 'orderedList': chain.toggleOrderedList().run(); break
        case 'blockquote': chain.toggleBlockquote().run(); break
        case 'hr': chain.setHorizontalRule().run(); break
        case 'alignLeft': chain.setTextAlign('left').run(); break
        case 'alignCenter': chain.setTextAlign('center').run(); break
        case 'alignRight': chain.setTextAlign('right').run(); break
        case 'insertTable': chain.insertTable({ rows: 3, cols: 3, withHeaderRow: true }).run(); break
        case 'addCol': chain.addColumnAfter().run(); break
        case 'addRow': chain.addRowAfter().run(); break
        case 'deleteTable': chain.deleteTable().run(); break
        case 'unsetLink': chain.unsetLink().run(); break
        case 'setLink': {
          const prev = (editor.getAttributes('link').href as string | undefined) ?? 'https://'
          const url = window.prompt('Ingresa la URL del enlace:', prev)
          if (url === null) return
          if (url === '') chain.extendMarkRange('link').unsetLink().run()
          else chain.extendMarkRange('link').setLink({ href: url }).run()
          break
        }
        case 'setImageUrl': {
          const url = String(arg ?? this.imageUrl).trim()
          if (url) {
            chain.setImage({ src: url }).run()
            this.imageUrl = ''
            this.imagePopoverOpen = false
          }
          break
        }
      }
      this.tick++
    },

    onFileUpload(event: Event) {
      const input = event.target as HTMLInputElement
      const file = input.files?.[0]
      if (!file || !editor) return
      const reader = new FileReader()
      reader.onload = () => {
        if (typeof reader.result === 'string') {
          editor?.chain().focus().setImage({ src: reader.result, alt: file.name }).run()
          this.imagePopoverOpen = false
          this.tick++
        }
      }
      reader.readAsDataURL(file)
      input.value = ''
    },
  }
}
