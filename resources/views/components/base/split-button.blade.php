@props([
    'label' => 'Save',
    'variant' => 'primary',
    'items' => [],
])

@php
    $baseBg = match ($variant) {
        'outline' => 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.03]',
        'danger' => 'bg-error-500 text-white hover:bg-error-600',
        default => 'bg-brand-500 text-white hover:bg-brand-600',
    };
    $dividerBorder = $variant === 'outline' ? 'border-l border-gray-300 dark:border-gray-700' : 'border-l border-white/20';
@endphp

<div x-data="{ open: false }" @click.outside="open = false" class="relative inline-flex">
    <button
        type="button"
        @click="$dispatch('split-primary'); window.$toast?.success(@js($label), 'Acción principal ejecutada.')"
        class="inline-flex items-center gap-2 rounded-l-lg px-4 py-2.5 text-sm font-medium transition-colors {{ $baseBg }}"
    >
        {{ $label }}
    </button>
    <button
        type="button"
        @click="open = !open"
        class="inline-flex items-center rounded-r-lg px-2.5 py-2.5 transition-colors {{ $baseBg }} {{ $dividerBorder }}"
        aria-label="More options"
    >
        <x-lucide-chevron-down class="h-4 w-4 transition-transform" ::class="open ? 'rotate-180' : ''" />
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition
        class="absolute right-0 top-full z-40 mt-1.5 w-48 rounded-xl border border-gray-200 bg-white p-1.5 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900"
    >
        @foreach ($items as $item)
            <button
                type="button"
                @click="open = false; window.$toast?.info(@js($item['label']), @js($item['desc'] ?? 'Acción seleccionada.'))"
                class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-medium {{ !empty($item['danger']) ? 'text-error-600 hover:bg-error-50 dark:text-error-400 dark:hover:bg-error-500/10' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5' }}"
            >
                @if (!empty($item['icon']))
                    <x-dynamic-component :component="'lucide-' . $item['icon']" class="h-3.5 w-3.5" />
                @endif
                <span>{{ $item['label'] }}</span>
            </button>
        @endforeach
    </div>
</div>
