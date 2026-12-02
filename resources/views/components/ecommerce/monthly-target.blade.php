@php
    $menuItems = [
        ['label' => 'View More'],
        ['label' => 'Delete'],
    ];

    $options = [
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
                    'value' => ['fontSize' => '36px', 'fontWeight' => '600', 'offsetY' => 60, 'color' => '#1D2939'],
                ],
            ],
        ],
        'fill' => ['type' => 'solid', 'colors' => ['#465FFF']],
        'stroke' => ['lineCap' => 'round'],
        'series' => [75.55],
        'labels' => ['Progress'],
    ];
@endphp

<div class="rounded-2xl border border-gray-200 bg-gray-100 dark:border-gray-800 dark:bg-white/[0.03]">
    <div class="rounded-2xl bg-white px-5 pb-11 pt-5 shadow-default dark:bg-gray-900 sm:px-6 sm:pt-6">
        <div class="flex justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Monthly Target</h3>
                <p class="mt-1 text-theme-sm text-gray-500 dark:text-gray-400">
                    Target you've set for each month
                </p>
            </div>
            <x-shared.dropdown-menu :items="$menuItems" />
        </div>

        <div class="relative max-h-[195px]">
            <div id="chartTwo" class="h-full">
                <div class="mx-auto w-full max-w-[330px]">
                    <x-base.chart :options="$options" :height="330" />
                </div>
            </div>
            <x-base.badge color="success" size="sm" class="absolute left-1/2 top-[85%] -translate-x-1/2 -translate-y-[85%] px-3 py-1">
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
                $20K <x-lucide-arrow-up class="h-4 w-4 text-error-600 dark:text-error-500" />
            </p>
        </div>

        <x-base.vertical-divider height="h-8" />

        <div>
            <p class="mb-1 text-center text-theme-xs text-gray-500 dark:text-gray-400 sm:text-sm">Revenue</p>
            <p class="flex items-center justify-center gap-1 text-base font-semibold text-gray-800 dark:text-white/90 sm:text-lg">
                $20K <x-lucide-arrow-down class="h-4 w-4 text-success-600 dark:text-success-500" />
            </p>
        </div>

        <x-base.vertical-divider height="h-8" />

        <div>
            <p class="mb-1 text-center text-theme-xs text-gray-500 dark:text-gray-400 sm:text-sm">Today</p>
            <p class="flex items-center justify-center gap-1 text-base font-semibold text-gray-800 dark:text-white/90 sm:text-lg">
                $20K <x-lucide-arrow-down class="h-4 w-4 text-success-600 dark:text-success-500" />
            </p>
        </div>
    </div>
</div>
