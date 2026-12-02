@php
    $monthlySalesOptions = [
        'chart' => ['type' => 'bar', 'height' => 180, 'toolbar' => ['show' => false]],
        'colors' => ['#465fff'],
        'plotOptions' => ['bar' => ['horizontal' => false, 'columnWidth' => '39%', 'borderRadius' => 5, 'borderRadiusApplication' => 'end']],
        'dataLabels' => ['enabled' => false],
        'stroke' => ['show' => true, 'width' => 4, 'colors' => ['transparent']],
        'series' => [
            ['name' => 'Sales', 'data' => [168, 385, 201, 298, 187, 195, 291, 110, 215, 390, 280, 112]],
        ],
        'xaxis' => [
            'categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'axisBorder' => ['show' => false],
            'axisTicks' => ['show' => false],
        ],
        'legend' => ['show' => false],
        'grid' => ['yaxis' => ['lines' => ['show' => true]]],
        'fill' => ['opacity' => 1],
    ];

    $monthlyTargetOptions = [
        'chart' => ['type' => 'radialBar', 'height' => 330, 'sparkline' => ['enabled' => true]],
        'colors' => ['#465FFF'],
        'plotOptions' => [
            'radialBar' => [
                'startAngle' => -90,
                'endAngle' => 90,
                'hollow' => ['size' => '80%'],
                'track' => ['background' => '#E4E7EC', 'strokeWidth' => '100%', 'margin' => 5],
                'dataLabels' => [
                    'name' => ['show' => false],
                    'value' => [
                        'fontSize' => '36px',
                        'fontWeight' => '600',
                        'offsetY' => 60,
                        'color' => '#1D2939',
                    ],
                ],
            ],
        ],
        'fill' => ['type' => 'solid', 'colors' => ['#465FFF']],
        'stroke' => ['lineCap' => 'round'],
        'series' => [75.55],
        'labels' => ['Progress'],
    ];

    $revenueOptions = [
        'chart' => ['type' => 'area', 'height' => 310, 'toolbar' => ['show' => false]],
        'colors' => ['#465FFF', '#9CB9FF'],
        'fill' => [
            'type' => 'gradient',
            'gradient' => ['opacityFrom' => 0.55, 'opacityTo' => 0],
        ],
        'stroke' => ['curve' => 'straight', 'width' => [2, 2]],
        'markers' => ['size' => 0],
        'grid' => [
            'xaxis' => ['lines' => ['show' => false]],
            'yaxis' => ['lines' => ['show' => true]],
        ],
        'dataLabels' => ['enabled' => false],
        'legend' => ['show' => false],
        'series' => [
            ['name' => 'Sales', 'data' => [180, 190, 170, 160, 175, 165, 170, 205, 230, 210, 240, 235]],
            ['name' => 'Revenue', 'data' => [40, 30, 50, 40, 55, 40, 70, 100, 110, 120, 150, 140]],
        ],
        'xaxis' => [
            'type' => 'category',
            'categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'axisBorder' => ['show' => false],
            'axisTicks' => ['show' => false],
            'tooltip' => ['enabled' => false],
        ],
    ];

    $menuItems = [
        ['label' => 'View More'],
        ['label' => 'Delete'],
    ];
@endphp

