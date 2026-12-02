@props([
    'status',
    'map' => [],
    'size' => 'sm',
    'variant' => 'light',
])

@php
    $defaultMap = [
        'Active' => 'success',
        'Pending' => 'warning',
        'Cancel' => 'error',
        'Canceled' => 'error',
        'Delivered' => 'success',
        'Disponible' => 'success',
        'Asignado' => 'primary',
        'Mantenimiento' => 'warning',
        'Synced' => 'success',
        'Updated' => 'info',
        'Hiring' => 'info',
        'Review' => 'warning',
        'Draft' => 'light',
    ];

    $color = $map[$status] ?? $defaultMap[$status] ?? 'light';
@endphp

<x-base.badge :color="$color" :size="$size" :variant="$variant" {{ $attributes }}>{{ $status }}</x-base.badge>
