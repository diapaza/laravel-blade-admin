@php
    $colors = ['primary', 'success', 'error', 'warning', 'info', 'light', 'dark'];
@endphp

<x-layouts.admin title="Badges">
    <x-shared.page-breadcrumb pageTitle="Badge" />

    <div class="space-y-5 sm:space-y-6">
        <x-shared.component-card title="With Light Background">
            <div class="flex flex-wrap gap-4 sm:items-center sm:justify-center">
                @foreach ($colors as $color)
                    <x-base.badge :color="$color">{{ $color }}</x-base.badge>
                @endforeach
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="With Solid Background">
            <div class="flex flex-wrap gap-4 sm:items-center sm:justify-center">
                @foreach ($colors as $color)
                    <x-base.badge :color="$color" variant="solid">{{ $color }}</x-base.badge>
                @endforeach
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Light Background with Left Icon">
            <div class="flex flex-wrap gap-4 sm:items-center sm:justify-center">
                @foreach ($colors as $color)
                    <x-base.badge :color="$color">
                        <x-lucide-plus class="h-3.5 w-3.5" /> {{ $color }}
                    </x-base.badge>
                @endforeach
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Solid Background with Left Icon">
            <div class="flex flex-wrap gap-4 sm:items-center sm:justify-center">
                @foreach ($colors as $color)
                    <x-base.badge :color="$color" variant="solid">
                        <x-lucide-plus class="h-3.5 w-3.5" /> {{ $color }}
                    </x-base.badge>
                @endforeach
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Light Background with Right Icon">
            <div class="flex flex-wrap gap-4 sm:items-center sm:justify-center">
                @foreach ($colors as $color)
                    <x-base.badge :color="$color">
                        {{ $color }} <x-lucide-plus class="h-3.5 w-3.5" />
                    </x-base.badge>
                @endforeach
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Solid Background with Right Icon">
            <div class="flex flex-wrap gap-4 sm:items-center sm:justify-center">
                @foreach ($colors as $color)
                    <x-base.badge :color="$color" variant="solid">
                        {{ $color }} <x-lucide-plus class="h-3.5 w-3.5" />
                    </x-base.badge>
                @endforeach
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
