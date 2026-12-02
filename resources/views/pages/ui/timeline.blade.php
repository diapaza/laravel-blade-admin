@php
    $milestones = [
        ['time' => 'Today, 10:24 AM', 'title' => 'Production Release v2.4.0', 'desc' => 'Deployed Blade + Livewire migration across all regional edge nodes.', 'color' => 'bg-success-500'],
        ['time' => 'Yesterday, 4:15 PM', 'title' => 'Design System Audit Passed', 'desc' => 'Verified all 32 Base components in light and dark themes.', 'color' => 'bg-brand-500'],
        ['time' => 'Nov 28, 2:00 PM', 'title' => 'Database Schema Optimized', 'desc' => 'Added composite indexes reducing query latency by 42%.', 'color' => 'bg-warning-500'],
    ];
@endphp

<x-layouts.admin title="Timeline">
    <x-shared.page-breadcrumb pageTitle="Timeline" />

    <x-shared.component-card title="Activity Timeline" desc="Chronological audit and release events">
        <ol class="relative ml-3 space-y-6 border-l border-gray-200 dark:border-gray-800">
            @foreach($milestones as $item)
                <li class="ml-6">
                    <span class="absolute -left-2 flex h-4 w-4 items-center justify-center rounded-full ring-4 ring-white dark:ring-gray-900 {{ $item['color'] }}"></span>
                    <time class="text-xs font-medium text-gray-400">{{ $item['time'] }}</time>
                    <h4 class="mt-0.5 text-sm font-semibold text-gray-900 dark:text-white">{{ $item['title'] }}</h4>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $item['desc'] }}</p>
                </li>
            @endforeach
        </ol>
    </x-shared.component-card>
</x-layouts.admin>
