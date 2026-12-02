@props([
    'label' => null,
    'labelFor' => null,
    'required' => false,
    'error' => null,
    'hint' => null,
    'disabled' => false,
])

<div {{ $attributes->merge(['class' => 'space-y-1.5']) }}>
    @if ($label || isset($label))
        <label
            @if ($labelFor) for="{{ $labelFor }}" @endif
            class="block text-sm font-medium {{ $disabled ? 'text-gray-300 dark:text-white/15' : 'text-gray-700 dark:text-gray-400' }}"
        >
            {{ $label }}
            @if ($required)
                <span class="ml-0.5 text-error-500">*</span>
            @endif
        </label>
    @endif

    {{ $slot }}

    @if ($error)
        <p class="text-theme-xs text-error-500">{{ $error }}</p>
    @elseif ($hint)
        <p class="text-theme-xs text-gray-500 dark:text-gray-400">{{ $hint }}</p>
    @endif
</div>
