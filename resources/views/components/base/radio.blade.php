@props([
    'id' => null,
    'name' => 'radio',
    'value' => '',
    'label' => null,
    'checked' => false,
    'disabled' => false,
])

@php
    $inputId = $id ?? 'radio-' . uniqid();
@endphp

<label for="{{ $inputId }}" class="inline-flex select-none items-center gap-2.5 text-sm font-medium {{ $disabled ? 'cursor-not-allowed opacity-50' : 'cursor-pointer text-gray-700 dark:text-gray-300' }}">
    <input
        id="{{ $inputId }}"
        type="radio"
        name="{{ $name }}"
        value="{{ $value }}"
        @checked($checked)
        @disabled($disabled)
        {{ $attributes->merge(['class' => 'h-4 w-4 border-gray-300 text-brand-500 focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900']) }}
    />
    @if ($label)
        <span>{{ $label }}</span>
    @elseif ($slot->isNotEmpty())
        <span>{{ $slot }}</span>
    @endif
</label>
