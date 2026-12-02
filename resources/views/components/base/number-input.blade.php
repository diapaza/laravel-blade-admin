@props([
    'value' => 1,
    'min' => 0,
    'max' => 999,
    'step' => 1,
    'prefix' => '',
    'suffix' => '',
])

<div
    x-data="{
        val: {{ $value }},
        inc() { this.val = Math.min({{ $max }}, Number(this.val) + {{ $step }}) },
        dec() { this.val = Math.max({{ $min }}, Number(this.val) - {{ $step }}) },
    }"
    class="inline-flex h-11 w-full items-center overflow-hidden rounded-lg border border-gray-300 bg-white shadow-theme-xs dark:border-gray-700 dark:bg-gray-900"
>
    <button type="button" class="flex h-full w-10 items-center justify-center border-r border-gray-200 text-base text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5" @click="dec">−</button>
    <div class="flex flex-1 items-center justify-center gap-1 px-2">
        @if ($prefix)<span class="text-sm text-gray-400">{{ $prefix }}</span>@endif
        <input type="number" x-model="val" min="{{ $min }}" max="{{ $max }}" step="{{ $step }}" {{ $attributes->merge(['class' => 'w-full bg-transparent text-center text-sm font-medium text-gray-800 focus:outline-hidden dark:text-white/90']) }} />
        @if ($suffix)<span class="text-sm text-gray-400">{{ $suffix }}</span>@endif
    </div>
    <button type="button" class="flex h-full w-10 items-center justify-center border-l border-gray-200 text-base text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5" @click="inc">+</button>
</div>
