@props([
    'items' => [],
    'variant' => 'basic',
])

<div {{ $attributes->merge(['class' => 'space-y-0']) }}>
    @foreach ($items as $item)
        @if ($variant === 'opposite')
            <div class="flex gap-4 pb-8 last:pb-0">
                <div class="w-20 shrink-0 pt-0.5 text-right text-xs text-gray-500 dark:text-gray-400">{{ $item['time'] ?? '' }}</div>
                <div class="relative flex flex-col items-center">
                    <span class="h-4 w-4 shrink-0 rounded-full border-2 bg-white dark:bg-gray-900 {{ $item['ring'] ?? 'border-brand-500' }}"></span>
                    @if (! $loop->last)
                        <span class="mt-1 w-px flex-1 bg-gray-200 dark:bg-gray-800"></span>
                    @endif
                </div>
                <div class="-mt-0.5">
                    <h4 class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $item['title'] ?? '' }}</h4>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $item['description'] ?? '' }}</p>
                </div>
            </div>
        @else
            <div class="relative flex gap-4 pb-8 last:pb-0">
                <div class="relative flex flex-col items-center">
                    <span class="mt-1 h-3 w-3 shrink-0 rounded-full {{ $item['dot'] ?? 'bg-brand-500' }}"></span>
                    @if (! $loop->last)
                        <span class="mt-1 w-px flex-1 bg-gray-200 dark:bg-gray-800"></span>
                    @endif
                </div>
                <div class="-mt-0.5">
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $item['time'] ?? '' }}</p>
                    <h4 class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $item['title'] ?? '' }}</h4>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $item['description'] ?? '' }}</p>
                </div>
            </div>
        @endif
    @endforeach
</div>
