<x-layouts.admin title="Timeline">
    <x-shared.page-breadcrumb pageTitle="Timeline" />

    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Basic -->
            <x-shared.component-card title="Basic">
                <div class="space-y-0">
                    @foreach ([
                        ['time' => 'Nov 27, 2026 · 09:15 AM', 'title' => 'Order Placed', 'desc' => 'Order #ORD-8941 was received and payment was authorized.', 'color' => 'bg-brand-500'],
                        ['time' => 'Nov 27, 2026 · 11:40 AM', 'title' => 'Processing in Warehouse', 'desc' => 'Items picked, verified, and packed for shipment.', 'color' => 'bg-blue-light-500'],
                        ['time' => 'Nov 27, 2026 · 03:20 PM', 'title' => 'Out for Delivery', 'desc' => 'Package handed over to courier partner.', 'color' => 'bg-warning-500'],
                        ['time' => 'Nov 27, 2026 · 06:05 PM', 'title' => 'Delivered', 'desc' => 'Signed and received at front desk.', 'color' => 'bg-success-500'],
                    ] as $item)
                        <div class="relative flex gap-4 pb-8 last:pb-0">
                            <div class="relative flex flex-col items-center">
                                <span class="mt-1 h-3 w-3 shrink-0 rounded-full {{ $item['color'] }}"></span>
                                @if (! $loop->last)
                                    <span class="mt-1 w-px flex-1 bg-gray-200 dark:bg-gray-800"></span>
                                @endif
                            </div>
                            <div class="-mt-0.5">
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $item['time'] }}</p>
                                <h4 class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $item['title'] }}</h4>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-shared.component-card>

            <!-- Opposite content -->
            <x-shared.component-card title="Opposite Content & Ring Markers">
                <div class="space-y-0">
                    @foreach ([
                        ['time' => '09:00 AM', 'title' => 'Design Kickoff', 'desc' => 'Reviewed component architecture and Tailwind v4 tokens.', 'color' => 'border-brand-500'],
                        ['time' => '11:30 AM', 'title' => 'API Integration', 'desc' => 'Connected Livewire endpoints with Alpine stores.', 'color' => 'border-blue-light-500'],
                        ['time' => '02:15 PM', 'title' => 'QA & Accessibility Audit', 'desc' => 'Verified keyboard navigation, contrast, and dark mode.', 'color' => 'border-warning-500'],
                        ['time' => '05:00 PM', 'title' => 'Production Release', 'desc' => 'Deployed v2.5.0 with zero downtime.', 'color' => 'border-success-500'],
                    ] as $item)
                        <div class="flex gap-4 pb-8 last:pb-0">
                            <div class="w-20 shrink-0 pt-0.5 text-right text-xs text-gray-500 dark:text-gray-400">{{ $item['time'] }}</div>
                            <div class="relative flex flex-col items-center">
                                <span class="h-4 w-4 shrink-0 rounded-full border-2 bg-white dark:bg-gray-900 {{ $item['color'] }}"></span>
                                @if (! $loop->last)
                                    <span class="mt-1 w-px flex-1 bg-gray-200 dark:bg-gray-800"></span>
                                @endif
                            </div>
                            <div class="-mt-0.5">
                                <h4 class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $item['title'] }}</h4>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-shared.component-card>
        </div>

        <!-- Horizontal roadmap -->
        <x-shared.component-card title="Horizontal Roadmap">
            <div class="relative flex flex-col gap-6 sm:flex-row sm:justify-between">
                <div class="absolute left-0 right-0 top-6 hidden h-px bg-gray-200 dark:bg-gray-800 sm:block"></div>

                @foreach ([
                    ['icon' => 'check', 'quarter' => 'Q1 2026', 'title' => 'Discovery', 'desc' => 'User research & specs', 'tone' => 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400'],
                    ['icon' => 'settings', 'quarter' => 'Q2 2026', 'title' => 'Prototype', 'desc' => 'Interactive UI kit', 'tone' => 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'],
                    ['icon' => 'send', 'quarter' => 'Q3 2026', 'title' => 'Beta Rollout', 'desc' => 'Early adopter feedback', 'tone' => 'bg-blue-light-50 text-blue-light-500 dark:bg-blue-light-500/15 dark:text-blue-light-500'],
                    ['icon' => 'flag', 'quarter' => 'Q4 2026', 'title' => 'GA Launch', 'desc' => 'Global availability', 'tone' => 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-400'],
                ] as $step)
                    <div class="relative flex flex-1 flex-col items-center text-center">
                        <span class="relative z-1 flex h-12 w-12 items-center justify-center rounded-full {{ $step['tone'] }}">
                            <x-dynamic-component :component="'lucide-' . $step['icon']" class="h-5 w-5" />
                        </span>
                        <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">{{ $step['quarter'] }}</p>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ $step['title'] }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </x-shared.component-card>

        <!-- Rich event cards -->
        <x-shared.component-card title="Rich Event Cards & Styled Markers" desc="Timeline con marcadores de icono, badges de estado y acciones contextuales.">
            <div class="space-y-4">
                @foreach ([
                    ['time' => 'Nov 25, 2026 · 10:30 AM', 'title' => 'Order Confirmed', 'desc' => 'Payment of $2,399.00 confirmed via Stripe for MacBook Pro 13".', 'status' => 'Confirmed', 'color' => 'success', 'icon' => 'check'],
                    ['time' => 'Nov 26, 2026 · 02:10 PM', 'title' => 'Shipped', 'desc' => 'Package dispatched from Zona B · Rack 01 with tracking #TA-99120.', 'status' => 'In transit', 'color' => 'info', 'icon' => 'truck'],
                ] as $event)
                    <div class="flex items-start gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                            <x-dynamic-component :component="'lucide-' . $event['icon']" class="h-4 w-4" />
                        </span>
                        <div class="min-w-0 flex-1 rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $event['time'] }}</p>
                                <x-base.badge :color="$event['color']" size="sm">{{ $event['status'] }}</x-base.badge>
                            </div>
                            <h4 class="mt-1 text-sm font-semibold text-gray-800 dark:text-white/90">{{ $event['title'] }}</h4>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $event['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
