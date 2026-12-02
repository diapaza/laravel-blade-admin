<x-layouts.admin title="PDF Viewer">
    <x-shared.page-breadcrumb pageTitle="PDF Viewer" />

    <x-shared.component-card
        title="Interactive PDF Document Viewer"
        desc="Browse pages, zoom, rotate, download, or preview any local PDF file."
    >
        <x-slot:header>
            <div class="flex flex-wrap items-center gap-2">
                <x-base.badge color="primary" size="sm">Sample.pdf</x-base.badge>
            </div>
        </x-slot:header>

        <div
            x-data="{
                url: '/pdfjs/web/viewer.html',
                fileName: 'Sample.pdf',
                open(event) {
                    const file = event.target.files && event.target.files[0];
                    if (!file) return;
                    this.fileName = file.name;
                    this.url = URL.createObjectURL(file);
                },
                reset(event) {
                    this.fileName = 'Sample.pdf';
                    this.url = '/pdfjs/web/viewer.html';
                    event.target.value = '';
                },
            }"
            class="space-y-4"
        >
            <div class="max-w-md">
                <x-base.label for="pdf-upload-input">Open a local PDF file</x-base.label>
                <x-base.file-input id="pdf-upload-input" accept="application/pdf" x-on:change="open($event)" />
            </div>

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-gray-100 dark:border-gray-800 dark:bg-gray-900">
                <iframe :src="url" class="w-full border-0" style="height: 680px" title="PDF Viewer"></iframe>
            </div>
        </div>
    </x-shared.component-card>
</x-layouts.admin>
