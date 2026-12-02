@props([
    'columns' => [],
])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]']) }}>
    <div class="custom-scrollbar max-w-full overflow-x-auto">
        <table class="min-w-full">
            @if (count($columns) > 0 || isset($head))
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        @isset($head)
                            {{ $head }}
                        @else
                            @foreach ($columns as $column)
                                <th class="px-5 py-3 text-left text-theme-xs font-medium text-gray-500 dark:text-gray-400 sm:px-6" @if (! empty($column['width'])) style="width: {{ $column['width'] }};" @endif>
                                    {{ $column['label'] }}
                                </th>
                            @endforeach
                        @endisset
                    </tr>
                </thead>
            @endif

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
