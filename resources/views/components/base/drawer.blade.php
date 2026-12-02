@props([
    'title' => '',
    'subtitle' => null,
    'side' => 'right',
    'position' => null,
    'size' => 'md',
    'state' => 'open',
    'closeOnBackdrop' => true,
])

@php
    $placement = $position ?? $side;

    $align = match ($placement) {
        'left' => 'justify-start items-stretch',
        'bottom' => 'items-end justify-end flex-col',
        'top' => 'items-start justify-stretch flex-col',
        default => 'justify-end items-stretch',
    };

    $panel = match ($placement) {
        'left', 'right' => match ($size) {
            'sm' => 'h-full w-full max-w-sm',
            'lg' => 'h-full w-full max-w-xl',
            'xl' => 'h-full w-full max-w-2xl',
            default => 'h-full w-full max-w-md',
        },
        default => match ($size) {
            'sm' => 'w-full max-h-[35vh]',
            'lg' => 'w-full max-h-[70vh]',
            'xl' => 'w-full max-h-[85vh]',
            default => 'w-full max-h-[50vh]',
        },
    };
@endphp

<div
    x-show="{{ $state }}"
    x-cloak
    x-effect="document.documentElement.classList.toggle('overflow-hidden', {{ $state }})"
    x-transition.opacity.duration.150ms
    {{ $attributes->merge(['class' => "fixed inset-0 z-99999 flex bg-gray-900/50 backdrop-blur-[2px] {$align}"]) }}
    role="dialog"
    aria-modal="true"
    @keydown.escape.window="{{ $state }} = false"
>
    <div
        class="absolute inset-0"
        @if ($closeOnBackdrop) @click="{{ $state }} = false" @endif
    ></div>

    <div class="relative flex flex-col bg-white shadow-theme-xl dark:border-gray-800 dark:bg-gray-900 {{ $panel }}">
        @if ($title || $subtitle || isset($header))
            <div class="flex items-start justify-between gap-4 border-b border-gray-200 px-6 py-4 dark:border-gray-800">
                @isset($header)
                    {{ $header }}
                @else
                    <div>
                        @if ($title)
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $title }}</h3>
                        @endif
                        @if ($subtitle)
                            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ $subtitle }}</p>
                        @endif
                    </div>
                @endisset

                <button
                    type="button"
                    aria-label="Cerrar"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-white/10 dark:hover:text-white"
                    @click="{{ $state }} = false"
                >
                    <x-lucide-x class="h-5 w-5" />
                </button>
            </div>
        @endif

        <div class="custom-scrollbar flex-1 overflow-y-auto px-6 py-5">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="flex items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-800">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
