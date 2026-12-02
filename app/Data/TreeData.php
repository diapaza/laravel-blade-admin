<?php

namespace App\Data;

class TreeData
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function basic(): array
    {
        return [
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
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function icons(): array
    {
        return [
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
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function disabled(): array
    {
        return [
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
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function files(): array
    {
        return [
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
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function resources(): array
    {
        return [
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
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function project(): array
    {
        return [
            [
                'key' => 'src',
                'label' => 'resources/js',
                'icon' => 'folder',
                'children' => [
                    [
                        'key' => 'src-components',
                        'label' => 'components',
                        'icon' => 'folder',
                        'badge' => 'base',
                        'children' => [
                            ['key' => 'src-tree', 'label' => 'BaseTree.vue', 'icon' => 'file-text'],
                            ['key' => 'src-treetable', 'label' => 'BaseTreeTable.vue', 'icon' => 'file-text'],
                            ['key' => 'src-tabs', 'label' => 'BaseTabs.vue', 'icon' => 'file-text'],
                        ],
                    ],
                    [
                        'key' => 'src-views',
                        'label' => 'views/UiElements',
                        'icon' => 'folder',
                        'children' => [
                            ['key' => 'src-v-tree', 'label' => 'Tree.vue', 'icon' => 'file-text'],
                            ['key' => 'src-v-tt', 'label' => 'TreeTable.vue', 'icon' => 'file-text'],
                        ],
                    ],
                    ['key' => 'src-app', 'label' => 'app.ts', 'icon' => 'settings'],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function organization(): array
    {
        return [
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
    }
}
