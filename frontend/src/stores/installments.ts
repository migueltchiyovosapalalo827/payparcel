import { defineStore } from 'pinia'
import { ref } from 'vue'
import { fetchInstallments, payInstallment } from '@/api/customer'
import { newIdempotencyKey } from '@/utils/idempotency'
import type { Installment, Payment } from '@/types/api'

export const useInstallmentsStore = defineStore('installments', () => {
  const items = ref<Installment[]>([])
  const loading = ref(false)
  const paying = ref(false)
  const error = ref<string | null>(null)

  async function load(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      const page = await fetchInstallments(1)
      items.value = page.data
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível carregar as prestações.'
    } finally {
      loading.value = false
    }
  }

  async function pay(uuid: string, paymentMethodUuid?: string): Promise<Payment> {
    paying.value = true
    error.value = null
    try {
      const payment = await payInstallment(uuid, newIdempotencyKey(), paymentMethodUuid)
      await load()
      return payment
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'O pagamento falhou.'
      throw err
    } finally {
      paying.value = false
    }
  }

  return { items, loading, paying, error, load, pay }
})
