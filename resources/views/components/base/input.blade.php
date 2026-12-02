@props([
    'type' => 'text',
    'error' => false,
])

<div class="relative flex items-center">
    @isset($prepend)
        <span class="pointer-events-none absolute left-3.5 text-gray-400">{{ $prepend }}</span>
    @endisset

    <input
        type="{{ $type }}"
        {{ $attributes->merge([
            'class' => 'h-11 w-full rounded-lg border bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:outline-hidden focus:ring-3 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 ' .
                (isset($prepend) ? 'pl-10 ' : '') .
                (isset($append) ? 'pr-10 ' : '') .
                ($error
                    ? 'border-error-500 focus:border-error-300 focus:ring-error-500/10 dark:border-error-700'
                    : 'border-gray-300 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:focus:border-brand-800'),
        ]) }}
    />

    @isset($append)
        <span class="absolute right-3 text-gray-400">{{ $append }}</span>
    @endisset
</div>
