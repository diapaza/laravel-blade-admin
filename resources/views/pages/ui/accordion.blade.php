@php
    $items = [
        ['key' => 'q1', 'title' => '¿Cómo se organizan los componentes UI?', 'subtitle' => 'Arquitectura por capas', 'content' => 'Los primitivos puros viven en components/base/, las composiciones reutilizables en components/shared/ y los casos de uso o ejemplos en las páginas.'],
        ['key' => 'q2', 'title' => '¿Cómo abrir la paleta de comandos rápida?', 'subtitle' => 'Navegación por teclado', 'content' => 'Presiona Ctrl + K (o Cmd + K en macOS) desde cualquier vista para buscar y navegar instantáneamente entre páginas.'],
        ['key' => 'q3', 'title' => '¿Soporta modo oscuro automáticamente?', 'subtitle' => 'Tailwind CSS v4', 'content' => 'Todos los componentes utilizan tokens semánticos y variantes dark: sincronizadas con el store de tema.'],
        ['key' => 'q4', 'title' => 'Sección deshabilitada (ejemplo)', 'content' => 'Este contenido no se despliega porque el ítem está deshabilitado.', 'disabled' => true],
    ];
@endphp

<x-layouts.admin title="Accordion">
    <x-shared.page-breadcrumb pageTitle="Accordion" />

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-shared.component-card title="Accordion Simple (Una sección abierta)">
            <x-base.accordion :items="$items" :default-open="'q1'" />
        </x-shared.component-card>

        <x-shared.component-card title="Accordion Múltiple">
            <x-base.accordion :items="$items" :multiple="true" :default-open="['q1', 'q2']" />
        </x-shared.component-card>
    </div>
</x-layouts.admin>
