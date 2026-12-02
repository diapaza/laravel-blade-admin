import Swal, { type SweetAlertOptions, type SweetAlertResult } from 'sweetalert2'
import type { AlpineInstance, DialogIcon, DialogOptions } from '@/types/alpine'

export interface DialogStore {
  confirm(options: DialogOptions): Promise<boolean>
  alert(options: DialogOptions): Promise<boolean>
  prompt(options: DialogOptions): Promise<string | null>
  fire(options: DialogOptions): Promise<SweetAlertResult>
}

const animations: Record<string, string> = {
  fade: 'swal-animate-fade',
  bounce: 'swal-animate-bounce',
  slide: 'swal-animate-slide',
  zoom: 'swal-animate-zoom',
}

const customClass = {
  popup: 'swal-tailadmin-popup',
  title: 'swal-tailadmin-title',
  htmlContainer: 'swal-tailadmin-html',
  actions: 'swal-tailadmin-actions',
  confirmButton: 'swal-tailadmin-confirm',
  cancelButton: 'swal-tailadmin-cancel',
  input: 'swal-tailadmin-input',
  validationMessage: 'swal-tailadmin-validation',
  icon: 'swal-tailadmin-icon',
}

function sweetIcon(icon?: DialogIcon): SweetAlertOptions['icon'] {
  if (icon === 'danger') return 'error'
  return icon ?? 'info'
}

function buildOptions(options: DialogOptions): SweetAlertOptions {
  const destructive = options.destructive ?? false

  return {
    title: options.title,
    text: options.html ? undefined : options.description,
    html: options.html,
    icon: sweetIcon(options.icon),
    showCancelButton: options.showCancelButton ?? false,
    confirmButtonText: options.confirmLabel ?? 'OK',
    cancelButtonText: options.cancelLabel ?? 'Cancel',
    reverseButtons: true,
    buttonsStyling: false,
    focusConfirm: false,
    focusCancel: false,
    allowEscapeKey: true,
    allowOutsideClick: true,
    heightAuto: false,
    input: options.input,
    inputValue: options.initialValue,
    inputPlaceholder: options.placeholder,
    timer: options.timer,
    timerProgressBar: options.timer !== undefined,
    customClass: {
      ...customClass,
      confirmButton: destructive
        ? `${customClass.confirmButton} swal-tailadmin-confirm-danger`
        : customClass.confirmButton,
    },
    showClass: {
      popup: `swal2-show ${animations[options.animation ?? 'fade'] ?? animations.fade}`,
      backdrop: 'swal2-backdrop-show',
      icon: 'swal2-icon-show',
    },
    didOpen: () => {
      if (options.input === 'text' || options.placeholder) {
        window.setTimeout(() => {
          document.querySelector<HTMLInputElement>('.swal2-input')?.focus()
        }, 60)
      }
    },
  }
}

function isConfirmed(result: SweetAlertResult): boolean {
  return result.isConfirmed
}

export function registerDialogStore(Alpine: AlpineInstance): void {
  const store: DialogStore = {
    fire(options) {
      return Swal.fire(buildOptions(options))
    },
    async confirm(options) {
      const result = await this.fire({
        ...options,
        showCancelButton: true,
        icon: options.icon ?? 'warning',
      })

      return isConfirmed(result)
    },
    async alert(options) {
      const result = await this.fire({
        ...options,
        showCancelButton: false,
        icon: options.icon ?? 'info',
      })

      return isConfirmed(result)
    },
    async prompt(options) {
      const result = await this.fire({
        ...options,
        showCancelButton: true,
        icon: options.icon ?? 'question',
        input: 'text',
        placeholder: options.placeholder ?? '',
      })

      return result.isConfirmed ? String(result.value ?? '') : null
    },
  }

  Alpine.store('dialog', store)

  window.$dialog = {
    confirm: (options) => store.confirm(options),
    alert: (options) => store.alert(options),
    prompt: (options) => store.prompt(options),
  }
}
