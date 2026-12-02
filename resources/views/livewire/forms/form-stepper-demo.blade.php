<div class="space-y-6">
    <!-- Step Indicators -->
    <div class="flex items-center justify-between gap-2">
        @foreach ([1 => 'Datos personales', 2 => 'Organización', 3 => 'Confirmación'] as $num => $label)
            <div class="flex flex-1 items-center gap-2">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-semibold {{ $step >= $num ? 'bg-brand-500 text-white' : 'bg-gray-200 text-gray-600 dark:bg-gray-800 dark:text-gray-400' }}">
                    {{ $num }}
                </span>
                <span class="hidden text-sm font-medium sm:inline {{ $step >= $num ? 'text-gray-800 dark:text-white' : 'text-gray-400' }}">{{ $label }}</span>
                @if ($num < 3)
                    <span class="h-0.5 flex-1 {{ $step > $num ? 'bg-brand-500' : 'bg-gray-200 dark:bg-gray-800' }}"></span>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Step Content -->
    @if ($step === 1)
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-base.label label="Nombre completo" required />
                <x-base.input wire:model="fullName" placeholder="Ej. Carlos Pérez" :error="$errors->has('fullName')" />
                @error('fullName') <p class="mt-1 text-xs text-error-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-base.label label="Correo electrónico" required />
                <x-base.input wire:model="email" type="email" placeholder="carlos@empresa.com" :error="$errors->has('email')" />
                @error('email') <p class="mt-1 text-xs text-error-500">{{ $message }}</p> @enderror
            </div>
        </div>
    @elseif ($step === 2)
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-base.label label="Empresa / Área" />
                <x-base.input wire:model="company" placeholder="Operaciones TI" />
            </div>
            <div>
                <x-base.label label="Rol" />
                <x-base.select wire:model="role" :options="['Administrador TI', 'Soporte', 'Auditor']" />
            </div>
        </div>
    @else
        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 text-sm dark:border-gray-800 dark:bg-white/[0.02]">
            <p><strong>Nombre:</strong> {{ $fullName ?: '—' }}</p>
            <p class="mt-1"><strong>Email:</strong> {{ $email ?: '—' }}</p>
            <p class="mt-1"><strong>Área / Rol:</strong> {{ $company ?: 'General' }} · {{ $role }}</p>
        </div>
    @endif

    <div class="flex justify-between">
        <x-base.button variant="outline" wire:click="prevStep" :disabled="$step === 1">Anterior</x-base.button>
        @if ($step < 3)
            <x-base.button wire:click="nextStep">Siguiente</x-base.button>
        @else
            <x-base.button wire:click="finish">Finalizar registro</x-base.button>
        @endif
    </div>
</div>
