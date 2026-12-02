export function createApexChartWidget(config: Record<string, unknown>) {
  let chartInstance: { render: () => void; destroy: () => void } | null = null

  return {
    async init() {
      const el = (this as unknown as { $refs: Record<string, HTMLElement> }).$refs.chartEl
      if (!el) return
      const { default: ApexCharts } = await import('apexcharts')
      chartInstance = new ApexCharts(el, config)
      chartInstance.render()
    },
    destroy() {
      chartInstance?.destroy()
      chartInstance = null
    },
  }
}
