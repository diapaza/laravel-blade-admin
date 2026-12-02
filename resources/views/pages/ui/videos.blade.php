<x-layouts.admin title="Videos">
    <x-shared.page-breadcrumb pageTitle="Videos" />

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <x-shared.component-card title="Video Ratio 16:9">
            <x-shared.youtube-embed videoId="dQw4w9WgXcQ" aspectRatio="16:9" />
        </x-shared.component-card>

        <x-shared.component-card title="Video Ratio 4:3">
            <x-shared.youtube-embed videoId="dQw4w9WgXcQ" aspectRatio="4:3" />
        </x-shared.component-card>

        <x-shared.component-card title="Video Ratio 21:9">
            <x-shared.youtube-embed videoId="dQw4w9WgXcQ" aspectRatio="21:9" />
        </x-shared.component-card>

        <x-shared.component-card title="Video Ratio 1:1">
            <x-shared.youtube-embed videoId="dQw4w9WgXcQ" aspectRatio="1:1" />
        </x-shared.component-card>
    </div>
</x-layouts.admin>
