export interface PageLoaderApi {
  show(): void
  hide(): void
}

const LOADER_SELECTOR = '[data-page-loader]'
const SAFETY_TIMEOUT_MS = 8000

let safetyTimer: number | null = null

function getLoaderElement(): HTMLElement | null {
  return document.querySelector<HTMLElement>(LOADER_SELECTOR)
}

function clearSafetyTimer(): void {
  if (safetyTimer !== null) {
    window.clearTimeout(safetyTimer)
    safetyTimer = null
  }
}

export function showPageLoader(): void {
  const el = getLoaderElement()
  if (!el) return

  clearSafetyTimer()
  el.setAttribute('data-state', 'visible')
  el.setAttribute('aria-busy', 'true')

  safetyTimer = window.setTimeout(() => {
    hidePageLoader()
  }, SAFETY_TIMEOUT_MS)
}

export function hidePageLoader(): void {
  clearSafetyTimer()

  const el = getLoaderElement()
  if (el) {
    el.setAttribute('data-state', 'hidden')
    el.setAttribute('aria-busy', 'false')
  }

  window.requestAnimationFrame(() => {
    document.documentElement.removeAttribute('data-app-loading')
  })
}

function isNavigableInternalLink(anchor: HTMLAnchorElement, event: MouseEvent): boolean {
  if (event.defaultPrevented || event.button !== 0) return false
  if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return false
  if (anchor.hasAttribute('download')) return false

  const target = anchor.getAttribute('target')
  if (target && target !== '_self') return false

  const rawHref = anchor.getAttribute('href')
  if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('javascript:') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) {
    return false
  }

  let url: URL
  try {
    url = new URL(anchor.href, window.location.href)
  } catch {
    return false
  }

  if (url.origin !== window.location.origin) return false

  const isSamePage =
    url.pathname === window.location.pathname &&
    url.search === window.location.search

  return !isSamePage
}

export function initPageLoader(): void {
  window.$pageLoader = {
    show: showPageLoader,
    hide: hidePageLoader,
  }

  // Hide initial pre-paint loader once Alpine & DOM are settled
  window.requestAnimationFrame(() => {
    window.requestAnimationFrame(() => {
      hidePageLoader()
    })
  })

  // Ensure bfcache (Back/Forward) navigation never leaves the loader visible
  window.addEventListener('pageshow', () => {
    hidePageLoader()
  })

  // Show loader on internal link navigation
  document.addEventListener('click', (event: MouseEvent) => {
    const target = event.target as HTMLElement | null
    const anchor = target?.closest<HTMLAnchorElement>('a[href]')
    if (!anchor) return

    if (isNavigableInternalLink(anchor, event)) {
      showPageLoader()
    }
  })
}
