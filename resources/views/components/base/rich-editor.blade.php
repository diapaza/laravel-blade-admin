@props([
    'initialContent' => null,
    'value' => null,
    'placeholder' => 'Escribe aquí tu contenido...',
    'minHeight' => '240px',
])

@php
    $content = $initialContent ?? $value ?? '';
@endphp

<div
    x-data="richEditor({ initialContent: @js($content), placeholder: @js($placeholder) })"
    class="overflow-hidden rounded-xl border border-gray-300 bg-white shadow-theme-xs focus-within:border-brand-300 focus-within:ring-3 focus-within:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900"
>
    <!-- Toolbar -->
    <div class="flex flex-wrap items-center gap-1 border-b border-gray-200 bg-gray-50/80 px-2.5 py-2 dark:border-gray-800 dark:bg-white/[0.02]">
        <button type="button" title="Deshacer" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-200/70 dark:text-gray-400 dark:hover:bg-white/10" @click="cmd('undo')"><x-lucide-undo-2 class="h-4 w-4" /></button>
        <button type="button" title="Rehacer" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-200/70 dark:text-gray-400 dark:hover:bg-white/10" @click="cmd('redo')"><x-lucide-redo-2 class="h-4 w-4" /></button>
        <span class="mx-1 h-5 w-px bg-gray-200 dark:bg-gray-700"></span>
        <button type="button" title="Negrita" :class="isActive('bold') ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/20' : 'text-gray-600 dark:text-gray-400'" class="flex h-8 w-8 items-center justify-center rounded-lg hover:bg-gray-200/70" @click="cmd('bold')"><x-lucide-bold class="h-4 w-4" /></button>
        <button type="button" title="Cursiva" :class="isActive('italic') ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/20' : 'text-gray-600 dark:text-gray-400'" class="flex h-8 w-8 items-center justify-center rounded-lg hover:bg-gray-200/70" @click="cmd('italic')"><x-lucide-italic class="h-4 w-4" /></button>
        <button type="button" title="Subrayado" :class="isActive('underline') ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/20' : 'text-gray-600 dark:text-gray-400'" class="flex h-8 w-8 items-center justify-center rounded-lg hover:bg-gray-200/70" @click="cmd('underline')"><x-lucide-underline class="h-4 w-4" /></button>
        <button type="button" title="Tachado" :class="isActive('strike') ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/20' : 'text-gray-600 dark:text-gray-400'" class="flex h-8 w-8 items-center justify-center rounded-lg hover:bg-gray-200/70" @click="cmd('strike')"><x-lucide-strikethrough class="h-4 w-4" /></button>
        <span class="mx-1 h-5 w-px bg-gray-200 dark:bg-gray-700"></span>
        <button type="button" title="Título 2" :class="isActive('heading', { level: 2 }) ? 'bg-brand-50 text-brand-600' : 'text-gray-600 dark:text-gray-400'" class="flex h-8 w-8 items-center justify-center rounded-lg hover:bg-gray-200/70" @click="cmd('h2')"><x-lucide-heading-2 class="h-4 w-4" /></button>
        <button type="button" title="Lista viñetas" :class="isActive('bulletList') ? 'bg-brand-50 text-brand-600' : 'text-gray-600 dark:text-gray-400'" class="flex h-8 w-8 items-center justify-center rounded-lg hover:bg-gray-200/70" @click="cmd('bulletList')"><x-lucide-list class="h-4 w-4" /></button>
        <button type="button" title="Lista numerada" :class="isActive('orderedList') ? 'bg-brand-50 text-brand-600' : 'text-gray-600 dark:text-gray-400'" class="flex h-8 w-8 items-center justify-center rounded-lg hover:bg-gray-200/70" @click="cmd('orderedList')"><x-lucide-list-ordered class="h-4 w-4" /></button>
        <button type="button" title="Cita" :class="isActive('blockquote') ? 'bg-brand-50 text-brand-600' : 'text-gray-600 dark:text-gray-400'" class="flex h-8 w-8 items-center justify-center rounded-lg hover:bg-gray-200/70" @click="cmd('blockquote')"><x-lucide-quote class="h-4 w-4" /></button>
        <span class="mx-1 h-5 w-px bg-gray-200 dark:bg-gray-700"></span>
        <button type="button" title="Enlace" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-200/70 dark:text-gray-400" @click="cmd('setLink')"><x-lucide-link-2 class="h-4 w-4" /></button>

        <!-- Image Popover -->
        <div class="relative" @click.outside="imagePopoverOpen = false">
            <button type="button" title="Insertar imagen" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-200/70 dark:text-gray-400" @click="imagePopoverOpen = !imagePopoverOpen"><x-lucide-image-plus class="h-4 w-4" /></button>
            <div x-show="imagePopoverOpen" x-cloak class="absolute left-0 top-full z-50 mt-2 w-72 rounded-xl border border-gray-200 bg-white p-3.5 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
                <div class="space-y-3">
                    <div class="flex gap-2">
                        <input type="url" x-model="imageUrl" placeholder="https://ejemplo.com/img.png" class="h-9 w-full rounded-lg border border-gray-300 bg-transparent px-3 text-xs dark:border-gray-700" @keydown.enter.prevent="cmd('setImageUrl')" />
                        <x-base.button size="sm" @click="cmd('setImageUrl')">OK</x-base.button>
                    </div>
                    <x-base.button size="sm" variant="outline" class="w-full" @click="$refs.imgUpload.click()">
                        <x-lucide-upload class="h-3.5 w-3.5" /> Subir desde dispositivo
                    </x-base.button>
                </div>
            </div>
            <input x-ref="imgUpload" type="file" accept="image/*" class="hidden" @change="onFileUpload($event)" />
        </div>

        <!-- Table Controls -->
        <span class="mx-1 h-5 w-px bg-gray-200 dark:bg-gray-700"></span>
        <button type="button" title="Insertar tabla 3x3" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-200/70 dark:text-gray-400" @click="cmd('insertTable')"><x-lucide-table class="h-4 w-4" /></button>
        <template x-if="isActive('table')">
            <div class="inline-flex items-center gap-1">
                <button type="button" title="Agregar columna" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-200/70 dark:text-gray-400" @click="cmd('addCol')"><x-lucide-columns-3 class="h-4 w-4" /></button>
                <button type="button" title="Agregar fila" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-200/70 dark:text-gray-400" @click="cmd('addRow')"><x-lucide-rows-3 class="h-4 w-4" /></button>
                <button type="button" title="Eliminar tabla" class="flex h-8 w-8 items-center justify-center rounded-lg text-error-500 hover:bg-error-50" @click="cmd('deleteTable')"><x-lucide-trash-2 class="h-4 w-4" /></button>
            </div>
        </template>
    </div>

    <div x-ref="editorEl" class="prose prose-sm max-w-none px-4 py-3 text-gray-800 focus:outline-hidden dark:prose-invert dark:text-white/90" style="min-height: {{ $minHeight }}"></div>

    <div class="flex items-center justify-between border-t border-gray-100 bg-gray-50/50 px-4 py-2 text-xs text-gray-400 dark:border-gray-800 dark:bg-white/[0.01]">
        <span><span x-text="words"></span> palabras · <span x-text="chars"></span> caracteres</span>
        <span>Tiptap v3 · Tablas e Imágenes</span>
    </div>
</div>
