import { defineStore } from 'pinia'
import { ref } from 'vue'
import { fetchDashboard } from '@/api/customer'
import type { DashboardData } from '@/types/api'

export const useDashboardStore = defineStore('dashboard', () => {
  const data = ref<DashboardData | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function load(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      data.value = await fetchDashboard()
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível carregar o dashboard.'
    } finally {
      loading.value = false
    }
  }

  return { data, loading, error, load }
})
