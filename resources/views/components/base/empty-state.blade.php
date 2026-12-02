@props([
    'title' => 'No results found',
    'description' => 'Try adjusting your search or filter criteria.',
    'icon' => 'inbox',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-2xl border border-dashed border-gray-200 bg-gray-50/50 px-6 py-12 text-center dark:border-gray-800 dark:bg-white/[0.02]']) }}>
    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400">
        <x-dynamic-component :component="'lucide-' . $icon" class="h-6 w-6" />
    </div>
    <h4 class="text-sm font-semibold text-gray-900 dark:text-white">{{ $title }}</h4>
    @if ($description)
        <p class="mt-1 max-w-sm text-xs text-gray-500 dark:text-gray-400">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5 flex flex-wrap items-center justify-center gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
