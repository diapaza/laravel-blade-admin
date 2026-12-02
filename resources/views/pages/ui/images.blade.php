@php
    $gallery = [
        ['src' => '/images/grid-image/image-01.png', 'alt' => 'Responsive Cover', 'caption' => 'Workspace Analytics Overview'],
        ['src' => '/images/grid-image/image-02.png', 'alt' => 'Grid Image 02', 'caption' => 'Modern Architecture Layout'],
        ['src' => '/images/grid-image/image-03.png', 'alt' => 'Grid Image 03', 'caption' => 'Design Tokens & Palette'],
        ['src' => '/images/grid-image/image-04.png', 'alt' => 'Grid Image 04', 'caption' => 'Mobile Responsive Preview'],
        ['src' => '/images/grid-image/image-05.png', 'alt' => 'Grid Image 05', 'caption' => 'Enterprise Dashboard UI'],
        ['src' => '/images/grid-image/image-06.png', 'alt' => 'Grid Image 06', 'caption' => 'Dark Mode Surface System'],
    ];
@endphp

<x-layouts.admin title="Images">
    <x-shared.page-breadcrumb pageTitle="Images" />

    <x-base.lightbox :images="$gallery">
        <div class="space-y-6">
            <x-shared.component-card title="Responsive Image" desc="Haz clic sobre cualquier imagen para abrir el visor Lightbox">
                <div class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-800">
                    <img
                        src="/images/grid-image/image-01.png"
                        alt="Responsive Cover"
                        @click="open(0)"
                        class="w-full cursor-zoom-in rounded-xl object-cover transition-transform duration-300 hover:scale-[1.01]"
                    />
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Image in 2 Grid">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <img src="/images/grid-image/image-02.png" alt="Grid 02" @click="open(1)" class="w-full cursor-zoom-in rounded-xl border border-gray-200 object-cover transition hover:opacity-90 dark:border-gray-800" />
                    <img src="/images/grid-image/image-03.png" alt="Grid 03" @click="open(2)" class="w-full cursor-zoom-in rounded-xl border border-gray-200 object-cover transition hover:opacity-90 dark:border-gray-800" />
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Image in 3 Grid">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    <img src="/images/grid-image/image-04.png" alt="Grid 04" @click="open(3)" class="w-full cursor-zoom-in rounded-xl border border-gray-200 object-cover transition hover:opacity-90 dark:border-gray-800" />
                    <img src="/images/grid-image/image-05.png" alt="Grid 05" @click="open(4)" class="w-full cursor-zoom-in rounded-xl border border-gray-200 object-cover transition hover:opacity-90 dark:border-gray-800" />
                    <img src="/images/grid-image/image-06.png" alt="Grid 06" @click="open(5)" class="w-full cursor-zoom-in rounded-xl border border-gray-200 object-cover transition hover:opacity-90 dark:border-gray-800" />
                </div>
            </x-shared.component-card>
        </div>
    </x-base.lightbox>
</x-layouts.admin>
