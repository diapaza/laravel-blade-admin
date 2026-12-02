@props([
    'src' => '/pdfjs/web/viewer.html',
    'file' => 'sample.pdf',
    'height' => '680px',
    'fileName' => 'Sample.pdf',
])

<div
    x-data="{
        viewer: @js($src),
        url: @js($src) + '?file=' + encodeURIComponent(@js($file)),
        name: @js($fileName),
        objectUrl: null,
        open(event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;
            if (this.objectUrl) URL.revokeObjectURL(this.objectUrl);
            this.name = file.name;
            this.objectUrl = URL.createObjectURL(file);
            this.url = this.viewer + '?file=' + encodeURIComponent(this.objectUrl);
        },
    }"
    class="space-y-4"
>
    <div class="max-w-md">
        <x-base.label for="pdf-upload-input">Open a local PDF file</x-base.label>
        <x-base.file-input id="pdf-upload-input" accept="application/pdf" x-on:change="open($event)" />
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-gray-100 dark:border-gray-800 dark:bg-gray-900">
        <iframe :src="url" class="w-full border-0" style="height: {{ $height }}" title="PDF Viewer"></iframe>
    </div>
</div>
