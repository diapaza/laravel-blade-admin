@props([
    'title' => 'Cloud Storage Breakdown',
    'description' => null,
    'items' => [],
    'usedLabel' => '74 GB',
    'capacityLabel' => '100 GB',
    'actionLabel' => 'Manage Storage',
])

<x-shared.component-card :title="$title" :desc="$description">
    <x-slot:header>
        @if ($actionLabel)
            <x-base.button size="sm" variant="outline">{{ $actionLabel }}</x-base.button>
        @endif
    </x-slot:header>

    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <span class="text-sm text-gray-500 dark:text-gray-400">Used space</span>
            <span class="text-sm text-gray-800 dark:text-white/90"><strong>{{ $usedLabel }}</strong> / {{ $capacityLabel }}</span>
        </div>

        <div class="flex h-4 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
            @foreach ($items as $item)
                <div class="h-full first:rounded-l-full last:rounded-r-full" style="width: {{ $item['value'] }}%; background-color: {{ $item['color'] }}"></div>
            @endforeach
        </div>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ($items as $item)
                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                    <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                        @if (! empty($item['icon']))
                            <x-dynamic-component :component="'lucide-' . $item['icon']" class="h-4 w-4" style="color: {{ $item['color'] }}" />
                        @endif
                        {{ $item['label'] }}
                    </div>
                    <p class="mt-2 text-sm font-semibold text-gray-800 dark:text-white/90">{{ $item['value'] }}%</p>
                </div>
            @endforeach
        </div>
    </div>
</x-shared.component-card>
