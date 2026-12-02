<?php

namespace App\Livewire\Forms;

use Livewire\Component;

class FormStepperDemo extends Component
{
    public int $step = 1;

    public string $fullName = '';

    public string $email = '';

    public string $company = '';

    public string $role = 'Administrador TI';

    public string $plan = 'Enterprise';

    public function nextStep(): void
    {
        if ($this->step === 1) {
            $this->validate([
                'fullName' => 'required|min:2',
                'email' => 'required|email',
            ]);
        }
        if ($this->step < 3) {
            $this->step++;
        }
    }

    public function prevStep(): void
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function finish(): void
    {
        $this->dispatch('toast', type: 'success', message: "Registro completado para {$this->fullName}.");
        $this->step = 1;
    }

    public function render()
    {
        return view('livewire.forms.form-stepper-demo');
    }
}
