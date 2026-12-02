@props(['items' => [], 'multiple' => false, 'defaultOpen' => null])

@php
    $openKeys = is_array($defaultOpen)
        ? array_values($defaultOpen)
        : ($defaultOpen ? [$defaultOpen] : []);
@endphp

<div
    x-data="{
        openKeys: @js($openKeys),
        toggle(key) {
            if (this.openKeys.includes(key)) {
                this.openKeys = this.openKeys.filter(k => k !== key);
            } else {
                this.openKeys = {{ $multiple ? 'true' : 'false' }} ? [...this.openKeys, key] : [key];
            }
        }
    }"
    class="divide-y divide-gray-200 overflow-hidden rounded-xl border border-gray-200 bg-white dark:divide-gray-800 dark:border-gray-800 dark:bg-white/[0.03]"
>
    @foreach ($items as $item)
        <div>
            <button
                type="button"
                @disabled(! empty($item['disabled']))
                class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:hover:bg-white/[0.03]"
                @click="toggle('{{ $item['key'] }}')"
            >
                <div>
                    <p class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ $item['title'] }}</p>
                    @if (!empty($item['subtitle']))
                        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ $item['subtitle'] }}</p>
                    @endif
                </div>
                <x-lucide-chevron-down
                    class="h-5 w-5 shrink-0 text-gray-500 transition-transform duration-200"
                    x-bind:class="openKeys.includes('{{ $item['key'] }}') ? 'rotate-180 text-brand-500' : ''"
                />
            </button>
            <div x-show="openKeys.includes('{{ $item['key'] }}')" x-collapse x-cloak class="border-t border-gray-100 bg-gray-50/50 px-5 py-4 text-sm text-gray-600 dark:border-gray-800 dark:bg-white/[0.01] dark:text-gray-300">
                {{ $item['content'] }}
            </div>
        </div>
    @endforeach
</div>
