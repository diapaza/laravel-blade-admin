@props(['text' => null, 'value' => null, 'textExpr' => null, 'label' => 'Copiar', 'copiedLabel' => 'Copiado'])

@php
    $copyContent = $text ?? $value ?? '';
@endphp

<div
    x-data="{
        copied: false,
        async copy() {
            const payload = {{ $textExpr ? $textExpr : \Illuminate\Support\Js::from($copyContent) }};
            await navigator.clipboard.writeText(String(payload ?? ''));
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
