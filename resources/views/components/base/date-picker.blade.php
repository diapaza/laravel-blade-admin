@props(['value' => '', 'placeholder' => 'Seleccionar fecha...'])

<div
    x-data="{
        open: false,
        val: '{{ $value }}',
        setOffset(days) {
            const d = new Date();
            d.setDate(d.getDate() + days);
            this.val = d.toISOString().split('T')[0];
            this.open = false;
        }
    }"
    class="relative w-full"
    @click.outside="open = false"
>
    <div class="relative flex items-center">
        <input
            type="date"
            x-model="val"
            {{ $attributes->merge(['class' => 'h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90']) }}
            @focus="open = true"
        />
    </div>
    <div x-show="open" x-cloak class="mt-1.5 flex flex-wrap gap-1.5">
        <button type="button" class="rounded-md bg-gray-100 px-2 py-1 text-[11px] font-medium text-gray-600 hover:bg-brand-50 hover:text-brand-600 dark:bg-gray-800 dark:text-gray-300" @click="setOffset(0)">Hoy</button>
        <button type="button" class="rounded-md bg-gray-100 px-2 py-1 text-[11px] font-medium text-gray-600 hover:bg-brand-50 hover:text-brand-600 dark:bg-gray-800 dark:text-gray-300" @click="setOffset(-1)">Ayer</button>
        <button type="button" class="rounded-md bg-gray-100 px-2 py-1 text-[11px] font-medium text-gray-600 hover:bg-brand-50 hover:text-brand-600 dark:bg-gray-800 dark:text-gray-300" @click="setOffset(7)">+7 días</button>
    </div>
</div>
