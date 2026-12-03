@props([
    'length' => 6,
    'mask' => false,
    'type' => 'numeric',
    'separatorAfter' => null,
    'state' => 'default',
    'disabled' => false,
])

@php
    $inputMode = $type === 'alphanumeric' ? 'text' : 'numeric';
    $inputType = $mask ? 'password' : 'text';
    $border = match ($state) {
        'success' => 'border-success-500 focus:border-success-300 focus:ring-success-500/15',
        'error' => 'border-error-500 focus:border-error-300 focus:ring-error-500/15',
        default => 'border-gray-300 focus:border-brand-400 focus:ring-brand-500/15 dark:border-gray-700',
    };
@endphp

<div
    x-data="{
        code: '',
        digits: Array({{ $length }}).fill(''),
        init() {
            this.$watch('code', (value) => {
                const normalized = String(value ?? '').slice(0, {{ $length }});
                if (normalized === this.digits.join('')) return;
                this.digits = Array.from({ length: {{ $length }} }, (_, idx) => normalized[idx] ?? '');
            });
        },
        syncCode() {
            this.code = this.digits.join('');
        },
        onInput(i, e) {
            const raw = e.target.value;
            const v = (@js($type === 'alphanumeric') ? raw.replace(/[^a-zA-Z0-9]/g, '') : raw.replace(/\D/g, '')).slice(-1);
            this.digits[i] = v;
            this.syncCode();
            if (v && i < {{ $length - 1 }}) this.$refs['otp_' + (i + 1)]?.focus();
        },
        onBack(i, e) {
            if (!this.digits[i] && i > 0) this.$refs['otp_' + (i - 1)]?.focus();
            this.$nextTick(() => this.syncCode());
        },
    }"
    x-modelable="code"
    {{ $attributes->whereStartsWith('x-model')->merge(['class' => 'flex items-center gap-2']) }}
>
    @for ($i = 0; $i < $length; $i++)
        @if ($separatorAfter !== null && $i === $separatorAfter)
            <span class="mx-1 h-px w-4 bg-gray-300 dark:bg-gray-700"></span>
        @endif
        <input
            x-ref="otp_{{ $i }}"
            type="{{ $inputType }}"
            inputmode="{{ $inputMode }}"
            maxlength="1"
            aria-label="Verification code digit {{ $i + 1 }}"
            x-model="digits[{{ $i }}]"
            @input="onInput({{ $i }}, $event)"
            @keydown.backspace="onBack({{ $i }}, $event)"
            @disabled($disabled)
            class="h-11 w-11 rounded-lg border bg-transparent text-center font-mono text-base font-semibold text-gray-800 focus:outline-hidden focus:ring-3 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-gray-900 dark:text-white {{ $border }}"
        />
    @endfor
</div>
