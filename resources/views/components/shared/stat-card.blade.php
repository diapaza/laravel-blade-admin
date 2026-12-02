@props([
    'label',
    'value',
    'trend' => null,
    'trendPositive' => true,
    'icon' => 'box',
])

<div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-sm dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-white/90">
        <x-dynamic-component :component="'lucide-' . $icon" class="h-6 w-6" />
    </div>
    <div class="mt-5 flex items-end justify-between">
        <div>
            <span class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</span>
            <h4 class="mt-2 text-title-sm font-bold text-gray-800 dark:text-white/90">{{ $value }}</h4>
        </div>
        @if ($trend)
            <x-base.badge :color="$trendPositive ? 'success' : 'error'" variant="light" size="sm">
                {{ $trend }}
            </x-base.badge>
        @endif
    </div>
</div>
