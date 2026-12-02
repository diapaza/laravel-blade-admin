@props(['text' => null, 'value' => null, 'label' => 'Copiar', 'copiedLabel' => 'Copiado'])

@php
    $copyContent = $text ?? $value ?? '';
@endphp

<div
    x-data="{
        copied: false,
        async copy() {
            await navigator.clipboard.writeText(@js($copyContent));
            this.copied = true;
            window.$toast?.success('Copiado al portapapeles');
            setTimeout(() => this.copied = false, 1800);
        }
    }"
>
    <x-base.button size="sm" variant="outline" @click="copy()">
        <x-lucide-check x-show="copied" x-cloak class="h-3.5 w-3.5 text-success-500" />
        <x-lucide-copy x-show="!copied" class="h-3.5 w-3.5" />
        <span x-text="copied ? '{{ $copiedLabel }}' : '{{ $label }}'"></span>
    </x-base.button>
</div>
