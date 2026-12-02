@props([
    'title' => null,
    'description' => null,
    'contentClass' => '',
])

@php
    $hasHeader = $title || isset($header);
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-gray-200 bg-white shadow-theme-sm dark:border-gray-800 dark:bg-white/[0.03]']) }}>
    @if ($hasHeader)
        <div class="px-6 py-5">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    @if ($title)
                        <h3 class="text-base font-medium text-gray-800 dark:text-white/90">{{ $title }}</h3>
                    @endif
                    @if ($description)
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $description }}</p>
                    @endif
                </div>
                @isset($header)
                    <div>{{ $header }}</div>
                @endisset
            </div>
        </div>
    @endif

    <div class="{{ $hasHeader ? 'border-t border-gray-100 dark:border-gray-800' : '' }} p-4 sm:p-6 {{ $contentClass }}">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="border-t border-gray-100 px-6 py-4 dark:border-gray-800">
            {{ $footer }}
        </div>
    @endisset
</div>
