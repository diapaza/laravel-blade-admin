@php
    $basicNodes = [
        [
            'key' => 'docs',
            'label' => 'Documents',
            'children' => [
                [
                    'key' => 'docs-work',
                    'label' => 'Work',
                    'children' => [
                        ['key' => 'docs-work-1', 'label' => 'Expenses.doc'],
                        ['key' => 'docs-work-2', 'label' => 'Resume.pdf'],
                    ],
                ],
                [
                    'key' => 'docs-home',
                    'label' => 'Home',
                    'children' => [
                        ['key' => 'docs-home-1', 'label' => 'Invoices.xlsx'],
                    ],
                ],
            ],
        ],
        [
            'key' => 'events',
            'label' => 'Events',
            'children' => [
                ['key' => 'events-1', 'label' => 'Meeting Notes'],
                ['key' => 'events-2', 'label' => 'Product Launch'],
            ],
        ],
    ];

    $iconNodes = [
        [
            'key' => 'docs',
            'label' => 'Documents',
            'icon' => 'folder',
            'badge' => 3,
            'children' => [
                [
                    'key' => 'docs-work',
                    'label' => 'Work',
                    'icon' => 'folder',
                    'children' => [
                        ['key' => 'docs-work-1', 'label' => 'Expenses.doc', 'icon' => 'file-text'],
                        ['key' => 'docs-work-2', 'label' => 'Resume.pdf', 'icon' => 'file-text'],
                    ],
                ],
                [
                    'key' => 'docs-home',
                    'label' => 'Home',
                    'icon' => 'folder',
                    'children' => [
                        ['key' => 'docs-home-1', 'label' => 'Invoices.xlsx', 'icon' => 'file-text'],
                    ],
                ],
            ],
        ],
        [
            'key' => 'config',
            'label' => 'Configuration',
            'icon' => 'folder',
            'children' => [
                ['key' => 'config-1', 'label' => 'app.config.ts', 'icon' => 'settings'],
                ['key' => 'config-2', 'label' => 'theme.tokens.css', 'icon' => 'settings'],
            ],
        ],
    ];

    $disabledNodes = [
        [
            'key' => 'envs',
            'label' => 'Environments',
            'icon' => 'folder',
            'children' => [
                ['key' => 'env-dev', 'label' => 'Development', 'icon' => 'settings', 'badge' => 'Local'],
                ['key' => 'env-staging', 'label' => 'Staging', 'icon' => 'settings', 'badge' => 'Active'],
                ['key' => 'env-prod', 'label' => 'Production (Locked)', 'icon' => 'settings', 'disabled' => true],
            ],
        ],
    ];
@endphp

<x-layouts.admin title="Tree">
    <x-shared.page-breadcrumb pageTitle="Tree" />

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-shared.component-card title="Basic">
            <x-base.tree :nodes="$basicNodes" :default-expanded="['docs', 'docs-work']" />
        </x-shared.component-card>

        <x-shared.component-card title="With Icons & Guide Lines">
            <x-base.tree :nodes="$iconNodes" :show-lines="true" :default-expanded="['docs', 'docs-work']" />
        </x-shared.component-card>

        <x-shared.component-card title="Multiple Selection & Filter">
            <x-base.tree
                :nodes="$iconNodes"
                mode="multiple"
                :filterable="true"
                :default-expanded="['docs']"
                :default-selected="['docs-work-1']"
            >
                <x-slot:toolbar>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-theme-xs text-gray-500 dark:text-gray-400">
                            Selected: <strong class="text-gray-800 dark:text-white/90" x-text="selected.length">0</strong>
                        </span>
                        <div class="flex gap-2">
                            <x-base.button size="sm" variant="outline" @click="expandAll()">Expand</x-base.button>
                            <x-base.button size="sm" variant="outline" @click="collapseAll()">Collapse</x-base.button>
                        </div>
                    </div>
                </x-slot:toolbar>
            </x-base.tree>
        </x-shared.component-card>

        <x-shared.component-card title="Single Selection & Disabled Nodes">
            <x-base.tree
                :nodes="$disabledNodes"
                mode="single"
                :default-expanded="['envs']"
                :default-selected="['env-staging']"
            />
        </x-shared.component-card>
    </div>
</x-layouts.admin>
