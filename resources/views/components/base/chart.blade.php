@props([
    'options' => [],
    'height' => null,
    'chartId' => null,
])

@php
    $chartHeight = $height ?? data_get($options, 'chart.height', 320);
@endphp

<div {{ $attributes->merge(['class' => 'w-full']) }} x-data="apexChart(@js($options))">
    <div @if ($chartId) id="{{ $chartId }}" @endif x-ref="canvas" style="min-height: {{ (int) $chartHeight }}px;"></div>
</div>
