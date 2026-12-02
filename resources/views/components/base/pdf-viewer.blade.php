@props([
    'src' => '/pdfjs/web/compressed.tracemonkey-pldi-09.pdf',
    'height' => '680px',
])

<div class="overflow-hidden rounded-xl border border-gray-200 bg-gray-100 dark:border-gray-800 dark:bg-gray-900">
    <iframe
        src="/pdfjs/web/viewer.html?file={{ urlencode($src) }}"
        class="w-full border-0"
        style="height: {{ $height }}"
        title="PDF Viewer"
    ></iframe>
</div>
