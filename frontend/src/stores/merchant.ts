import { defineStore } from 'pinia'
import { ref } from 'vue'
import * as merchantApi from '@/api/merchant'
import { newIdempotencyKey } from '@/utils/idempotency'
import type {
  MerchantDashboard,
  MerchantMember,
  MerchantUserRole,
  Order,
  Payment,
  Product,
  Refund,
  SalesReport,
} from '@/types/api'

function asError(err: unknown, fallback: string): string {
  return err instanceof Error ? err.message : fallback
}

export const useMerchantStore = defineStore('merchant', () => {
  const dashboard = ref<MerchantDashboard | null>(null)
  const products = ref<Product[]>([])
  const orders = ref<Order[]>([])
  const currentOrder = ref<Order | null>(null)
  const payments = ref<Payment[]>([])
  const refunds = ref<Refund[]>([])
  const report = ref<SalesReport | null>(null)
  const users = ref<MerchantMember[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function loadDashboard(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      dashboard.value = await merchantApi.fetchDashboard()
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar o dashboard.')
    } finally {
      loading.value = false
    }
  }

  async function loadProducts(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      products.value = (await merchantApi.fetchProducts()).data
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar os produtos.')
    } finally {
      loading.value = false
    }
  }

  async function saveProduct(payload: {
    uuid?: string
    name: string
    description?: string | null
    price: number
    status?: string
  }): Promise<void> {
    if (payload.uuid) {
      await merchantApi.updateProduct(payload.uuid, payload)
    } else {
      await merchantApi.createProduct(payload)
    }
    await loadProducts()
  }

  async function removeProduct(uuid: string): Promise<void> {
    await merchantApi.deleteProduct(uuid)
    await loadProducts()
  }

  async function loadOrders(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      orders.value = (await merchantApi.fetchOrders()).data
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar as vendas.')
    } finally {
      loading.value = false
    }
  }

  async function loadOrder(uuid: string): Promise<void> {
    loading.value = true
    error.value = null
    try {
      currentOrder.value = await merchantApi.fetchOrder(uuid)
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar a venda.')
    } finally {
      loading.value = false
    }
  }

  async function loadPayments(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      payments.value = (await merchantApi.fetchPayments()).data
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar os pagamentos.')
    } finally {
      loading.value = false
    }
  }

  async function loadRefunds(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      refunds.value = (await merchantApi.fetchRefunds()).data
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar os reembolsos.')
    } finally {
      loading.value = false
    }
  }

  async function createRefund(paymentUuid: string, amount: number, reason?: string): Promise<void> {
    await merchantApi.requestRefund(
      { payment_uuid: paymentUuid, amount, reason },
      newIdempotencyKey(),
    )
    await loadRefunds()
  }

  async function loadReport(from: string, to: string): Promise<void> {
    loading.value = true
    error.value = null
    try {
      report.value = await merchantApi.fetchSalesReport(from, to)
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar o relatório.')
    } finally {
      loading.value = false
    }
  }

  async function loadUsers(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      users.value = await merchantApi.fetchUsers()
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar os utilizadores.')
    } finally {
      loading.value = false
    }
  }

  async function addUser(payload: {
    name: string
    email: string
    password: string
    role: MerchantUserRole
  }): Promise<void> {
    await merchantApi.createUser(payload)
    await loadUsers()
  }

  async function removeUser(uuid: string): Promise<void> {
    await merchantApi.deleteUser(uuid)
    await loadUsers()
  }

  return {
    dashboard,
    products,
    orders,
    currentOrder,
    payments,
    refunds,
    report,
    users,
    loading,
    error,
    loadDashboard,
    loadProducts,
    saveProduct,
    removeProduct,
    loadOrders,
    loadOrder,
    loadPayments,
    loadRefunds,
    createRefund,
    loadReport,
    loadUsers,
    addUser,
    removeUser,
  }
})
