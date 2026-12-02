@props(['label' => null])

<label class="inline-flex cursor-pointer items-center gap-2.5 select-none">
    <input
        type="checkbox"
        {{ $attributes->merge(['class' => 'h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900']) }}
    />
    @if ($label || $slot->isNotEmpty())
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label ?? $slot }}</span>
    @endif
</label>
