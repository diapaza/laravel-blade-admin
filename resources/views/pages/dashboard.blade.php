@php
    $monthlySalesOptions = [
        'chart' => ['type' => 'bar', 'height' => 240, 'toolbar' => ['show' => false]],
        'plotOptions' => ['bar' => ['borderRadius' => 6, 'columnWidth' => '42%']],
        'colors' => ['#465fff'],
        'dataLabels' => ['enabled' => false],
        'series' => [
            ['name' => 'Sales', 'data' => [168, 385, 201, 298, 187, 195, 291, 110, 215, 390, 280, 112]],
        ],
        'xaxis' => ['categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']],
    ];

    $revenueOptions = [
        'chart' => ['type' => 'area', 'height' => 280, 'toolbar' => ['show' => false]],
        'colors' => ['#465fff', '#9cb9ff'],
        'stroke' => ['curve' => 'smooth', 'width' => 2],
        'dataLabels' => ['enabled' => false],
        'fill' => ['type' => 'gradient', 'gradient' => ['opacityFrom' => 0.35, 'opacityTo' => 0.02]],
        'series' => [
            ['name' => 'Revenue', 'data' => [180, 190, 170, 160, 175, 165, 170, 205, 230, 210, 240, 235]],
            ['name' => 'Profit', 'data' => [40, 30, 50, 40, 55, 40, 70, 100, 110, 120, 150, 140]],
        ],
        'xaxis' => ['categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']],
    ];
@endphp

<x-layouts.admin title="Ecommerce Dashboard">
    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-shared.stat-card label="Customers" value="3,782" trend="+11.01%" :trendUp="true" icon="users" />
            <x-shared.stat-card label="Orders" value="5,359" trend="-9.05%" :trendUp="false" icon="package" />
            <x-shared.stat-card label="Monthly Revenue" value="$84,210" trend="+18.4%" :trendUp="true" icon="dollar-sign" />
            <x-shared.stat-card label="Conversion Rate" value="4.28%" trend="+2.1%" :trendUp="true" icon="trending-up" />
        </div>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
            <div class="xl:col-span-5">
                <x-shared.component-card title="Monthly Sales" desc="Performance overview across the last 12 months">
                    <div x-data="apexChart(@js($monthlySalesOptions))" class="min-h-[240px]">
                        <div x-ref="canvas"></div>
                    </div>
                </x-shared.component-card>
            </div>
            <div class="xl:col-span-7">
                <x-shared.component-card title="Statistics" desc="Revenue vs Profit trajectory">
                    <div x-data="apexChart(@js($revenueOptions))" class="min-h-[280px]">
                        <div x-ref="canvas"></div>
                    </div>
                </x-shared.component-card>
            </div>
        </div>

        <x-shared.component-card title="Recent Orders" desc="Livewire-powered interactive table with search, sort & pagination">
            <livewire:tables.data-table-demo />
        </x-shared.component-card>
    </div>
</x-layouts.admin>
