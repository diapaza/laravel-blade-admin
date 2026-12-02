@props(['title', 'desc' => null])

<x-base.card :title="$title" :description="$desc" content-class="space-y-5" {{ $attributes }}>
    @isset($header)
        <x-slot:header>{{ $header }}</x-slot:header>
    @endisset

    {{ $slot }}

    @isset($footer)
        <x-slot:footer>{{ $footer }}</x-slot:footer>
    @endisset
</x-base.card>
