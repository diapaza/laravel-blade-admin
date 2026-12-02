<?php

namespace App\Livewire\Forms;

use Livewire\Component;

class FormStepperDemo extends Component
{
    public int $step = 1;

    public string $fullName = '';

    public string $email = '';

    public string $organization = '';

    public string $role = '';

    public string $otp = '';

    public bool $acceptTerms = false;

    /** @var array<int, int> */
    public array $completed = [];

    public function nextStep(): void
    {
        $this->resetErrorBag();

        if ($this->step === 1) {
            $this->validate([
                'fullName' => 'required|min:2',
                'email' => 'required|email',
            ]);
        }

        if ($this->step === 2) {
            $this->validate([
                'organization' => 'required|min:2',
                'role' => 'required',
            ]);
        }

        if ($this->step === 3) {
            $this->validate([
                'otp' => 'required|in:123456',
            ], [
                'otp.in' => 'Invalid verification code. Please enter 123456.',
            ]);
        }

        if (! in_array($this->step, $this->completed, true)) {
            $this->completed[] = $this->step;
        }

        if ($this->step < 4) {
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
        $this->validate([
            'acceptTerms' => 'accepted',
        ], [
            'acceptTerms.accepted' => 'You must confirm the details before creating the workspace.',
        ]);

        $this->dispatch('toast', type: 'success', message: "Workspace \"{$this->organization}\" created for {$this->fullName}!");
        $this->reset('fullName', 'email', 'organization', 'role', 'otp', 'acceptTerms', 'completed', 'step');
    }

    public function resetWizard(): void
    {
        $this->reset('fullName', 'email', 'organization', 'role', 'otp', 'acceptTerms', 'completed', 'step');
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.forms.form-stepper-demo');
    }
}
