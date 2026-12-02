<x-layouts.admin title="Alerts">
    <x-shared.page-breadcrumb pageTitle="Alerts" />

    <div class="space-y-6">
        <x-shared.component-card title="Success Alert">
            <div class="space-y-4">
                <x-base.alert variant="success" title="Success Message" message="Be cautious when performing this action." />
                <x-base.alert variant="success" title="Deployment Complete" message="Production build v2.4.0 is live across all nodes." :showLink="true" linkHref="{{ route('dashboard') }}" linkText="View dashboard" />
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Warning Alert">
            <div class="space-y-4">
                <x-base.alert variant="warning" title="Warning Message" message="Your API rate limit has reached 85% of the monthly quota." />
                <x-base.alert variant="warning" title="Storage Almost Full" message="Upgrade your workspace plan to prevent ingestion pauses." :showLink="true" linkHref="{{ route('configuration') }}" linkText="Manage plan" />
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Error Alert">
            <div class="space-y-4">
                <x-base.alert variant="error" title="Error Message" message="Unable to connect to the billing webhook. Please check credentials." />
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Info Alert">
            <div class="space-y-4">
                <x-base.alert variant="info" title="Info Message" message="A new system update will be installed tonight at 02:00 UTC." />
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
