@props([
    'videoId' => 'dQw4w9WgXcQ',
    'title' => 'YouTube Video',
    'aspectRatio' => '16:9',
])

@php
    $ratioClass = match ($aspectRatio) {
        '4:3' => 'aspect-4/3',
        '21:9' => 'aspect-21/9',
        '1:1' => 'aspect-square',
        default => 'aspect-video',
    };
@endphp

<div {{ $attributes->merge(['class' => "overflow-hidden rounded-xl border border-gray-200 bg-black dark:border-gray-800 {$ratioClass}"]) }}>
    <iframe
        src="https://www.youtube.com/embed/{{ $videoId }}"
        title="{{ $title }}"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen
        class="h-full w-full"
    ></iframe>
</div>
