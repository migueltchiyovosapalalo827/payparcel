import { defineStore } from 'pinia'
import { ref } from 'vue'
import * as adminApi from '@/api/admin'
import { newIdempotencyKey } from '@/utils/idempotency'
import type {
  AdminCustomer,
  AdminDashboard,
  AuditLogEntry,
  LedgerAccount,
  LedgerEntryRow,
  MerchantRecord,
  Order,
  Payment,
  ReconciliationReport,
  Refund,
  RiskAssessment,
  WebhookEvent,
} from '@/types/api'

function asError(err: unknown, fallback: string): string {
  return err instanceof Error ? err.message : fallback
}

export const useAdminStore = defineStore('admin', () => {
  const dashboard = ref<AdminDashboard | null>(null)
  const customers = ref<AdminCustomer[]>([])
  const currentCustomer = ref<AdminCustomer | null>(null)
  const merchants = ref<MerchantRecord[]>([])
  const currentMerchant = ref<MerchantRecord | null>(null)
  const orders = ref<Order[]>([])
  const currentOrder = ref<Order | null>(null)
  const payments = ref<Payment[]>([])
  const currentPayment = ref<Payment | null>(null)
  const refunds = ref<Refund[]>([])
  const riskAssessments = ref<RiskAssessment[]>([])
  const webhooks = ref<WebhookEvent[]>([])
  const auditLogs = ref<AuditLogEntry[]>([])
  const accounts = ref<LedgerAccount[]>([])
  const entries = ref<LedgerEntryRow[]>([])
  const reconciliation = ref<ReconciliationReport | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function loadDashboard(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      dashboard.value = await adminApi.fetchDashboard()
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar o dashboard.')
    } finally {
      loading.value = false
    }
  }

  async function loadCustomers(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      customers.value = (await adminApi.fetchCustomers()).data
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar os clientes.')
    } finally {
      loading.value = false
    }
  }

  async function loadCustomer(uuid: string): Promise<void> {
    loading.value = true
    error.value = null
    try {
      currentCustomer.value = await adminApi.fetchCustomer(uuid)
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar o cliente.')
    } finally {
      loading.value = false
    }
  }

  async function setCustomerStatus(uuid: string, status: string): Promise<void> {
    currentCustomer.value = await adminApi.updateCustomerStatus(uuid, status)
    await loadCustomers()
  }

  async function loadMerchants(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      merchants.value = (await adminApi.fetchMerchants()).data
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar os merchants.')
    } finally {
      loading.value = false
    }
  }

  async function loadMerchant(uuid: string): Promise<void> {
    loading.value = true
    error.value = null
    try {
      currentMerchant.value = await adminApi.fetchMerchant(uuid)
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar o merchant.')
    } finally {
      loading.value = false
    }
  }

  async function addMerchant(payload: {
    name: string
    legal_name: string
    email: string
    tax_number: string
    admin_name: string
    admin_email: string
    admin_password: string
  }): Promise<void> {
    await adminApi.createMerchant(payload)
    await loadMerchants()
  }

  async function saveMerchant(
    uuid: string,
    payload: { name?: string; legal_name?: string; status?: string },
  ): Promise<void> {
    currentMerchant.value = await adminApi.updateMerchant(uuid, payload)
    await loadMerchants()
  }

  async function loadOrders(status?: string): Promise<void> {
    loading.value = true
    error.value = null
    try {
      orders.value = (await adminApi.fetchOrders(1, status)).data
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar as orders.')
    } finally {
      loading.value = false
    }
  }

  async function loadOrder(uuid: string): Promise<void> {
    loading.value = true
    error.value = null
    try {
      currentOrder.value = await adminApi.fetchOrder(uuid)
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar a order.')
    } finally {
      loading.value = false
    }
  }

  async function approve(uuid: string): Promise<void> {
    currentOrder.value = await adminApi.approveOrder(uuid)
    await loadOrders()
  }

  async function decline(uuid: string): Promise<void> {
    currentOrder.value = await adminApi.declineOrder(uuid)
    await loadOrders()
  }

  async function loadPayments(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      payments.value = (await adminApi.fetchPayments()).data
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar os pagamentos.')
    } finally {
      loading.value = false
    }
  }

  async function loadPayment(uuid: string): Promise<void> {
    loading.value = true
    error.value = null
    try {
      currentPayment.value = await adminApi.fetchPayment(uuid)
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar o pagamento.')
    } finally {
      loading.value = false
    }
  }

  async function loadRefunds(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      refunds.value = (await adminApi.fetchRefunds()).data
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar os reembolsos.')
    } finally {
      loading.value = false
    }
  }

  async function createRefund(paymentUuid: string, amount: number, reason?: string): Promise<void> {
    await adminApi.requestRefund({ payment_uuid: paymentUuid, amount, reason }, newIdempotencyKey())
    await loadRefunds()
  }

  async function loadRisk(level?: string, decision?: string): Promise<void> {
    loading.value = true
    error.value = null
    try {
      riskAssessments.value = (await adminApi.fetchRiskAssessments(1, level, decision)).data
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar as avaliações de risco.')
    } finally {
      loading.value = false
    }
  }

  async function loadWebhooks(status?: string): Promise<void> {
    loading.value = true
    error.value = null
    try {
      webhooks.value = (await adminApi.fetchWebhooks(1, status)).data
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar os webhooks.')
    } finally {
      loading.value = false
    }
  }

  async function reprocess(id: number): Promise<void> {
    await adminApi.reprocessWebhook(id)
    await loadWebhooks()
  }

  async function loadAuditLogs(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      auditLogs.value = (await adminApi.fetchAuditLogs()).data
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar a auditoria.')
    } finally {
      loading.value = false
    }
  }

  async function loadLedger(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      accounts.value = (await adminApi.fetchLedgerAccounts()).data
      reconciliation.value = await adminApi.fetchReconciliation()
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar o ledger.')
    } finally {
      loading.value = false
    }
  }

  async function loadEntries(uuid: string): Promise<void> {
    loading.value = true
    error.value = null
    try {
      entries.value = (await adminApi.fetchLedgerEntries(uuid)).data
    } catch (err) {
      error.value = asError(err, 'Não foi possível carregar o extracto.')
    } finally {
      loading.value = false
    }
  }

  return {
    dashboard,
    customers,
    currentCustomer,
    merchants,
    currentMerchant,
    orders,
    currentOrder,
    payments,
    currentPayment,
    refunds,
    riskAssessments,
    webhooks,
    auditLogs,
    accounts,
    entries,
    reconciliation,
    loading,
    error,
    loadDashboard,
    loadCustomers,
    loadCustomer,
    setCustomerStatus,
    loadMerchants,
    loadMerchant,
    addMerchant,
    saveMerchant,
    loadOrders,
    loadOrder,
    approve,
    decline,
    loadPayments,
    loadPayment,
    loadRefunds,
    createRefund,
    loadRisk,
    loadWebhooks,
    reprocess,
    loadAuditLogs,
    loadLedger,
    loadEntries,
  }
})
