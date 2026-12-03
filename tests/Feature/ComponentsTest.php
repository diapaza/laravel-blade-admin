<?php

namespace Tests\Feature;

use App\Data\ConfigurationData;
use App\Data\DeviceData;
use App\Data\KanbanData;
use App\Data\PermissionData;
use App\Data\ProductData;
use App\Data\TreeData;
use App\Data\UserData;
use Tests\TestCase;

class ComponentsTest extends TestCase
{
    public function test_data_classes_return_expected_records(): void
    {
        $this->assertCount(8, ProductData::all());
        $this->assertCount(14, UserData::all());
        $this->assertCount(5, UserData::teamMembers());
        $this->assertCount(12, DeviceData::all());
        $this->assertNotEmpty(TreeData::basic());
        $this->assertNotEmpty(TreeData::icons());
        $this->assertNotEmpty(TreeData::files());
        $this->assertCount(4, KanbanData::columns());
        $this->assertNotEmpty(PermissionData::rolePermissions()['source']);
        $this->assertNotEmpty(ConfigurationData::defaults());
        $this->assertCount(3, ConfigurationData::sessions());
    }

    public function test_base_components_render(): void
    {
        $components = [
            '<x-base.button>Save</x-base.button>',
            '<x-base.badge color="success">Active</x-base.badge>',
            '<x-base.alert variant="info" title="Info" message="Message" />',
            '<x-base.card title="Card">Body</x-base.card>',
            '<x-base.input placeholder="Name" />',
            "<x-base.select placeholder=\"Pick\" :options=\"['A', 'B']\" />",
            '<x-base.switch label="Enabled" :checked="true" />',
            '<x-base.checkbox label="Accept" :checked="true" />',
            '<x-base.progress-bar :value="50" />',
            '<x-base.progress-spinner :value="50" />',
            "<x-base.tabs :tabs=\"[['value' => 'a', 'label' => 'A']]\">Panel</x-base.tabs>",
            "<x-base.timeline :items=\"[['title' => 'One', 'description' => 'Desc']]\" />",
            "<x-base.stepper :steps=\"[['value' => 'a', 'title' => 'A']]\">Panel</x-base.stepper>",
            "<x-base.table :columns=\"[['key' => 'name', 'label' => 'Name']]\"></x-base.table>",
            "<x-base.chart :options=\"['chart' => ['type' => 'bar', 'height' => 100]]\" />",
            '<x-base.status-badge status="Active" />',
            '<x-base.social-button provider="google" label="Google" />',
            '<x-base.tree :nodes="[]" />',
            '<x-base.tree-table :nodes="[]" :columns="[]" />',
            '<x-base.modal title="Modal">Body</x-base.modal>',
            '<x-base.drawer title="Drawer">Body</x-base.drawer>',
            '<x-base.command-palette :items="[]" />',
            '<x-base.close-button />',
            '<x-base.date-picker />',
            '<x-base.time-picker />',
            '<x-base.select-search :options="[]" />',
            '<x-base.otp-input />',
            '<x-base.pdf-viewer />',
            "<x-base.breadcrumb :items=\"[['label' => 'Home']]\" />",
            '<x-shared.file-explorer-tree :nodes="[]" />',
            '<x-shared.organization-tree-table :nodes="[]" :columns="[]" />',
            '<x-shared.page-loader />',
            '<x-shared.san-gaban-loader />',
        ];

        foreach ($components as $component) {
            $this->blade($component);
        }

        $this->assertTrue(true);
    }

    public function test_sidebar_marks_the_active_route(): void
    {
        $this->get('/calendar')
            ->assertOk()
            ->assertSee('aria-current="page"', false)
            ->assertSee('Calendar', false);
    }

    public function test_page_title_uses_tailadmin_suffix(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Ecommerce Dashboard | TailAdmin</title>', false);
    }
}
