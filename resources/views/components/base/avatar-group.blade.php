@props([
    'avatars' => [],
    'items' => null,
    'max' => 4,
    'size' => 'medium',
])

@php
    $list = $items ?? $avatars;
    $visible = array_slice($list, 0, $max);
    $overflow = max(0, count($list) - $max);
    $overflowSize = match ($size) {
        'xs', 'xsmall' => 'h-6 w-6 text-[10px]',
        'sm', 'small' => 'h-8 w-8 text-xs',
        'lg', 'large' => 'h-12 w-12 text-sm',
        default => 'h-10 w-10 text-xs',
    };
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center -space-x-2.5']) }}>
    @foreach ($visible as $avatar)
        <div class="rounded-full ring-2 ring-white dark:ring-gray-900" title="{{ $avatar['alt'] ?? '' }}">
            <x-base.avatar
                :src="$avatar['src'] ?? null"
                :initials="$avatar['initials'] ?? null"
                :alt="$avatar['alt'] ?? 'User'"
                :size="$size"
                :status="$avatar['status'] ?? 'none'"
            />
        </div>
    @endforeach

    @if ($overflow > 0)
        <span class="inline-flex items-center justify-center rounded-full bg-gray-100 font-semibold text-gray-600 ring-2 ring-white dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-900 {{ $overflowSize }}">
            +{{ $overflow }}
        </span>
    @endif
</div>
