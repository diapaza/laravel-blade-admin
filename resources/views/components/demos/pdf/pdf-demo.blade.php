<x-shared.component-card
    title="Interactive PDF Document Viewer"
    desc="Browse pages, zoom, rotate, download, or preview any local PDF file."
>
    <x-slot:header>
        <div class="flex flex-wrap items-center gap-2">
            <x-base.badge color="primary" size="sm">Sample.pdf</x-base.badge>
        </div>
    </x-slot:header>

    <x-base.pdf-viewer />
</x-shared.component-card>
