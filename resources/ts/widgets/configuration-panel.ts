export interface ConfigurationValues {
  workspaceName: string
  domain: string
  supportEmail: string
  fiscalCloseDate: string
  description: string
  timezone: string
  language: string
  currency: string
  brandColor: string
  density: 'compact' | 'normal' | 'comfortable'
  sidebarExpandedByDefault: boolean
  showSidebarBadges: boolean
  reducedMotion: boolean
  emailOrders: boolean
  emailInventory: boolean
  emailSecurity: boolean
  pushAlerts: boolean
  weeklyDigest: boolean
  digestFrequency: string
  quietHoursStart: string
  quietHoursEnd: string
  twoFactorEnabled: boolean
  requireStrongPasswords: boolean
  sessionTimeout: number
  allowedIps: string[]
  apiKey: string
  webhookUrl: string
  webhookEvents: string[]
  sandboxMode: boolean
}

export interface ConfigurationSession {
  id: string
  device: string
  location: string
  ip: string
  lastActive: string
  current: boolean
}

export interface ConfigurationPanelConfig {
  defaults: ConfigurationValues
  sessions: ConfigurationSession[]
}

export interface PasswordValidationErrors {
  currentPassword?: string
  newPassword?: string
}

function cloneValues(values: ConfigurationValues): ConfigurationValues {
  return {
    ...values,
    allowedIps: [...values.allowedIps],
    webhookEvents: [...values.webhookEvents],
  }
}

function randomHex(byteLength: number): string {
  const bytes = new Uint8Array(byteLength)
  window.crypto.getRandomValues(bytes)
  return Array.from(bytes, (b) => b.toString(16).padStart(2, '0')).join('')
}

export function createConfigurationPanelWidget(config: ConfigurationPanelConfig) {
  const initialDefaults = cloneValues(config.defaults)
  const initialSessions = config.sessions.map((s) => ({ ...s }))

  return {
    activeTab: 'general',
    isDirty: false,
    values: cloneValues(initialDefaults),
    sessions: initialSessions.map((s) => ({ ...s })),
    currentPassword: '',
    newPassword: '',
    passwordErrors: {} as PasswordValidationErrors,

    get securityScore(): number {
      let score = 25
      if (this.values.twoFactorEnabled) score += 35
      if (this.values.requireStrongPasswords) score += 20
      if (this.values.allowedIps.length > 0) score += 20
      return score
    },

    markDirty(): void {
      this.isDirty = true
    },

    setDensity(density: ConfigurationValues['density']): void {
      this.values.density = density
      this.isDirty = true
    },

    save(): void {
      this.isDirty = false
      window.$toast?.success('Configuración guardada correctamente.')
    },

    exportJson(): void {
      const payload = {
        general: {
          workspaceName: this.values.workspaceName,
          domain: this.values.domain,
          supportEmail: this.values.supportEmail,
          fiscalCloseDate: this.values.fiscalCloseDate,
          description: this.values.description,
          timezone: this.values.timezone,
          language: this.values.language,
          currency: this.values.currency,
          brandColor: this.values.brandColor,
        },
        appearance: {
          density: this.values.density,
          sidebarExpandedByDefault: this.values.sidebarExpandedByDefault,
          showSidebarBadges: this.values.showSidebarBadges,
          reducedMotion: this.values.reducedMotion,
        },
        notifications: {
          emailOrders: this.values.emailOrders,
          emailInventory: this.values.emailInventory,
          emailSecurity: this.values.emailSecurity,
          pushAlerts: this.values.pushAlerts,
          weeklyDigest: this.values.weeklyDigest,
          digestFrequency: this.values.digestFrequency,
          quietHoursStart: this.values.quietHoursStart,
          quietHoursEnd: this.values.quietHoursEnd,
        },
        security: {
          twoFactorEnabled: this.values.twoFactorEnabled,
          requireStrongPasswords: this.values.requireStrongPasswords,
          sessionTimeout: this.values.sessionTimeout,
          allowedIps: [...this.values.allowedIps],
        },
        integrations: {
          apiKey: this.values.apiKey,
          webhookUrl: this.values.webhookUrl,
          webhookEvents: [...this.values.webhookEvents],
          sandboxMode: this.values.sandboxMode,
        },
      }

      const blob = new Blob([JSON.stringify(payload, null, 2)], { type: 'application/json' })
      const url = URL.createObjectURL(blob)
      const link = document.createElement('a')
      link.href = url
      link.download = 'tailadmin-configuration.json'
      document.body.appendChild(link)
      link.click()
      document.body.removeChild(link)
      URL.revokeObjectURL(url)

      window.$toast?.info('Archivo tailadmin-configuration.json descargado.')
    },

    regenerateApiKey(): void {
      this.values.apiKey = `ta_live_${randomHex(10)}`
      this.isDirty = true
      window.$toast?.success('Nueva API Key generada. Recuerda guardar los cambios.')
    },

    updatePassword(): void {
      const errors: PasswordValidationErrors = {}
      if (this.currentPassword.trim() === '') {
        errors.currentPassword = 'Ingresa tu contraseña actual.'
      }
      if (this.newPassword.length < 8) {
        errors.newPassword = 'La nueva contraseña debe tener al menos 8 caracteres.'
      }

      this.passwordErrors = errors
      if (Object.keys(errors).length > 0) return

      this.currentPassword = ''
      this.newPassword = ''
      window.$toast?.success('Contraseña actualizada correctamente.')
    },

    revokeSession(id: string): void {
      this.sessions = this.sessions.filter((session) => session.id !== id)
      window.$toast?.info('Sesión remota cerrada correctamente.')
    },

    resetDefaults(): void {
      this.values = cloneValues(initialDefaults)
      this.sessions = initialSessions.map((s) => ({ ...s }))
      this.isDirty = false
      window.$toast?.warning('Configuración restablecida a los valores predeterminados.')
    },
  }
}
