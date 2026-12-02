<?php

namespace Tests\Feature;

use App\Data\MenuConfig;
use Tests\TestCase;

class PagesTest extends TestCase
{
    public function test_all_menu_routes_render_successfully(): void
    {
        $paths = [];
        foreach (MenuConfig::groups() as $group) {
            foreach ($group['items'] as $item) {
                if (isset($item['path'])) {
                    $paths[] = $item['path'];
                }
                if (isset($item['subItems'])) {
                    foreach ($item['subItems'] as $sub) {
                        $paths[] = $sub['path'];
                    }
                }
            }
        }

        $this->assertNotEmpty($paths);

        foreach ($paths as $path) {
            $response = $this->get($path);
            $response->assertStatus(200, "Failed asserting HTTP 200 for path: {$path}");
        }
    }
}
