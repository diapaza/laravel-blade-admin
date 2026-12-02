@props(['value' => 4, 'max' => 5, 'readonly' => false])

<div x-data="{ rating: {{ $value }}, hover: 0 }" class="inline-flex items-center gap-1.5">
    <div class="inline-flex items-center gap-1" @mouseleave="hover = 0">
        @for ($i = 1; $i <= $max; $i++)
            <button
                type="button"
                @if (!$readonly)
                    @mouseenter="hover = {{ $i }}"
                    @click="rating = rating === {{ $i }} ? 0 : {{ $i }}"
                @endif
                class="{{ $readonly ? 'cursor-default' : 'cursor-pointer transition-transform hover:scale-110' }}"
            >
                <x-lucide-star
                    class="h-5 w-5"
                    x-bind:class="(hover || rating) >= {{ $i }} ? 'fill-warning-400 text-warning-400' : 'text-gray-300 dark:text-gray-700'"
                />
            </button>
        @endfor
    </div>
    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">
        <span x-text="rating"></span> / {{ $max }}
    </span>
</div>
