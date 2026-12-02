@props([
    'variant' => 'info',
    'title' => '',
    'message' => '',
    'linkHref' => null,
    'linkText' => 'Learn more',
])

@php
    $styles = match ($variant) {
        'success' => ['box' => 'border-success-500 bg-success-50 dark:border-success-500/30 dark:bg-success-500/15', 'icon' => 'text-success-500', 'lucide' => 'check-circle-2'],
        'error' => ['box' => 'border-error-500 bg-error-50 dark:border-error-500/30 dark:bg-error-500/15', 'icon' => 'text-error-500', 'lucide' => 'alert-circle'],
        'warning' => ['box' => 'border-warning-500 bg-warning-50 dark:border-warning-500/30 dark:bg-warning-500/15', 'icon' => 'text-warning-500', 'lucide' => 'alert-triangle'],
        default => ['box' => 'border-blue-light-500 bg-blue-light-50 dark:border-blue-light-500/30 dark:bg-blue-light-500/15', 'icon' => 'text-blue-light-500', 'lucide' => 'info'],
    };
@endphp

<div {{ $attributes->merge(['class' => "rounded-xl border p-4 {$styles['box']}"]) }}>
    <div class="flex items-start gap-3">
        <div class="mt-0.5 shrink-0 {{ $styles['icon'] }}">
            <x-dynamic-component :component="'lucide-' . $styles['lucide']" class="h-5 w-5" />
        </div>
        <div>
            @if ($title)
                <h4 class="mb-1 text-sm font-semibold text-gray-800 dark:text-white/90">{{ $title }}</h4>
            @endif
            @if ($message)
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $message }}</p>
            @endif
            {{ $slot }}
            @if ($linkHref)
                <a href="{{ $linkHref }}" wire:navigate class="mt-3 inline-block text-sm font-medium text-gray-500 underline dark:text-gray-400">
                    {{ $linkText }}
                </a>
            @endif
        </div>
    </div>
</div>
