@php
    $sizes = ['xsmall', 'small', 'medium', 'large', 'xlarge', 'xxlarge'];
    $avatar = '/images/user/user-01.jpg';
@endphp

<x-layouts.admin title="Avatars">
    <x-shared.page-breadcrumb pageTitle="Avatars" />

    <div class="space-y-5 sm:space-y-6">
        <x-shared.component-card title="Default Avatar">
            <div class="flex flex-col items-center justify-center gap-5 sm:flex-row">
                @foreach ($sizes as $size)
                    <x-base.avatar :src="$avatar" :size="$size" />
                @endforeach
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Avatar with online indicator">
            <div class="flex flex-col items-center justify-center gap-5 sm:flex-row">
                @foreach ($sizes as $size)
                    <x-base.avatar :src="$avatar" status="online" :size="$size" />
                @endforeach
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Avatar with Offline indicator">
            <div class="flex flex-col items-center justify-center gap-5 sm:flex-row">
                @foreach ($sizes as $size)
                    <x-base.avatar :src="$avatar" status="offline" :size="$size" />
                @endforeach
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Avatar with busy indicator">
            <div class="flex flex-col items-center justify-center gap-5 sm:flex-row">
                @foreach ($sizes as $size)
                    <x-base.avatar :src="$avatar" status="busy" :size="$size" />
                @endforeach
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
