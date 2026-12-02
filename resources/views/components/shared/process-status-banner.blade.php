@props([
    'title',
    'subtitle' => null,
    'status' => 'Running',
    'color' => 'primary',
    'mode' => 'indeterminate',
    'value' => 0,
])

<div {{ $attributes->merge(['class' => 'flex items-center justify-between gap-4 rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]']) }}>
    <div class="flex items-center gap-3">
        <x-base.progress-spinner
            :mode="$mode"
            :value="$mode === 'determinate' ? $value : null"
            size="md"
            :color="$color"
            :show-value="$mode === 'determinate'"
        />
        <div>
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $title }}</p>
            @if ($subtitle)
                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
    <x-base.badge :color="$color" size="sm">{{ $status }}</x-base.badge>
</div>
