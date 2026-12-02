<x-layouts.admin title="Modal">
    <x-shared.page-breadcrumb pageTitle="Modal" />

    <div class="grid grid-cols-1 gap-5 sm:gap-6 lg:grid-cols-2">
        <!-- Basic modal -->
        <div x-data="{ openBasicModal: false }">
            <x-shared.component-card title="Modal Básico">
                <p class="mb-4 text-sm text-slate-500">
                    Este es un ejemplo de un modal funcional. Puedes abrirlo haciendo clic en el botón y
                    cerrarlo haciendo clic fuera del modal o en el botón de cerrar.
                </p>
                <x-base.button size="sm" @click="openBasicModal = true">Abrir modal</x-base.button>

                <x-base.modal state="openBasicModal" title="Modal Funcional" size="md">
                    <div class="space-y-4">
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            Este modal se cierra al pulsar el botón o al hacer clic fuera.
                        </p>
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            Puedes personalizar el contenido con cualquier componente Blade.
                        </p>
                    </div>
                    <x-slot:footer>
                        <x-base.button size="sm" variant="outline" @click="openBasicModal = false">Cerrar</x-base.button>
                    </x-slot:footer>
                </x-base.modal>
            </x-shared.component-card>
        </div>

        <!-- Form modal -->
        <div x-data="{ openFormModal: false, saving: false }">
            <x-shared.component-card title="Modal con Formulario">
                <p class="mb-4 text-sm text-slate-500">
                    Ejemplo de modal con formulario CRUD. El modal se cierra después de enviar el formulario.
                </p>
                <x-base.button size="sm" @click="openFormModal = true">Crear Usuario</x-base.button>

                <x-base.modal state="openFormModal" title="Crear Usuario" size="md">
                    <form
                        @submit.prevent="
                            saving = true;
                            setTimeout(() => {
                                saving = false;
                                openFormModal = false;
                                $store.toast.success('Usuario creado', 'El formulario se envió correctamente.');
                            }, 800);
                        "
                        class="space-y-4"
                    >
                        <div>
                            <x-base.label for="modal-name" required>Nombre</x-base.label>
                            <x-base.input id="modal-name" placeholder="Elena Rostova" />
                        </div>
                        <div>
                            <x-base.label for="modal-email" required>Email</x-base.label>
                            <x-base.input id="modal-email" type="email" placeholder="elena@company.com" />
                        </div>
                        <div>
                            <x-base.label for="modal-role">Rol</x-base.label>
                            <x-base.select id="modal-role" placeholder="Seleccionar rol">
                                <option value="admin">Administrador</option>
                                <option value="editor">Editor</option>
                                <option value="viewer">Lector</option>
                            </x-base.select>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            <x-base.button type="button" variant="outline" size="sm" @click="openFormModal = false">Cancelar</x-base.button>
                            <x-base.button type="submit" size="sm" ::disabled="saving">
                                <span x-show="!saving">Crear usuario</span>
                                <span x-show="saving" x-cloak class="inline-flex items-center gap-2">
                                    <x-lucide-loader-circle class="h-4 w-4 animate-spin" />
                                    Guardando...
                                </span>
                            </x-base.button>
                        </div>
                    </form>
                </x-base.modal>
            </x-shared.component-card>
        </div>
    </div>
</x-layouts.admin>
