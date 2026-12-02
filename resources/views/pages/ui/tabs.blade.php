<x-layouts.admin title="Tabs">
    <x-shared.page-breadcrumb pageTitle="Tabs" />

    <x-shared.component-card title="Interactive Tabs" desc="Underline & pill tabs powered by Alpine">
        <div x-data="{ tab: 'overview' }" class="space-y-4">
            <div class="flex gap-1 border-b border-gray-200 dark:border-gray-800">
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
</x-layouts.admin>
