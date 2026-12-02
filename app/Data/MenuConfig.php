<?php

namespace App\Data;

class MenuConfig
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function groups(): array
    {
        return [
            [
                'title' => 'Menu',
                'items' => [
                    [
                        'name' => 'Dashboard',
                        'icon' => 'layout-grid',
                        'subItems' => [
                            ['name' => 'Ecommerce', 'route' => 'dashboard', 'path' => '/'],
                        ],
                    ],
                    [
                        'name' => 'Calendar',
                        'icon' => 'calendar',
                        'route' => 'calendar',
                        'path' => '/calendar',
                        'badge' => 3,
                        'badgeColor' => 'primary',
                    ],
                    [
                        'name' => 'User Profile',
                        'icon' => 'circle-user',
                        'route' => 'profile',
                        'path' => '/profile',
                    ],
                    [
                        'name' => 'Configuration',
                        'icon' => 'settings',
                        'route' => 'configuration',
                        'path' => '/configuration',
                    ],
                    [
                        'name' => 'Forms',
                        'icon' => 'list',
                        'subItems' => [
                            ['name' => 'Form Elements', 'route' => 'forms.elements', 'path' => '/form-elements'],
                            ['name' => 'Form Stepper', 'route' => 'forms.stepper', 'path' => '/form-stepper'],
                        ],
                    ],
                    [
                        'name' => 'Tables',
                        'icon' => 'table',
                        'badgeColor' => 'info',
                        'subItems' => [
                            ['name' => 'Basic Tables', 'route' => 'tables.basic', 'path' => '/basic-tables'],
                            ['name' => 'Data Tables', 'route' => 'tables.data', 'path' => '/data-tables', 'badge' => 12, 'badgeColor' => 'info'],
                        ],
                    ],
                    [
                        'name' => 'Pages',
                        'icon' => 'file',
                        'subItems' => [
                            ['name' => 'Blank Page', 'route' => 'pages.blank', 'path' => '/blank'],
                            ['name' => '404 Page', 'route' => 'pages.error404', 'path' => '/error-404'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Others',
                'items' => [
                    [
                        'name' => 'Charts',
                        'icon' => 'pie-chart',
                        'subItems' => [
                            ['name' => 'Line Chart', 'route' => 'charts.line', 'path' => '/line-chart'],
                            ['name' => 'Bar Chart', 'route' => 'charts.bar', 'path' => '/bar-chart'],
                        ],
                    ],
                    [
                        'name' => 'Ui Elements',
                        'icon' => 'package',
                        'subItems' => [
                            ['name' => 'Alerts', 'route' => 'ui.alerts', 'path' => '/alerts', 'badge' => 5, 'badgeColor' => 'error'],
                            ['name' => 'Avatars', 'route' => 'ui.avatars', 'path' => '/avatars'],
                            ['name' => 'Badges', 'route' => 'ui.badges', 'path' => '/badge'],
                            ['name' => 'Buttons', 'route' => 'ui.buttons', 'path' => '/buttons'],
                            ['name' => 'Images', 'route' => 'ui.images', 'path' => '/images'],
                            ['name' => 'Videos', 'route' => 'ui.videos', 'path' => '/videos'],
                            ['name' => 'Modal', 'route' => 'ui.modal', 'path' => '/modal'],
                            ['name' => 'Dialogs', 'route' => 'ui.dialogs', 'path' => '/dialogs'],
                            ['name' => 'Toasts', 'route' => 'ui.toasts', 'path' => '/toasts'],
                            ['name' => 'Progress', 'route' => 'ui.progress', 'path' => '/progress'],
                            ['name' => 'MeterGroup', 'route' => 'ui.meter', 'path' => '/meter-group'],
                            ['name' => 'Tabs', 'route' => 'ui.tabs', 'path' => '/tabs'],
                            ['name' => 'Accordion', 'route' => 'ui.accordion', 'path' => '/accordion'],
                            ['name' => 'Drawer', 'route' => 'ui.drawer', 'path' => '/drawer'],
                            ['name' => 'Tooltips & Popovers', 'route' => 'ui.overlays', 'path' => '/tooltips-popovers'],
                            ['name' => 'Context Menu', 'route' => 'ui.contextmenu', 'path' => '/context-menu'],
                            ['name' => 'Navigation & Utilities', 'route' => 'ui.navigation', 'path' => '/navigation-utilities'],
                            ['name' => 'Timeline', 'route' => 'ui.timeline', 'path' => '/timeline'],
                            ['name' => 'Tree', 'route' => 'ui.tree', 'path' => '/tree'],
                            ['name' => 'TreeTable', 'route' => 'ui.treetable', 'path' => '/tree-table'],
                            ['name' => 'PickList', 'route' => 'ui.picklist', 'path' => '/pick-list'],
                            ['name' => 'Kanban Board', 'route' => 'ui.kanban', 'path' => '/kanban'],
                            ['name' => 'Interactive Map 2D', 'route' => 'ui.map', 'path' => '/interactive-map'],
                            ['name' => 'PDF Viewer', 'route' => 'ui.pdf', 'path' => '/pdf-viewer'],
                        ],
                    ],
                    [
                        'name' => 'Authentication',
                        'icon' => 'plug',
                        'subItems' => [
                            ['name' => 'Signin', 'route' => 'auth.signin', 'path' => '/signin'],
                            ['name' => 'Signup', 'route' => 'auth.signup', 'path' => '/signup'],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function commandItems(): array
    {
        $items = [];
        foreach (self::groups() as $group) {
            foreach ($group['items'] as $item) {
                if (isset($item['path'])) {
                    $items[] = [
                        'id' => $item['path'],
                        'label' => $item['name'],
                        'group' => $group['title'],
                        'url' => $item['path'],
                        'description' => $item['path'],
                    ];
                }
                if (isset($item['subItems'])) {
                    foreach ($item['subItems'] as $sub) {
                        $items[] = [
                            'id' => $sub['path'],
                            'label' => $sub['name'],
                            'group' => $item['name'],
                            'url' => $sub['path'],
                            'description' => $sub['path'],
                        ];
                    }
                }
            }
        }

        return $items;
    }
}
