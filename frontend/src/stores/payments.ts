import { defineStore } from 'pinia'
import { ref } from 'vue'
import { fetchPayments, fetchReceiptHtml } from '@/api/customer'
import type { Payment } from '@/types/api'

export const usePaymentsStore = defineStore('payments', () => {
  const items = ref<Payment[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function load(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      items.value = (await fetchPayments(1)).data
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível carregar os pagamentos.'
    } finally {
      loading.value = false
    }
  }

  async function receipt(uuid: string): Promise<string> {
    return fetchReceiptHtml(uuid)
  }

  return { items, loading, error, load, receipt }
})
