import type {
  AssistantReply,
  CustomerProfile,
  DashboardData,
  InboxNotification,
  Installment,
  Order,
  Paginated,
  Payment,
  PaymentMethod,
  Product,
} from '@/types/api'
import { api } from './client'
import { unwrapData, type LaravelPaginated } from './unwrap'

export async function fetchDashboard(): Promise<DashboardData> {
  const { data } = await api.get<{ data: DashboardData }>('/customer/dashboard')
  return unwrapData(data)
}

export async function fetchProfile(): Promise<CustomerProfile> {
  const { data } = await api.get<{ data: CustomerProfile }>('/customer/profile')
  return unwrapData(data)
}

export async function updateProfile(payload: {
  full_name?: string
  phone?: string | null
  tax_number?: string | null
}): Promise<CustomerProfile> {
  const { data } = await api.put<{ data: CustomerProfile }>('/customer/profile', payload)
  return unwrapData(data)
}

export async function fetchOrders(page = 1): Promise<Paginated<Order>> {
  const { data } = await api.get<LaravelPaginated<Order>>('/customer/orders', { params: { page } })
  return { data: data.data, meta: data.meta }
}

export async function fetchOrder(uuid: string): Promise<Order> {
  const { data } = await api.get<{ data: Order }>(`/customer/orders/${uuid}`)
  return unwrapData(data)
}

export async function fetchInstallments(page = 1): Promise<Paginated<Installment>> {
  const { data } = await api.get<LaravelPaginated<Installment>>('/customer/installments', {
    params: { page },
  })
  return { data: data.data, meta: data.meta }
}

export async function payInstallment(
  uuid: string,
  idempotencyKey: string,
  paymentMethodUuid?: string,
): Promise<Payment> {
  const { data } = await api.post<{ data: Payment }>(
    `/customer/installments/${uuid}/pay`,
    paymentMethodUuid ? { payment_method_uuid: paymentMethodUuid } : {},
    { headers: { 'Idempotency-Key': idempotencyKey } },
  )
  return unwrapData(data)
}

export async function fetchPayments(page = 1): Promise<Paginated<Payment>> {
  const { data } = await api.get<LaravelPaginated<Payment>>('/customer/payments', { params: { page } })
  return { data: data.data, meta: data.meta }
}

export async function fetchReceiptHtml(uuid: string): Promise<string> {
  const { data } = await api.get<string>(`/customer/payments/${uuid}/receipt`, {
    responseType: 'text',
  })
  return data
}

export async function fetchPaymentMethods(): Promise<PaymentMethod[]> {
  const { data } = await api.get<{ data: PaymentMethod[] }>('/customer/payment-methods')
  return unwrapData(data)
}

export async function addPaymentMethod(payload: {
  provider_token: string
  brand: 'visa' | 'mastercard' | 'amex'
  last_four: string
  expiry_month: number
  expiry_year: number
}): Promise<PaymentMethod> {
  const { data } = await api.post<{ data: PaymentMethod }>('/customer/payment-methods', payload)
  return unwrapData(data)
}

export async function removePaymentMethod(uuid: string): Promise<void> {
  await api.delete(`/customer/payment-methods/${uuid}`)
}

export async function setDefaultPaymentMethod(uuid: string): Promise<PaymentMethod> {
  const { data } = await api.put<{ data: PaymentMethod }>(`/customer/payment-methods/${uuid}/default`)
  return unwrapData(data)
}

export async function fetchNotifications(page = 1): Promise<Paginated<InboxNotification>> {
  const { data } = await api.get<LaravelPaginated<InboxNotification>>('/customer/notifications', {
    params: { page },
  })
  return { data: data.data, meta: data.meta }
}

export async function markNotificationRead(uuid: string): Promise<InboxNotification> {
  const { data } = await api.put<{ data: InboxNotification }>(`/customer/notifications/${uuid}/read`)
  return unwrapData(data)
}

export async function fetchVapidPublicKey(): Promise<string | null> {
  const { data } = await api.get<{ data: { public_key: string | null } }>(
    '/customer/push/vapid-public-key',
  )
  return unwrapData(data).public_key
}

export async function subscribeToPush(subscription: {
  endpoint: string
  keys: { p256dh: string; auth: string }
}): Promise<void> {
  await api.post('/customer/push/subscriptions', subscription)
}

export async function unsubscribeFromPush(endpoint: string): Promise<void> {
  await api.delete('/customer/push/subscriptions', { data: { endpoint } })
}

export async function fetchCatalog(): Promise<Product[]> {
  const { data } = await api.get<{ data: Product[] }>('/checkout/catalog')
  return unwrapData(data)
}

export async function askAssistant(question: string): Promise<AssistantReply> {
  const { data } = await api.post<{ data: AssistantReply }>('/customer/assistant', { question })
  return unwrapData(data)
}
