import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import {
  addPaymentMethod,
  fetchPaymentMethods,
  removePaymentMethod,
  setDefaultPaymentMethod,
} from '@/api/customer'
import type { PaymentMethod } from '@/types/api'

export const usePaymentMethodsStore = defineStore('paymentMethods', () => {
  const items = ref<PaymentMethod[]>([])
  const loading = ref(false)
  const saving = ref(false)
  const error = ref<string | null>(null)

  const defaultMethod = computed(() => items.value.find((method) => method.is_default) ?? items.value[0] ?? null)

  async function load(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      items.value = await fetchPaymentMethods()
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível carregar os cartões.'
    } finally {
      loading.value = false
    }
  }

  async function add(payload: {
    last_four: string
    brand: 'visa' | 'mastercard' | 'amex'
    expiry_month: number
    expiry_year: number
  }): Promise<void> {
    saving.value = true
    error.value = null
    try {
      await addPaymentMethod({
        ...payload,
        provider_token: `tok_fake_pwa_${Date.now()}_${payload.last_four}`,
      })
      await load()
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível adicionar o cartão.'
      throw err
    } finally {
      saving.value = false
    }
  }

  async function remove(uuid: string): Promise<void> {
    saving.value = true
    error.value = null
    try {
      await removePaymentMethod(uuid)
      await load()
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível remover o cartão.'
      throw err
    } finally {
      saving.value = false
    }
  }

  async function makeDefault(uuid: string): Promise<void> {
    saving.value = true
    error.value = null
    try {
      await setDefaultPaymentMethod(uuid)
      await load()
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível definir o cartão.'
      throw err
    } finally {
      saving.value = false
    }
  }

  return { items, loading, saving, error, defaultMethod, load, add, remove, makeDefault }
})
