@php
    $fileColumns = [
        ['key' => 'name', 'label' => 'Name'],
        ['key' => 'size', 'label' => 'Size', 'width' => '140px'],
        ['key' => 'type', 'label' => 'Type', 'width' => '160px'],
    ];

    $basicNodes = [
        [
            'key' => '0',
            'data' => ['name' => 'Applications', 'size' => '100 MB', 'type' => 'Folder'],
            'children' => [
                [
                    'key' => '0-0',
                    'data' => ['name' => 'Vue', 'size' => '25 MB', 'type' => 'Folder'],
                    'children' => [
                        ['key' => '0-0-0', 'data' => ['name' => 'app.ts', 'size' => '12 KB', 'type' => 'TypeScript']],
                        ['key' => '0-0-1', 'data' => ['name' => 'router.ts', 'size' => '8 KB', 'type' => 'TypeScript']],
                    ],
                ],
                ['key' => '0-1', 'data' => ['name' => 'Laravel', 'size' => '75 MB', 'type' => 'Folder']],
            ],
        ],
        [
            'key' => '1',
            'data' => ['name' => 'Documents', 'size' => '48 MB', 'type' => 'Folder'],
            'children' => [
                ['key' => '1-0', 'data' => ['name' => 'Architecture.pdf', 'size' => '14 MB', 'type' => 'PDF']],
                ['key' => '1-1', 'data' => ['name' => 'Roadmap.xlsx', 'size' => '34 MB', 'type' => 'Spreadsheet']],
            ],
        ],
    ];

    $iconColumns = [
        ['key' => 'name', 'label' => 'Resource'],
        ['key' => 'size', 'label' => 'Size', 'width' => '130px'],
        ['key' => 'status', 'label' => 'Status', 'width' => '140px', 'badge' => true],
    ];

    $iconNodes = [
        [
            'key' => 'd0',
            'icon' => 'folder',
            'data' => ['name' => 'Design System', 'size' => '64 MB', 'status' => 'Synced'],
            'children' => [
                [
                    'key' => 'd0-0',
                    'icon' => 'folder',
                    'data' => ['name' => 'Components', 'size' => '42 MB', 'status' => 'Synced'],
                    'children' => [
                        ['key' => 'd0-0-0', 'icon' => 'file-text', 'data' => ['name' => 'BaseTree.vue', 'size' => '4.2 KB', 'status' => 'Synced']],
                        ['key' => 'd0-0-1', 'icon' => 'file-text', 'data' => ['name' => 'BaseTreeTable.vue', 'size' => '6.8 KB', 'status' => 'Updated']],
                    ],
                ],
                ['key' => 'd0-1', 'icon' => 'settings', 'data' => ['name' => 'tokens.css', 'size' => '22 MB', 'status' => 'Pending']],
            ],
        ],
        [
            'key' => 'd1',
            'icon' => 'folder',
            'data' => ['name' => 'Documentation', 'size' => '12 MB', 'status' => 'Synced'],
            'children' => [
                ['key' => 'd1-0', 'icon' => 'file-text', 'data' => ['name' => 'README.md', 'size' => '18 KB', 'status' => 'Synced']],
            ],
        ],
    ];

    $orgColumns = [
        ['key' => 'name', 'label' => 'Department / Team'],
        ['key' => 'lead', 'label' => 'Lead'],
        ['key' => 'members', 'label' => 'Members', 'width' => '110px', 'align' => 'center'],
        ['key' => 'budget', 'label' => 'Budget', 'width' => '130px', 'align' => 'right'],
        ['key' => 'status', 'label' => 'Status', 'width' => '120px', 'badge' => true],
    ];

    $orgNodes = [
        [
            'key' => 'eng',
            'icon' => 'folder',
            'data' => ['name' => 'Engineering', 'lead' => 'Elena Rostova', 'members' => 28, 'budget' => '$420,000', 'status' => 'Active'],
            'children' => [
                ['key' => 'eng-fe', 'icon' => 'users', 'data' => ['name' => 'Frontend SPA', 'lead' => 'Carlos Mendez', 'members' => 12, 'budget' => '$180,000', 'status' => 'Hiring']],
                ['key' => 'eng-be', 'icon' => 'users', 'data' => ['name' => 'Backend API', 'lead' => 'Sofia Kim', 'members' => 16, 'budget' => '$240,000', 'status' => 'Active']],
            ],
        ],
        [
            'key' => 'prod',
            'icon' => 'folder',
            'data' => ['name' => 'Product & Design', 'lead' => 'Marcus Vance', 'members' => 11, 'budget' => '$195,000', 'status' => 'Active'],
            'children' => [
                ['key' => 'prod-ux', 'icon' => 'users', 'data' => ['name' => 'UI/UX Systems', 'lead' => 'Lucia Vega', 'members' => 6, 'budget' => '$110,000', 'status' => 'Review']],
                ['key' => 'prod-pm', 'icon' => 'users', 'data' => ['name' => 'Product Management', 'lead' => 'Daniel Park', 'members' => 5, 'budget' => '$85,000', 'status' => 'Active']],
            ],
        ],
    ];
@endphp

<x-layouts.admin title="TreeTable">
    <x-shared.page-breadcrumb pageTitle="TreeTable" />

    <div class="space-y-6">
        <x-shared.component-card title="Basic">
            <x-base.tree-table :nodes="$basicNodes" :columns="$fileColumns" :default-expanded="['0', '0-0']" />
        </x-shared.component-card>

        <x-shared.component-card title="With Icons & Custom Cells">
            <x-base.tree-table :nodes="$iconNodes" :columns="$iconColumns" :default-expanded="['d0', 'd0-0']" />
        </x-shared.component-card>

        <x-shared.component-card title="Organization TreeTable">
            <x-base.tree-table :nodes="$orgNodes" :columns="$orgColumns" :default-expanded="['eng', 'prod']" />
        </x-shared.component-card>
    </div>
</x-layouts.admin>
