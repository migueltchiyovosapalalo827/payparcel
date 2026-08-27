import { defineStore } from 'pinia'
import { ref } from 'vue'
import {
  confirmCheckoutOrder,
  createCheckoutOrder,
  simulatePlans,
  submitCheckoutOrder,
  type SimulatedPlan,
} from '@/api/checkout'
import { fetchCatalog } from '@/api/customer'
import { newIdempotencyKey } from '@/utils/idempotency'
import type { Payment, Product } from '@/types/api'

export const useCheckoutStore = defineStore('checkout', () => {
  const products = ref<Product[]>([])
  const plans = ref<SimulatedPlan[]>([])
  const loading = ref(false)
  const submitting = ref(false)
  const error = ref<string | null>(null)

  async function loadCatalog(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      products.value = await fetchCatalog()
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível carregar a loja.'
    } finally {
      loading.value = false
    }
  }

  async function loadPlans(total: number): Promise<void> {
    loading.value = true
    error.value = null
    try {
      const result = await simulatePlans(total)
      plans.value = result.plans
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível simular o plano.'
    } finally {
      loading.value = false
    }
  }

  async function checkout(
    product: Product,
    numberOfInstallments: number,
    paymentMethodUuid: string,
  ): Promise<{ payment: Payment; orderUuid: string }> {
    if (!product.merchant?.uuid) {
      throw new Error('O produto não tem comerciante associado.')
    }

    submitting.value = true
    error.value = null
    try {
      const order = await createCheckoutOrder({
        merchant_uuid: product.merchant.uuid,
        items: [{ product_uuid: product.uuid, quantity: 1 }],
      })
      const submitted = await submitCheckoutOrder(order.uuid)
      if (submitted.status === 'declined') {
        throw new Error(
          'A compra foi recusada pelo motor de risco (simulação educativa). Não é uma decisão de crédito real.',
        )
      }
      if (submitted.status === 'pending_approval') {
        throw new Error(
          'A compra ficou em revisão manual (simulação educativa). Um administrador pode aprová-la. Não é uma decisão de crédito real.',
        )
      }
      const payment = await confirmCheckoutOrder(
        submitted.uuid,
        { number_of_installments: numberOfInstallments, payment_method_uuid: paymentMethodUuid },
        newIdempotencyKey(),
      )
      return { payment, orderUuid: submitted.uuid }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível concluir a compra.'
      throw err
    } finally {
      submitting.value = false
    }
  }

  return { products, plans, loading, submitting, error, loadCatalog, loadPlans, checkout }
})
