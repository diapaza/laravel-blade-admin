@php
    $milestones = [
        ['time' => 'Today, 10:24 AM', 'title' => 'Production Release v2.4.0', 'desc' => 'Deployed Blade + Livewire migration across all regional edge nodes.', 'color' => 'bg-success-500', 'badge' => 'Released', 'badgeColor' => 'success'],
        ['time' => 'Yesterday, 4:15 PM', 'title' => 'Design System Audit Passed', 'desc' => 'Verified all Base & Shared components in light and dark themes.', 'color' => 'bg-brand-500', 'badge' => 'Verified', 'badgeColor' => 'primary'],
        ['time' => 'Nov 28, 2:00 PM', 'title' => 'Database Schema Optimized', 'desc' => 'Added composite indexes reducing query latency by 42%.', 'color' => 'bg-warning-500', 'badge' => 'Performance', 'badgeColor' => 'warning'],
    ];

    $orderSteps = [
        ['label' => 'Order Placed', 'date' => 'Nov 28 · 09:12', 'done' => true],
        ['label' => 'Payment Verified', 'date' => 'Nov 28 · 09:14', 'done' => true],
        ['label' => 'Shipped via DHL', 'date' => 'Nov 29 · 15:40', 'done' => true],
        ['label' => 'Out for Delivery', 'date' => 'Estimated today', 'done' => false],
    ];
@endphp

<x-layouts.admin title="Timeline">
    <x-shared.page-breadcrumb pageTitle="Timeline" />

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <x-shared.component-card title="Activity Stream Timeline" desc="Registro cronológico de auditoría y despliegues">
            <ol class="relative ml-3 space-y-6 border-l border-gray-200 dark:border-gray-800">
                @foreach($milestones as $item)
                    <li class="ml-6">
                        <span class="absolute -left-2 flex h-4 w-4 items-center justify-center rounded-full ring-4 ring-white dark:ring-gray-900 {{ $item['color'] }}"></span>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <time class="text-xs font-medium text-gray-400">{{ $item['time'] }}</time>
                            <x-base.badge :color="$item['badgeColor']" size="sm">{{ $item['badge'] }}</x-base.badge>
                        </div>
                        <h4 class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">{{ $item['title'] }}</h4>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $item['desc'] }}</p>
                    </li>
                @endforeach
            </ol>
        </x-shared.component-card>

        <x-shared.component-card title="Order Tracking Timeline" desc="Seguimiento paso a paso de estado de pedido #ORD-8492">
            <div class="space-y-5">
                @foreach ($orderSteps as $step)
                    <div class="flex items-start gap-3.5">
                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $step['done'] ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400' : 'bg-gray-100 text-gray-400 dark:bg-gray-800' }}">
                            @if ($step['done'])
                                <x-lucide-check class="h-4 w-4" />
                            @else
                                <x-lucide-clock class="h-4 w-4" />
                            @endif
                        </div>
                        <div>
                            <p class="text-sm font-semibold {{ $step['done'] ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}">{{ $step['label'] }}</p>
                            <p class="text-xs text-gray-400">{{ $step['date'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
