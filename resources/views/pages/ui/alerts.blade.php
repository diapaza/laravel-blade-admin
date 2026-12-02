<x-layouts.admin title="Alerts">
    <x-shared.page-breadcrumb pageTitle="Alerts" />

    <div class="space-y-5 sm:space-y-6">
        <x-shared.component-card title="Success Alert">
            <x-base.alert variant="success" title="Success Message" message="Be cautious when performing this action." :showLink="true" linkHref="/" linkText="Learn more" />
            <x-base.alert variant="success" title="Success Message" message="Be cautious when performing this action." />
        </x-shared.component-card>

        <x-shared.component-card title="Warning Alert">
            <x-base.alert variant="warning" title="Warning Message" message="Be cautious when performing this action." :showLink="true" linkHref="/" linkText="Learn more" />
            <x-base.alert variant="warning" title="Warning Message" message="Be cautious when performing this action." />
        </x-shared.component-card>

        <x-shared.component-card title="Error Alert">
            <x-base.alert variant="error" title="Error Message" message="Be cautious when performing this action." :showLink="true" linkHref="/" linkText="Learn more" />
            <x-base.alert variant="error" title="Error Message" message="Be cautious when performing this action." />
        </x-shared.component-card>

        <x-shared.component-card title="Info Alert">
            <x-base.alert variant="info" title="Info Message" message="Be cautious when performing this action." :showLink="true" linkHref="/" linkText="Learn more" />
            <x-base.alert variant="info" title="Info Message" message="Be cautious when performing this action." />
        </x-shared.component-card>
    </div>
</x-layouts.admin>
