<x-layouts.admin title="Avatars">
    <x-shared.page-breadcrumb pageTitle="Avatars" />

    <div class="space-y-6">
        <x-shared.component-card title="Avatar Sizes & Status Indicators">
            <div class="flex flex-wrap items-end gap-4">
                <x-base.avatar src="/images/user/user-01.jpg" size="xs" status="online" />
                <x-base.avatar src="/images/user/user-02.jpg" size="sm" status="online" />
                <x-base.avatar src="/images/user/user-03.jpg" size="md" status="busy" />
                <x-base.avatar src="/images/user/user-04.jpg" size="lg" status="offline" />
                <x-base.avatar src="/images/user/user-05.jpg" size="xl" status="online" />
                <x-base.avatar initials="EV" size="lg" />
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Avatar Group">
            <x-base.avatar-group :items="[
                ['src' => '/images/user/user-01.jpg', 'alt' => 'User 1'],
                ['src' => '/images/user/user-02.jpg', 'alt' => 'User 2'],
                ['src' => '/images/user/user-03.jpg', 'alt' => 'User 3'],
                ['src' => '/images/user/user-04.jpg', 'alt' => 'User 4'],
                ['src' => '/images/user/user-05.jpg', 'alt' => 'User 5'],
            ]" :max="4" />
        </x-shared.component-card>
    </div>
</x-layouts.admin>
