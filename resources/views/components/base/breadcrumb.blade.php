@props([
    'items' => [],
    'separator' => '/',
])

<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'flex items-center']) }}>
    <ol class="flex flex-wrap items-center gap-1.5 text-sm">
        @foreach ($items as $idx => $item)
            <li class="inline-flex items-center gap-1.5">
                @if (!empty($item['to']) && $idx < count($items) - 1)
                    <a href="{{ $item['to'] }}" wire:navigate class="inline-flex items-center gap-1.5 text-gray-500 transition-colors hover:text-brand-500 dark:text-gray-400 dark:hover:text-brand-400">
                        @if (!empty($item['icon']))
                            <x-dynamic-component :component="'lucide-' . $item['icon']" class="h-3.5 w-3.5 shrink-0" />
                        @endif
                        <span>{{ $item['label'] }}</span>
                    </a>
                @else
                    <span class="inline-flex items-center gap-1.5 {{ $idx === count($items) - 1 ? 'font-medium text-gray-800 dark:text-white/90' : 'text-gray-500 dark:text-gray-400' }}">
                        @if (!empty($item['icon']))
                            <x-dynamic-component :component="'lucide-' . $item['icon']" class="h-3.5 w-3.5 shrink-0" />
                        @endif
                        <span>{{ $item['label'] }}</span>
                    </span>
                @endif

                @if ($idx < count($items) - 1)
                    @if ($separator === 'chevron' || $separator === '>')
                        <x-lucide-chevron-right class="h-4 w-4 shrink-0 text-gray-400 dark:text-gray-500" aria-hidden="true" />
                    @else
                        <span class="text-gray-400 dark:text-gray-600" aria-hidden="true">{{ $separator }}</span>
                    @endif
                @endif
            </li>
        @endforeach
    </ol>
</nav>
