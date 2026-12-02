<x-layouts.admin title="Drawer">
    <x-shared.page-breadcrumb pageTitle="Drawer / SlideOver" />

    <div x-data="{ rightOpen: false, leftOpen: false, bottomOpen: false }" class="space-y-6">
        <x-shared.component-card title="Drawer / SlideOver Positions">
            <div class="flex flex-wrap gap-3">
                <x-base.button @click="rightOpen = true">Abrir Derecha</x-base.button>
                <x-base.button variant="outline" @click="leftOpen = true">Abrir Izquierda</x-base.button>
                <x-base.button variant="outline" @click="bottomOpen = true">Abrir Inferior</x-base.button>
            </div>
        </x-shared.component-card>

        <x-base.drawer state="rightOpen" side="right" title="Detalle de Equipo TI" subtitle="INV-SRV-01 · Rack Principal Zona B">
            <div class="space-y-4">
                <div>
                    <x-base.label>Nombre del activo</x-base.label>
                    <x-base.input value="Servidor Dell PowerEdge R750" />
                </div>
                <div>
                    <x-base.label>Ubicación</x-base.label>
                    <x-base.input value="Zona B · Rack 01" />
                </div>
                <x-base.switch label="Monitoreo SNMP activo" :checked="true" />
            </div>
            <x-slot:footer>
                <x-base.button variant="outline" @click="rightOpen = false">Cerrar</x-base.button>
                <x-base.button @click="rightOpen = false; $store.toast.success('Guardado', 'Cambios del activo guardados.')">Guardar cambios</x-base.button>
            </x-slot:footer>
        </x-base.drawer>

        <x-base.drawer state="leftOpen" side="left" title="Detalle de Equipo TI" subtitle="INV-SRV-01 · Rack Principal Zona B">
            <div class="space-y-4">
                <div>
                    <x-base.label>Nombre del activo</x-base.label>
                    <x-base.input value="Servidor Dell PowerEdge R750" />
                </div>
                <div>
                    <x-base.label>Ubicación</x-base.label>
                    <x-base.input value="Zona B · Rack 01" />
                </div>
                <x-base.switch label="Monitoreo SNMP activo" :checked="true" />
            </div>
            <x-slot:footer>
                <x-base.button variant="outline" @click="leftOpen = false">Cerrar</x-base.button>
                <x-base.button @click="leftOpen = false; $store.toast.success('Guardado', 'Cambios del activo guardados.')">Guardar cambios</x-base.button>
            </x-slot:footer>
        </x-base.drawer>

        <x-base.drawer state="bottomOpen" side="bottom" title="Detalle de Equipo TI" subtitle="INV-SRV-01 · Rack Principal Zona B">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <x-base.label>Nombre del activo</x-base.label>
                    <x-base.input value="Servidor Dell PowerEdge R750" />
                </div>
                <div>
                    <x-base.label>Ubicación</x-base.label>
                    <x-base.input value="Zona B · Rack 01" />
                </div>
            </div>
            <x-slot:footer>
                <x-base.button variant="outline" @click="bottomOpen = false">Cerrar</x-base.button>
                <x-base.button @click="bottomOpen = false; $store.toast.success('Guardado', 'Cambios del activo guardados.')">Guardar cambios</x-base.button>
            </x-slot:footer>
        </x-base.drawer>
    </div>
</x-layouts.admin>
