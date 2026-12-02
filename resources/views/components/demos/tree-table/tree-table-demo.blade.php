@php
    $fileColumns = [
        ['key' => 'name', 'label' => 'Name'],
        ['key' => 'size', 'label' => 'Size', 'width' => '140px'],
        ['key' => 'type', 'label' => 'Type', 'width' => '160px'],
    ];

    $iconColumns = [
        ['key' => 'name', 'label' => 'Resource'],
        ['key' => 'size', 'label' => 'Size', 'width' => '130px'],
        ['key' => 'status', 'label' => 'Status', 'width' => '140px', 'badge' => true],
    ];

    $orgColumns = [
        ['key' => 'name', 'label' => 'Department / Team'],
        ['key' => 'lead', 'label' => 'Lead'],
        ['key' => 'members', 'label' => 'Members', 'width' => '110px', 'align' => 'center'],
        ['key' => 'budget', 'label' => 'Budget', 'width' => '130px', 'align' => 'right'],
        ['key' => 'status', 'label' => 'Status', 'width' => '120px', 'badge' => true],
    ];
@endphp

<div class="space-y-6">
    <x-shared.component-card title="Basic">
        <x-base.tree-table :nodes="\App\Data\TreeData::files()" :columns="$fileColumns" :default-expanded="['0', '0-0']" />
    </x-shared.component-card>

    <x-shared.component-card title="With Icons & Custom Cells">
        <x-base.tree-table :nodes="\App\Data\TreeData::resources()" :columns="$iconColumns" :default-expanded="['d0', 'd0-0']" />
    </x-shared.component-card>

    <x-shared.component-card title="Organization TreeTable">
        <x-base.tree-table :nodes="\App\Data\TreeData::organization()" :columns="$orgColumns" :default-expanded="['eng', 'prod']" />
    </x-shared.component-card>
</div>
