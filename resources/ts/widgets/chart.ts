export function createApexChartWidget(config: Record<string, unknown>) {
  let chartInstance: { destroy: () => void } | null = null

  return {
    async init() {
      const refs = (this as unknown as { $refs: Record<string, HTMLElement> }).$refs
      const el = refs.chartEl ?? refs.canvas ?? refs.chart
      if (!el) return

      const options = { ...config } as Record<string, any>
      options.fontFamily = options.fontFamily ?? 'Outfit, sans-serif'

      // ApexCharts needs a real JS function for radial labels; JSON cannot carry it.
      if (options.chart?.type === 'radialBar') {
        options.plotOptions = options.plotOptions ?? {}
        options.plotOptions.radialBar = options.plotOptions.radialBar ?? {}
        options.plotOptions.radialBar.dataLabels = options.plotOptions.radialBar.dataLabels ?? {}
        options.plotOptions.radialBar.dataLabels.value = {
          ...(options.plotOptions.radialBar.dataLabels.value ?? {}),
          formatter: (val: number) => `${val.toFixed(2)}%`,
        }
      }

      const { default: ApexCharts } = await import('apexcharts')
      const instance = new ApexCharts(el, options)
      chartInstance = instance
      await instance.render()
    },
    destroy() {
      chartInstance?.destroy()
      chartInstance = null
    },
  }
}
