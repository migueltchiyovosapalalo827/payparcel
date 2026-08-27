import type {
  MerchantDashboard,
  MerchantMember,
  MerchantUserRole,
  Order,
  Paginated,
  Payment,
  Product,
  Refund,
  SalesReport,
} from '@/types/api'
import { api } from './client'
import { unwrapData, type LaravelPaginated } from './unwrap'

export async function fetchDashboard(): Promise<MerchantDashboard> {
  const { data } = await api.get<{ data: MerchantDashboard }>('/merchant/dashboard')
  return unwrapData(data)
}

export async function fetchProducts(page = 1): Promise<Paginated<Product>> {
  const { data } = await api.get<LaravelPaginated<Product>>('/merchant/products', { params: { page } })
  return { data: data.data, meta: data.meta }
}

export async function createProduct(payload: {
  name: string
  description?: string | null
  price: number
  status?: string
}): Promise<Product> {
  const { data } = await api.post<{ data: Product }>('/merchant/products', payload)
  return unwrapData(data)
}

export async function updateProduct(
  uuid: string,
  payload: { name: string; description?: string | null; price: number; status?: string },
): Promise<Product> {
  const { data } = await api.put<{ data: Product }>(`/merchant/products/${uuid}`, payload)
  return unwrapData(data)
}

export async function deleteProduct(uuid: string): Promise<void> {
  await api.delete(`/merchant/products/${uuid}`)
}

export async function fetchOrders(page = 1): Promise<Paginated<Order>> {
  const { data } = await api.get<LaravelPaginated<Order>>('/merchant/orders', { params: { page } })
  return { data: data.data, meta: data.meta }
}

export async function fetchOrder(uuid: string): Promise<Order> {
  const { data } = await api.get<{ data: Order }>(`/merchant/orders/${uuid}`)
  return unwrapData(data)
}

export async function fetchPayments(page = 1): Promise<Paginated<Payment>> {
  const { data } = await api.get<LaravelPaginated<Payment>>('/merchant/payments', { params: { page } })
  return { data: data.data, meta: data.meta }
}

export async function fetchRefunds(page = 1): Promise<Paginated<Refund>> {
  const { data } = await api.get<LaravelPaginated<Refund>>('/merchant/refunds', { params: { page } })
  return { data: data.data, meta: data.meta }
}

export async function requestRefund(
  payload: { payment_uuid: string; amount: number; reason?: string },
  idempotencyKey: string,
): Promise<Refund> {
  const { data } = await api.post<{ data: Refund }>('/merchant/refunds', payload, {
    headers: { 'Idempotency-Key': idempotencyKey },
  })
  return unwrapData(data)
}

export async function fetchSalesReport(from: string, to: string): Promise<SalesReport> {
  const { data } = await api.get<{ data: SalesReport }>('/merchant/reports/sales', { params: { from, to } })
  return unwrapData(data)
}

export async function fetchUsers(): Promise<MerchantMember[]> {
  const { data } = await api.get<{ data: MerchantMember[] }>('/merchant/users')
  return unwrapData(data)
}

export async function createUser(payload: {
  name: string
  email: string
  password: string
  role: MerchantUserRole
}): Promise<MerchantMember> {
  const { data } = await api.post<{ data: MerchantMember }>('/merchant/users', payload)
  return unwrapData(data)
}

export async function deleteUser(uuid: string): Promise<void> {
  await api.delete(`/merchant/users/${uuid}`)
}
