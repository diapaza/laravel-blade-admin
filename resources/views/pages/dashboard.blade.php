@php
    $monthlySalesOptions = [
        'chart' => ['type' => 'bar', 'height' => 195, 'toolbar' => ['show' => false]],
        'plotOptions' => ['bar' => ['borderRadius' => 5, 'borderRadiusApplication' => 'end', 'columnWidth' => '39%']],
        'colors' => ['#465fff'],
        'dataLabels' => ['enabled' => false],
        'series' => [
            ['name' => 'Sales', 'data' => [168, 385, 201, 298, 187, 195, 291, 110, 215, 390, 280, 112]],
        ],
        'xaxis' => ['categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']],
    ];

    $monthlyTargetOptions = [
        'chart' => ['type' => 'radialBar', 'height' => 270, 'sparkline' => ['enabled' => true]],
        'colors' => ['#465fff'],
        'plotOptions' => [
            'radialBar' => [
                'startAngle' => -85,
                'endAngle' => 85,
                'hollow' => ['size' => '76%'],
                'track' => ['background' => '#E4E7EC', 'strokeWidth' => '100%', 'margin' => 5],
                'dataLabels' => [
                    'name' => ['show' => false],
                    'value' => ['fontSize' => '32px', 'fontWeight' => '700', 'offsetY' => -28],
                ],
            ],
        ],
        'fill' => ['type' => 'solid', 'colors' => ['#465fff']],
        'stroke' => ['lineCap' => 'round'],
        'series' => [75.55],
        'labels' => ['Progress'],
    ];

    $revenueOptions = [
        'chart' => ['type' => 'area', 'height' => 290, 'toolbar' => ['show' => false]],
        'colors' => ['#465fff', '#9cb9ff'],
        'stroke' => ['curve' => 'smooth', 'width' => 2],
        'dataLabels' => ['enabled' => false],
        'fill' => ['type' => 'gradient', 'gradient' => ['opacityFrom' => 0.35, 'opacityTo' => 0.02]],
        'series' => [
            ['name' => 'Sales', 'data' => [180, 190, 170, 160, 175, 165, 170, 205, 230, 210, 240, 235]],
            ['name' => 'Revenue', 'data' => [40, 30, 50, 40, 55, 40, 70, 100, 110, 120, 150, 140]],
        ],
        'xaxis' => ['categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']],
    ];
@endphp

<x-layouts.admin title="Ecommerce Dashboard">
    <div class="grid grid-cols-12 gap-4 md:gap-6">
        <!-- Left 7 cols: Metrics + Monthly Sales -->
        <div class="col-span-12 space-y-6 xl:col-span-7">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6">
                <x-shared.stat-card label="Customers" value="3,782" trend="+11.01%" :trendUp="true" icon="users" />
                <x-shared.stat-card label="Orders" value="5,359" trend="-9.05%" :trendUp="false" icon="package" />
            </div>

            <x-shared.component-card title="Monthly Sales" desc="Sales volume across the last 12 months">
                <div x-data="apexChart(@js($monthlySalesOptions))" class="min-h-[195px]">
                    <div x-ref="canvas"></div>
                </div>
            </x-shared.component-card>
        </div>

        <!-- Right 5 cols: Monthly Target -->
        <div class="col-span-12 xl:col-span-5">
            <div class="flex h-full flex-col justify-between rounded-2xl border border-gray-200 bg-gray-100 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="rounded-2xl bg-white px-5 pb-8 pt-5 shadow-default dark:bg-gray-900 sm:px-6 sm:pt-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Monthly Target</h3>
                            <p class="mt-1 text-theme-sm text-gray-500 dark:text-gray-400">Target you’ve set for each month</p>
                        </div>
                        <x-base.badge color="success">+10%</x-base.badge>
                    </div>

                    <div class="relative mt-4">
                        <div x-data="apexChart(@js($monthlyTargetOptions))" class="min-h-[220px]">
                            <div x-ref="canvas"></div>
                        </div>
                    </div>

                    <p class="mx-auto mt-2 max-w-[360px] text-center text-sm text-gray-500 dark:text-gray-400">
                        You earn <span class="font-semibold text-gray-800 dark:text-white">$3,287</span> today, it's higher than last month. Keep up your good work!
                    </p>
                </div>

                <div class="flex items-center justify-center gap-6 px-6 py-4 sm:gap-8">
                    <div class="text-center">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Target</p>
                        <p class="mt-1 flex items-center justify-center gap-1 text-base font-semibold text-gray-800 dark:text-white/90">
                            $20K <x-lucide-arrow-down class="h-3.5 w-3.5 text-error-500" />
                        </p>
                    </div>
                    <x-base.vertical-divider height="h-8" />
                    <div class="text-center">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Revenue</p>
                        <p class="mt-1 flex items-center justify-center gap-1 text-base font-semibold text-gray-800 dark:text-white/90">
                            $20K <x-lucide-arrow-up class="h-3.5 w-3.5 text-success-500" />
                        </p>
                    </div>
                    <x-base.vertical-divider height="h-8" />
                    <div class="text-center">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Today</p>
                        <p class="mt-1 flex items-center justify-center gap-1 text-base font-semibold text-gray-800 dark:text-white/90">
                            $20K <x-lucide-arrow-up class="h-3.5 w-3.5 text-success-500" />
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Chart -->
        <div class="col-span-12">
            <x-base.card>
                <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Statistics</h3>
                        <p class="mt-1 text-theme-sm text-gray-500 dark:text-gray-400">Target you’ve set for each month</p>
                    </div>
                    <x-base.segmented-control
                        size="sm"
                        :options="[
                            ['value' => 'monthly', 'label' => 'Monthly'],
                            ['value' => 'quarterly', 'label' => 'Quarterly'],
                            ['value' => 'annually', 'label' => 'Annually'],
                        ]"
                    />
                </div>
                <div x-data="apexChart(@js($revenueOptions))" class="min-h-[290px]">
                    <div x-ref="canvas"></div>
                </div>
            </x-base.card>
        </div>

        <!-- Recent Orders -->
        <div class="col-span-12">
            <x-shared.component-card title="Recent Orders" desc="Livewire-powered interactive table with search, sort & pagination">
                <livewire:tables.data-table-demo />
            </x-shared.component-card>
        </div>
    </div>
</x-layouts.admin>
