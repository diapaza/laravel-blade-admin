@props([
    'title',
    'subtitle' => null,
    'status' => 'Running',
    'color' => 'primary',
    'mode' => 'indeterminate',
    'value' => 0,
])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03] sm:p-5']) }}>
    <div class="flex items-center gap-4">
        <x-base.progress-spinner
            :mode="$mode"
            :value="$mode === 'determinate' ? $value : null"
            size="md"
            :color="$color"
            :show-value="$mode === 'determinate'"
        />

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h4 class="truncate text-sm font-semibold text-gray-800 dark:text-white/90">{{ $title }}</h4>
                <x-base.badge :color="$color" size="sm">{{ $status }}</x-base.badge>
            </div>

            @if ($subtitle)
                <p class="mt-0.5 text-theme-xs text-gray-500 dark:text-gray-400">{{ $subtitle }}</p>
            @endif

            <x-base.progress-bar
                class="mt-3"
                :mode="$mode"
                :value="$value"
                :color="$color"
                size="sm"
                :show-value="$mode === 'determinate'"
                label-position="outside"
            />
        </div>
    </div>
</div>
