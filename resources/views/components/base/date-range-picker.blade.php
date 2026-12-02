@props([
    'start' => null,
    'end' => null,
])

@php
    $from = $start ?? now()->subDays(7)->format('Y-m-d');
    $to = $end ?? now()->format('Y-m-d');
@endphp

<div
    {{ $attributes->merge(['class' => 'relative']) }}
    x-data="{
        open: false,
        from: @js($from),
        to: @js($to),
        get label() {
            const fmt = (value) => {
                if (!value) return '';
                const date = new Date(value + 'T00:00:00');
                return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
            };
            return this.from && this.to ? `${fmt(this.from)} to ${fmt(this.to)}` : 'Select Date';
        },
    }"
    @click.outside="open = false"
>
    <button
        type="button"
        class="dark:bg-dark-900 flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 shadow-theme-xs transition-colors hover:bg-gray-50 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-white/[0.03] dark:text-gray-400 sm:w-40 sm:justify-start sm:pl-9"
        @click="open = !open"
    >
        <x-lucide-calendar class="absolute left-1/2 h-4 w-4 -translate-x-1/2 sm:left-3 sm:translate-x-0" />
        <span class="hidden text-theme-sm text-gray-800 dark:text-gray-400 sm:inline" x-text="label"></span>
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition
        class="absolute right-0 top-full z-40 mt-2 w-72 rounded-xl border border-gray-200 bg-white p-4 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900"
    >
        <div class="space-y-3">
            <div>
                <x-base.label>From</x-base.label>
                <x-base.input type="date" x-model="from" />
            </div>
            <div>
                <x-base.label>To</x-base.label>
                <x-base.input type="date" x-model="to" />
            </div>
            <x-base.button size="sm" class="w-full" @click="open = false">Apply</x-base.button>
        </div>
    </div>
</div>
