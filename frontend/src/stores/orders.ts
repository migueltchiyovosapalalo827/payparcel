import { defineStore } from 'pinia'
import { ref } from 'vue'
import { fetchOrder, fetchOrders } from '@/api/customer'
import type { Order } from '@/types/api'

export const useOrdersStore = defineStore('orders', () => {
  const items = ref<Order[]>([])
  const current = ref<Order | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function loadList(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      const page = await fetchOrders(1)
      items.value = page.data
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível carregar as compras.'
    } finally {
      loading.value = false
    }
  }

  async function loadOne(uuid: string): Promise<void> {
    loading.value = true
    error.value = null
    try {
      current.value = await fetchOrder(uuid)
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível carregar a compra.'
    } finally {
      loading.value = false
    }
  }

  return { items, current, loading, error, loadList, loadOne }
})
