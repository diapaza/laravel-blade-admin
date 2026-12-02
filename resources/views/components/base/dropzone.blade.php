@props([
    'accept' => 'image/*,.pdf',
    'multiple' => true,
    'hint' => 'PNG, JPG, WebP o PDF hasta 10MB',
])

<div
    x-data="{
        dragging: false,
        files: [],
        addFiles(fileList) {
            const incoming = Array.from(fileList || []).map(f => ({
                name: f.name,
                size: (f.size / 1024).toFixed(1) + ' KB',
                type: f.type || 'archivo'
            }));
            this.files = @js($multiple) ? [...this.files, ...incoming] : incoming.slice(0, 1);
            window.$toast?.success('Archivo(s) listo(s)', incoming.length + ' archivo(s) agregado(s)');
        },
        remove(idx) {
            this.files.splice(idx, 1);
        }
    }"
    {{ $attributes->merge(['class' => 'space-y-3']) }}
>
    <div
        @dragover.prevent="dragging = true"
        @dragleave.prevent="dragging = false"
        @drop.prevent="dragging = false; addFiles($event.dataTransfer.files)"
        @click="$refs.fileInput.click()"
        class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed p-8 text-center transition-colors"
        :class="dragging
            ? 'border-brand-500 bg-brand-50/50 dark:bg-brand-500/10'
            : 'border-gray-300 bg-gray-50/50 hover:border-brand-400 dark:border-gray-700 dark:bg-gray-900/40 dark:hover:border-brand-500'"
    >
        <input
            x-ref="fileInput"
            type="file"
            accept="{{ $accept }}"
            @if($multiple) multiple @endif
            class="hidden"
            @change="addFiles($event.target.files); $event.target.value = ''"
        />
        <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-gray-200/70 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
            <x-lucide-upload-cloud class="h-6 w-6" />
        </div>
        <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">
            Arrastra y suelta tus archivos aquí
        </h4>
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $hint }}</p>
        <span class="mt-3 text-xs font-medium text-brand-500 underline">Explorar archivos</span>
    </div>

    <template x-if="files.length > 0">
        <ul class="divide-y divide-gray-100 rounded-xl border border-gray-200 bg-white dark:divide-gray-800 dark:border-gray-800 dark:bg-gray-900">
            <template x-for="(file, idx) in files" :key="idx">
                <li class="flex items-center justify-between px-3.5 py-2.5 text-xs">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <x-lucide-file class="h-4 w-4 shrink-0 text-brand-500" />
                        <span class="truncate font-medium text-gray-800 dark:text-white/90" x-text="file.name"></span>
                        <span class="shrink-0 text-gray-400" x-text="file.size"></span>
                    </div>
                    <button type="button" @click="remove(idx)" class="text-gray-400 hover:text-error-500">
                        <x-lucide-x class="h-4 w-4" />
                    </button>
                </li>
            </template>
        </ul>
    </template>
</div>
