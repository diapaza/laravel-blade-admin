@php
    $tree = [
        [
            'name' => 'app/',
            'type' => 'folder',
            'children' => [
                ['name' => 'Data/MenuConfig.php', 'type' => 'file', 'size' => '4.2 KB'],
                ['name' => 'Livewire/Demos/KanbanBoard.php', 'type' => 'file', 'size' => '5.8 KB'],
                ['name' => 'Livewire/Tables/DataTableDemo.php', 'type' => 'file', 'size' => '3.9 KB'],
            ],
        ],
        [
            'name' => 'resources/',
            'type' => 'folder',
            'children' => [
                ['name' => 'css/app.css', 'type' => 'file', 'size' => '11.4 KB'],
                ['name' => 'ts/app.ts', 'type' => 'file', 'size' => '2.1 KB'],
                ['name' => 'views/components/base/', 'type' => 'folder', 'children' => [
                    ['name' => 'button.blade.php', 'type' => 'file', 'size' => '1.4 KB'],
                    ['name' => 'rich-editor.blade.php', 'type' => 'file', 'size' => '3.6 KB'],
                ]],
            ],
        ],
    ];
@endphp

<x-layouts.admin title="Tree & TreeTable">
    <x-shared.page-breadcrumb pageTitle="Tree & TreeTable" />

    <x-shared.component-card title="Project Architecture Explorer" desc="Expandable Alpine tree hierarchy">
        <div class="space-y-2 text-sm">
            @foreach($tree as $node)
                <div x-data="{ open: true }" class="rounded-lg border border-gray-100 p-2 dark:border-gray-800">
                    <button type="button" @click="open = !open" class="flex w-full items-center gap-2 font-medium text-gray-800 dark:text-white/90">
                        <x-lucide-chevron-right class="h-4 w-4 text-gray-400 transition-transform" ::class="open ? 'rotate-90' : ''" />
                        <x-lucide-folder class="h-4 w-4 text-brand-500" />
                        <span>{{ $node['name'] }}</span>
                    </button>
                    <div x-show="open" class="mt-2 ml-6 space-y-1.5 border-l border-gray-200 pl-4 dark:border-gray-800">
                        @foreach($node['children'] as $child)
                            <div class="flex items-center justify-between py-0.5 text-gray-600 dark:text-gray-300">
                                <span class="flex items-center gap-2">
                                    @if($child['type'] === 'folder')
                                        <x-lucide-folder class="h-4 w-4 text-warning-500" />
                                    @else
                                        <x-lucide-file-code class="h-4 w-4 text-gray-400" />
                                    @endif
                                    {{ $child['name'] }}
                                </span>
                                @if(isset($child['size']))
                                    <span class="text-xs text-gray-400">{{ $child['size'] }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </x-shared.component-card>
</x-layouts.admin>
