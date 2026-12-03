@props([
    'label' => 'Cargando...',
    'size' => 'lg',
])

<div
    id="app-page-loader"
    data-page-loader
    data-state="visible"
    aria-live="polite"
    aria-busy="true"
    class="page-loader fixed inset-0 z-[999999] flex items-center justify-center bg-gray-50/95 backdrop-blur-[2px] transition-opacity duration-200 dark:bg-gray-900/95"
>
    <div class="flex flex-col items-center gap-4">
        <x-shared.san-gaban-loader :size="$size" />
        @if ($label)
            <span class="text-xs font-medium tracking-widest uppercase text-gray-500 dark:text-gray-400">
                {{ $label }}
            </span>
        @endif
    </div>
</div>
