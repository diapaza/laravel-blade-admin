@props([
    'label' => 'Cargando...',
])

<div
    id="app-page-loader"
    data-page-loader
    data-state="visible"
    aria-live="polite"
    aria-busy="true"
    class="page-loader fixed inset-0 z-[999999] flex items-center justify-center bg-gray-50/95 backdrop-blur-[2px] transition-opacity duration-200 dark:bg-gray-900/95"
>
    <div class="flex flex-col items-center gap-3">
        <x-base.loader size="lg" color="brand" />
        <span class="text-xs font-medium tracking-wide text-gray-500 dark:text-gray-400">
            {{ $label }}
        </span>
    </div>
</div>
