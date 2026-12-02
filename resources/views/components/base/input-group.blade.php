@props([
    'prefix' => null,
    'suffix' => null,
])

<div {{ $attributes->merge(['class' => 'flex h-11 w-full items-stretch overflow-hidden rounded-lg border border-gray-300 bg-transparent shadow-theme-xs focus-within:border-brand-300 focus-within:ring-3 focus-within:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:focus-within:border-brand-800']) }}>
    @if ($prefix || isset($prefixSlot))
        <span class="inline-flex items-center border-r border-gray-200 bg-gray-50 px-3.5 text-sm text-gray-500 dark:border-gray-800 dark:bg-white/[0.03] dark:text-gray-400">
            {{ $prefixSlot ?? $prefix }}
        </span>
    @endif

    <div class="flex flex-1 items-center">
        {{ $slot }}
    </div>

    @if ($suffix || isset($suffixSlot))
        <span class="inline-flex items-center border-l border-gray-200 bg-gray-50 px-3.5 text-sm text-gray-500 dark:border-gray-800 dark:bg-white/[0.03] dark:text-gray-400">
            {{ $suffixSlot ?? $suffix }}
        </span>
    @endif
</div>
