@props([
    'value' => '#465FFF',
    'swatches' => ['#465FFF', '#0EA5E9', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#1D2D44'],
])

<div
    x-data="{ color: '{{ $value }}' }"
    x-modelable="color"
    {{ $attributes->whereStartsWith(['x-model', 'class'])->merge(['class' => 'space-y-2.5']) }}
>
    <div class="flex items-center gap-2.5">
        <label class="relative flex h-10 w-10 cursor-pointer overflow-hidden rounded-lg border border-gray-300 shadow-theme-xs dark:border-gray-700" :style="{ backgroundColor: color }">
            <input type="color" x-model="color" {{ $attributes->whereDoesntStartWith(['x-model', 'class']) }} class="absolute inset-0 h-full w-full cursor-pointer opacity-0" />
        </label>
        <input type="text" x-model="color" maxlength="7" class="h-10 w-32 rounded-lg border border-gray-300 bg-transparent px-3 font-mono text-sm uppercase text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
    </div>
    <div class="flex flex-wrap gap-2">
        @foreach ($swatches as $swatch)
            <button
                type="button"
                class="h-6 w-6 rounded-full border-2 border-white shadow-xs transition-transform hover:scale-110 dark:border-gray-800"
                style="background-color: {{ $swatch }}"
                @click="color = '{{ $swatch }}'"
            ></button>
        @endforeach
    </div>
</div>
