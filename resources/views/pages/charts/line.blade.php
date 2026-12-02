@php
    $lineOptions = [
        'chart' => ['type' => 'line', 'height' => 340, 'toolbar' => ['show' => false]],
        'colors' => ['#465fff', '#12b76a'],
        'stroke' => ['curve' => 'smooth', 'width' => 3],
        'series' => [
            ['name' => 'Active Users', 'data' => [310, 420, 390, 520, 610, 580, 720, 810, 790, 910, 980, 1120]],
            ['name' => 'New Signups', 'data' => [120, 150, 140, 210, 260, 240, 310, 340, 330, 405, 450, 490]],
        ],
        'xaxis' => ['categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']],
    ];
@endphp

<x-layouts.admin title="Line Chart">
    <x-shared.page-breadcrumb pageTitle="Line Chart" />

    <x-shared.component-card title="Growth Trajectory" desc="Lazy-loaded ApexCharts line series synced with dark mode">
        <div x-data="apexChart(@js($lineOptions))" class="min-h-[340px]">
            <div x-ref="canvas"></div>
        </div>
    </x-shared.component-card>
</x-layouts.admin>
