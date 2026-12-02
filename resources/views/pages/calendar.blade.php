@php
    $events = [
        ['id' => '1', 'title' => 'Product Launch Sync', 'start' => now()->format('Y-m-d'), 'color' => '#465fff'],
        ['id' => '2', 'title' => 'Design System Review', 'start' => now()->addDays(2)->format('Y-m-d'), 'color' => '#12b76a'],
        ['id' => '3', 'title' => 'Sprint Retrospective', 'start' => now()->addDays(5)->format('Y-m-d'), 'color' => '#f79009'],
    ];
@endphp

<x-layouts.admin title="Calendar">
    <x-shared.page-breadcrumb pageTitle="Calendar" />

    <x-shared.component-card title="Schedule & Events" desc="Powered by FullCalendar core + Alpine TypeScript engine">
        <div x-data="fullCalendarWidget(@js($events))">
            <div x-ref="calendar" class="min-h-[540px]"></div>
        </div>
    </x-shared.component-card>
</x-layouts.admin>
