@props(['length' => 6])

<div
    x-data="{
        digits: Array({{ $length }}).fill(''),
        onInput(i, e) {
            const v = e.target.value.replace(/\D/g, '').slice(-1);
            this.digits[i] = v;
            if (v && i < {{ $length - 1 }}) this.$refs['otp_' + (i + 1)]?.focus();
        },
        onBack(i, e) {
            if (!this.digits[i] && i > 0) this.$refs['otp_' + (i - 1)]?.focus();
        }
    }"
    class="flex items-center gap-2"
>
    @for ($i = 0; $i < $length; $i++)
        <input
            x-ref="otp_{{ $i }}"
            type="text"
            inputmode="numeric"
            maxlength="1"
            x-model="digits[{{ $i }}]"
            @input="onInput({{ $i }}, $event)"
            @keydown.backspace="onBack({{ $i }}, $event)"
            class="h-11 w-11 rounded-lg border border-gray-300 bg-transparent text-center font-mono text-base font-semibold text-gray-800 focus:border-brand-400 focus:outline-hidden focus:ring-3 focus:ring-brand-500/15 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
        />
    @endfor
</div>
