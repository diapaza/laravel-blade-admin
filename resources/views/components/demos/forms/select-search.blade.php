@php
    $countryOptions = [
        ['value' => 'us', 'label' => 'United States', 'sub' => 'North America'],
        ['value' => 'pe', 'label' => 'Perú', 'sub' => 'América Latina'],
        ['value' => 'mx', 'label' => 'México', 'sub' => 'América Latina'],
        ['value' => 'es', 'label' => 'España', 'sub' => 'Europa'],
        ['value' => 'co', 'label' => 'Colombia', 'sub' => 'América Latina'],
    ];

    $frameworkOptions = [
        ['value' => 'vue', 'label' => 'Vue.js'],
        ['value' => 'react', 'label' => 'React'],
        ['value' => 'angular', 'label' => 'Angular'],
        ['value' => 'svelte', 'label' => 'Svelte'],
        ['value' => 'solid', 'label' => 'SolidJS'],
        ['value' => 'qwik', 'label' => 'Qwik'],
        ['value' => 'nuxt', 'label' => 'Nuxt'],
        ['value' => 'next', 'label' => 'Next.js'],
        ['value' => 'remix', 'label' => 'Remix'],
    ];
@endphp

<div
    x-data="{ log: [] }"
    @select-change.window="log.unshift(String($event.detail.value ?? 'null') + ($event.detail.created ? ' (creado)' : '') + ($event.detail.cleared ? ' (limpiado)' : '')); log = log.slice(0, 5)"
    class="space-y-6"
>
    <div>
        <x-base.label>Searchable Select</x-base.label>
        <x-base.select-search :options="$frameworkOptions" placeholder="Search a framework..." :clearable="true" />
    </div>
    <div>
        <x-base.label>Searchable + Creatable Select</x-base.label>
        <x-base.select-search :options="$countryOptions" selected="us" placeholder="Search or create..." :creatable="true" :clearable="true" />
    </div>
    <div>
        <x-base.label>With Error State</x-base.label>
        <x-base.select-search :options="$frameworkOptions" state="error" placeholder="Invalid selection..." />
    </div>
    <div>
        <x-base.label>Disabled</x-base.label>
        <x-base.select-search :options="$frameworkOptions" selected="vue" :disabled="true" placeholder="Disabled..." />
    </div>
    <div>
        <x-base.label>Loading</x-base.label>
        <x-base.select-search :options="[]" :loading="true" placeholder="Loading..." />
    </div>

    <div x-show="log.length" x-cloak>
        <x-base.label>Event Log</x-base.label>
        <div class="max-h-32 overflow-y-auto rounded-lg border border-gray-200 bg-gray-50 p-3 font-mono text-xs text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
            <template x-for="(entry, index) in log" :key="index">
                <div x-text="entry"></div>
            </template>
        </div>
    </div>
</div>
