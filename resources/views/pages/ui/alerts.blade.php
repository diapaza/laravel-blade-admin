<x-layouts.admin title="Alerts">
    <x-shared.page-breadcrumb pageTitle="Alerts" />

    <div class="space-y-6">
        <x-shared.component-card title="Semantic Alerts" desc="Success, Info, Warning & Error alert variants">
            <div class="space-y-4">
                <x-base.alert variant="success" title="Success Message" message="Your changes have been saved and propagated across all nodes." />
                <x-base.alert variant="info" title="Information" message="A new system update will be installed tonight at 02:00 UTC." />
                <x-base.alert variant="warning" title="Warning Attention" message="Your API rate limit has reached 85% of the monthly quota." />
                <x-base.alert variant="error" title="Error Message" message="Unable to connect to the billing webhook. Please check credentials." />
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
