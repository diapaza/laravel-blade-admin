@props([
    'provider',
    'label' => null,
    'href' => null,
    'iconOnly' => false,
])

@if ($iconOnly)
    <a
        @if ($href) href="{{ $href }}" target="_blank" rel="noopener" @endif
        {{ $attributes->merge(['class' => 'social-button', 'aria-label' => $label ?? $provider]) }}
    >
        @switch($provider)
            @case('google') <x-icons.google class="fill-current" /> @break
            @case('x') <x-icons.x-logo class="fill-current" /> @break
            @case('facebook') <x-icons.facebook class="fill-current" /> @break
            @case('linkedin') <x-icons.linkedin class="fill-current" /> @break
        @endswitch
    </a>
@else
    <x-base.button variant="secondary" {{ $attributes->merge(['class' => 'w-full']) }}>
        @switch($provider)
            @case('google') <x-icons.google /> @break
            @case('x') <x-icons.x-logo /> @break
            @case('facebook') <x-icons.facebook /> @break
            @case('linkedin') <x-icons.linkedin /> @break
        @endswitch
        {{ $label }}
    </x-base.button>
@endif
