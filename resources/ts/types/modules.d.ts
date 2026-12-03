declare module 'alpinejs' {
  const Alpine: import('@/types/alpine').AlpineInstance
  export default Alpine
}

declare module '@alpinejs/collapse' {
  const collapse: (alpine: import('@/types/alpine').AlpineInstance) => void
  export default collapse
}
