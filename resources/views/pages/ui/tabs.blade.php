<x-layouts.admin title="Tabs">
    <x-shared.page-breadcrumb pageTitle="Tabs" />

    <div class="space-y-6">
        <x-shared.component-card title="Underline Tabs" desc="Pestañas clásicas con borde inferior activo">
            <div x-data="{ tab: 'overview' }" class="space-y-4">
                <div class="flex flex-wrap gap-1 border-b border-gray-200 dark:border-gray-800">
                    @foreach(['overview' => 'Overview', 'analytics' => 'Analytics', 'billing' => 'Billing', 'security' => 'Security'] as $key => $label)
                        <button
                            type="button"
                            @click="tab = '{{ $key }}'"
                            class="border-b-2 px-4 py-2.5 text-sm font-medium transition-colors"
                            :class="tab === '{{ $key }}'
                                ? 'border-brand-500 text-brand-600 dark:text-brand-400'
                                : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <div class="rounded-xl bg-gray-50 p-5 text-sm text-gray-600 dark:bg-gray-900/50 dark:text-gray-300">
                    <div x-show="tab === 'overview'">Overview panel: High-level summary of your workspace health and active deployments.</div>
                    <div x-show="tab === 'analytics'" x-cloak>Analytics panel: Real-time request throughput, P95 latency, and error rates.</div>
                    <div x-show="tab === 'billing'" x-cloak>Billing panel: Current plan, usage invoices, and payment methods.</div>
                    <div x-show="tab === 'security'" x-cloak>Security panel: SSO providers, audit logs, and active API tokens.</div>
                </div>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Pill Tabs with Badges" desc="Variante estilo cápsula con contadores integrados">
            <div x-data="{ tab: 'inbox' }" class="space-y-4">
                <div class="inline-flex flex-wrap gap-1.5 rounded-xl bg-gray-100 p-1.5 dark:bg-gray-800">
                    @foreach([
                        ['id' => 'inbox', 'label' => 'Inbox', 'count' => 12],
                        ['id' => 'starred', 'label' => 'Starred', 'count' => 4],
                        ['id' => 'archived', 'label' => 'Archived', 'count' => null],
                    ] as $t)
                        <button
                            type="button"
                            @click="tab = '{{ $t['id'] }}'"
                            class="inline-flex items-center gap-2 rounded-lg px-3.5 py-2 text-xs font-medium transition-all"
                            :class="tab === '{{ $t['id'] }}'
                                ? 'bg-white text-gray-900 shadow-theme-xs dark:bg-gray-900 dark:text-white'
                                : 'text-gray-500 hover:text-gray-700 dark:text-gray-400'"
                        >
                            <span>{{ $t['label'] }}</span>
                            @if ($t['count'])
                                <span class="rounded-full bg-brand-50 px-1.5 py-0.5 text-[10px] font-semibold text-brand-600 dark:bg-brand-500/20 dark:text-brand-300">{{ $t['count'] }}</span>
                            @endif
                        </button>
                    @endforeach
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Active pill view: <span class="font-semibold capitalize text-gray-800 dark:text-white" x-text="tab"></span>
                </p>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