<x-layouts.admin title="Ecommerce Dashboard">
    <div class="grid grid-cols-12 gap-4 md:gap-6">
        <!-- Left 7 cols: Metrics + Monthly Target -->
        <div class="col-span-12 min-w-0 space-y-6 xl:col-span-7">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6">
                <x-shared.stat-card label="Customers" value="3,782" trend="11.01%" :trendPositive="true" icon="users" />
                <x-shared.stat-card label="Orders" value="5,359" trend="9.05%" :trendPositive="false" icon="package" />
            </div>

            <!-- Monthly Target -->
            <div class="rounded-2xl border border-gray-200 bg-gray-100 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="rounded-2xl bg-white px-5 pb-11 pt-5 shadow-default dark:bg-gray-900 sm:px-6 sm:pt-6">
                    <div class="flex justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Monthly Target</h3>
                            <p class="mt-1 text-theme-sm text-gray-500 dark:text-gray-400">
                                Target you've set for each month
                            </p>
                        </div>
                        <div>
                            <x-shared.dropdown-menu :items="$menuItems" />
                        </div>
                    </div>

                    <div class="relative max-h-[195px]">
                        <div id="chartTwo" class="h-full">
                            <div class="mx-auto w-full max-w-[330px]">
                                <div x-data="apexChart(@js($monthlyTargetOptions))" class="min-h-[330px]">
                                    <div x-ref="canvas"></div>
                                </div>
                            </div>
                        </div>
                        <x-base.badge
                            color="success"
                            size="sm"
                            class="absolute left-1/2 top-[85%] -translate-x-1/2 -translate-y-[85%] px-3 py-1"
                        >
                            +10%
                        </x-base.badge>
                    </div>

                    <p class="mx-auto mt-1.5 w-full max-w-[380px] text-center text-sm text-gray-500 sm:text-base">
                        You earn $3287 today, it's higher than last month. Keep up your good work!
                    </p>
                </div>

                <div class="flex items-center justify-center gap-5 px-6 py-3.5 sm:gap-8 sm:py-5">
                    <div>
                        <p class="mb-1 text-center text-theme-xs text-gray-500 dark:text-gray-400 sm:text-sm">Target</p>
                        <p class="flex items-center justify-center gap-1 text-base font-semibold text-gray-800 dark:text-white/90 sm:text-lg">
                            $20K
                            <x-lucide-arrow-up class="h-4 w-4 text-error-600 dark:text-error-500" />
                        </p>
                    </div>

                    <x-base.vertical-divider height="h-8" />

                    <div>
                        <p class="mb-1 text-center text-theme-xs text-gray-500 dark:text-gray-400 sm:text-sm">Revenue</p>
                        <p class="flex items-center justify-center gap-1 text-base font-semibold text-gray-800 dark:text-white/90 sm:text-lg">
                            $20K
                            <x-lucide-arrow-down class="h-4 w-4 text-success-600 dark:text-success-500" />
                        </p>
                    </div>

                    <x-base.vertical-divider height="h-8" />

                    <div>
                        <p class="mb-1 text-center text-theme-xs text-gray-500 dark:text-gray-400 sm:text-sm">Today</p>
                        <p class="flex items-center justify-center gap-1 text-base font-semibold text-gray-800 dark:text-white/90 sm:text-lg">
                            $20K
                            <x-lucide-arrow-down class="h-4 w-4 text-success-600 dark:text-success-500" />
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right 5 cols: Monthly Sales -->
        <div class="col-span-12 min-w-0 xl:col-span-5">
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white px-5 pt-5 dark:border-gray-800 dark:bg-white/[0.03] sm:px-6 sm:pt-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Monthly Sales</h3>
                    <x-shared.dropdown-menu :items="$menuItems" />
                </div>

                <div class="custom-scrollbar max-w-full overflow-x-auto">
                    <div id="chartOne" class="-ml-5 min-w-[650px] pl-2 xl:min-w-full">
                        <div x-data="apexChart(@js($monthlySalesOptions))" class="min-h-[180px]">
                            <div x-ref="canvas"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Chart -->
        <div class="col-span-12 min-w-0">
            <div class="rounded-2xl border border-gray-200 bg-white px-5 pb-5 pt-5 dark:border-gray-800 dark:bg-white/[0.03] sm:px-6 sm:pt-6">
                <div class="mb-6 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="w-full sm:w-auto">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Statistics</h3>
                        <p class="mt-1 text-theme-sm text-gray-500 dark:text-gray-400">
                            Target you've set for each month
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <x-base.segmented-control
                            :options="[
                                ['value' => 'monthly', 'label' => 'Monthly'],
                                ['value' => 'quarterly', 'label' => 'Quarterly'],
                                ['value' => 'annually', 'label' => 'Annually'],
                            ]"
                        />
                        <x-base.date-range-picker />
                    </div>
                </div>

                <div class="custom-scrollbar max-w-full overflow-x-auto">
                    <div class="-ml-4 min-w-[1000px] pl-2 xl:min-w-full">
                        <div x-data="apexChart(@js($revenueOptions))" class="min-h-[310px]">
                            <div x-ref="canvas"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="col-span-12 min-w-0">
            <x-shared.recent-orders />
        </div>
    </div>
</x-layouts.admin>
