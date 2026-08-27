import type {
  AdminCustomer,
  AdminDashboard,
  AuditLogEntry,
  LedgerAccount,
  LedgerEntryRow,
  MerchantRecord,
  Order,
  Paginated,
  Payment,
  ReconciliationReport,
  Refund,
  RiskAssessment,
  WebhookEvent,
} from '@/types/api'
import { api } from './client'
import { unwrapData, type LaravelPaginated } from './unwrap'

export async function fetchDashboard(): Promise<AdminDashboard> {
  const { data } = await api.get<{ data: AdminDashboard }>('/admin/dashboard')
  return unwrapData(data)
}

export async function fetchCustomers(page = 1): Promise<Paginated<AdminCustomer>> {
  const { data } = await api.get<LaravelPaginated<AdminCustomer>>('/admin/customers', { params: { page } })
  return { data: data.data, meta: data.meta }
}

export async function fetchCustomer(uuid: string): Promise<AdminCustomer> {
  const { data } = await api.get<{ data: AdminCustomer }>(`/admin/customers/${uuid}`)
  return unwrapData(data)
}

export async function updateCustomerStatus(uuid: string, status: string): Promise<AdminCustomer> {
  const { data } = await api.put<{ data: AdminCustomer }>(`/admin/customers/${uuid}`, { status })
  return unwrapData(data)
}

export async function fetchMerchants(page = 1): Promise<Paginated<MerchantRecord>> {
  const { data } = await api.get<LaravelPaginated<MerchantRecord>>('/admin/merchants', { params: { page } })
  return { data: data.data, meta: data.meta }
}

export async function fetchMerchant(uuid: string): Promise<MerchantRecord> {
  const { data } = await api.get<{ data: MerchantRecord }>(`/admin/merchants/${uuid}`)
  return unwrapData(data)
}

export async function createMerchant(payload: {
  name: string
  legal_name: string
  email: string
  tax_number: string
  admin_name: string
  admin_email: string
  admin_password: string
}): Promise<MerchantRecord> {
  const { data } = await api.post<{ data: MerchantRecord }>('/admin/merchants', payload)
  return unwrapData(data)
}

export async function updateMerchant(
  uuid: string,
  payload: { name?: string; legal_name?: string; status?: string },
): Promise<MerchantRecord> {
  const { data } = await api.put<{ data: MerchantRecord }>(`/admin/merchants/${uuid}`, payload)
  return unwrapData(data)
}

export async function fetchOrders(page = 1, status?: string): Promise<Paginated<Order>> {
  const { data } = await api.get<LaravelPaginated<Order>>('/admin/orders', {
    params: { page, status },
  })
  return { data: data.data, meta: data.meta }
}

export async function fetchOrder(uuid: string): Promise<Order> {
  const { data } = await api.get<{ data: Order }>(`/admin/orders/${uuid}`)
  return unwrapData(data)
}

export async function approveOrder(uuid: string): Promise<Order> {
  const { data } = await api.post<{ data: Order }>(`/admin/orders/${uuid}/approve`)
  return unwrapData(data)
}

export async function declineOrder(uuid: string): Promise<Order> {
  const { data } = await api.post<{ data: Order }>(`/admin/orders/${uuid}/decline`)
  return unwrapData(data)
}

export async function fetchPayments(page = 1): Promise<Paginated<Payment>> {
  const { data } = await api.get<LaravelPaginated<Payment>>('/admin/payments', { params: { page } })
  return { data: data.data, meta: data.meta }
}

export async function fetchPayment(uuid: string): Promise<Payment> {
  const { data } = await api.get<{ data: Payment }>(`/admin/payments/${uuid}`)
  return unwrapData(data)
}

export async function fetchRefunds(page = 1): Promise<Paginated<Refund>> {
  const { data } = await api.get<LaravelPaginated<Refund>>('/admin/refunds', { params: { page } })
  return { data: data.data, meta: data.meta }
}

export async function requestRefund(
  payload: { payment_uuid: string; amount: number; reason?: string },
  idempotencyKey: string,
): Promise<Refund> {
  const { data } = await api.post<{ data: Refund }>('/admin/refunds', payload, {
    headers: { 'Idempotency-Key': idempotencyKey },
  })
  return unwrapData(data)
}

export async function fetchRiskAssessments(
  page = 1,
  level?: string,
  decision?: string,
): Promise<Paginated<RiskAssessment>> {
  const { data } = await api.get<LaravelPaginated<RiskAssessment>>('/admin/risk-assessments', {
    params: { page, level, decision },
  })
  return { data: data.data, meta: data.meta }
}

export async function fetchWebhooks(page = 1, status?: string): Promise<Paginated<WebhookEvent>> {
  const { data } = await api.get<LaravelPaginated<WebhookEvent>>('/admin/webhooks', {
    params: { page, status },
  })
  return { data: data.data, meta: data.meta }
}

export async function reprocessWebhook(id: number): Promise<WebhookEvent> {
  const { data } = await api.post<{ data: WebhookEvent }>(`/admin/webhooks/${id}/reprocess`)
  return unwrapData(data)
}

export async function fetchAuditLogs(page = 1): Promise<Paginated<AuditLogEntry>> {
  const { data } = await api.get<LaravelPaginated<AuditLogEntry>>('/admin/audit-logs', { params: { page } })
  return { data: data.data, meta: data.meta }
}

export async function fetchLedgerAccounts(page = 1): Promise<Paginated<LedgerAccount>> {
  const { data } = await api.get<LaravelPaginated<LedgerAccount>>('/admin/ledger/accounts', { params: { page } })
  return { data: data.data, meta: data.meta }
}

export async function fetchLedgerEntries(uuid: string, page = 1): Promise<Paginated<LedgerEntryRow>> {
  const { data } = await api.get<LaravelPaginated<LedgerEntryRow>>(`/admin/ledger/accounts/${uuid}/entries`, {
    params: { page },
  })
  return { data: data.data, meta: data.meta }
}

export async function fetchReconciliation(): Promise<ReconciliationReport> {
  const { data } = await api.get<{ data: ReconciliationReport }>('/admin/ledger/reconciliation')
  return unwrapData(data)
}
