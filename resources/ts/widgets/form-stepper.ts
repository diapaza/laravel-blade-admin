export interface FormStepperErrors {
  fullName?: string
  email?: string
  organization?: string
  role?: string
  otp?: string
  acceptTerms?: string
}

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/

export function createFormStepperWidget() {
  return {
    step: 1,
    fullName: '',
    email: '',
    organization: '',
    role: '',
    otp: '',
    acceptTerms: false,
    completed: [] as number[],
    errors: {} as FormStepperErrors,

    validateCurrentStep(): boolean {
      const errors: FormStepperErrors = {}

      if (this.step === 1) {
        if (this.fullName.trim().length < 2) {
          errors.fullName = 'Full name must be at least 2 characters.'
        }
        if (!EMAIL_PATTERN.test(this.email.trim())) {
          errors.email = 'Please enter a valid work email address.'
        }
      }

      if (this.step === 2) {
        if (this.organization.trim().length < 2) {
          errors.organization = 'Organization must be at least 2 characters.'
        }
        if (this.role.trim() === '') {
          errors.role = 'Please select a role.'
        }
      }

      if (this.step === 3) {
        if (this.otp.trim() !== '123456') {
          errors.otp = 'Invalid verification code. Please enter 123456.'
        }
      }

      this.errors = errors
      return Object.keys(errors).length === 0
    },

    nextStep(): void {
      if (!this.validateCurrentStep()) return

      if (!this.completed.includes(this.step)) {
        this.completed = [...this.completed, this.step]
      }

      if (this.step < 4) {
        this.step += 1
      }
    },

    prevStep(): void {
      this.errors = {}
      if (this.step > 1) {
        this.step -= 1
      }
    },

    finish(): void {
      if (!this.acceptTerms) {
        this.errors = {
          acceptTerms: 'You must confirm the details before creating the workspace.',
        }
        return
      }

      window.$toast?.success(
        `Workspace "${this.organization.trim()}" created for ${this.fullName.trim()}!`,
      )
      this.resetWizard()
    },

    resetWizard(): void {
      this.step = 1
      this.fullName = ''
      this.email = ''
      this.organization = ''
      this.role = ''
      this.otp = ''
      this.acceptTerms = false
      this.completed = []
      this.errors = {}
    },
  }
}
