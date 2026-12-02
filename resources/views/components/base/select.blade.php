@props([
    'options' => [],
    'placeholder' => null,
])

<div class="relative">
    <select
        {{ $attributes->merge(['class' => 'h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent py-2.5 pl-4 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800']) }}
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $opt)
            <option value="{{ is_array($opt) ? $opt['value'] : $opt }}">
                {{ is_array($opt) ? $opt['label'] : $opt }}
            </option>
        @endforeach
        {{ $slot }}
    </select>
    <x-lucide-chevron-down class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
</div>
