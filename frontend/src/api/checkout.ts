import type { Order, Payment } from '@/types/api'
import { api } from './client'
import { unwrapData } from './unwrap'

export interface SimulatedPlan {
  number_of_installments: number
  installment_amount: number
  first_installment_amount: number
  total_amount: number
  currency: string
}

export interface SimulateResult {
  total: number
  currency: string
  plans: SimulatedPlan[]
}

export async function simulatePlans(total: number): Promise<SimulateResult> {
  const { data } = await api.get<{ data: SimulateResult }>('/checkout/simulate', {
    params: { total },
  })
  return unwrapData(data)
}

export async function createCheckoutOrder(payload: {
  merchant_uuid: string
  items: { product_uuid: string; quantity: number }[]
}): Promise<Order> {
  const { data } = await api.post<{ data: Order }>('/checkout/orders', payload)
  return unwrapData(data)
}

export async function submitCheckoutOrder(uuid: string): Promise<Order> {
  const { data } = await api.post<{ data: Order }>(`/checkout/orders/${uuid}/submit`)
  return unwrapData(data)
}

export async function cancelCheckoutOrder(uuid: string): Promise<Order> {
  const { data } = await api.post<{ data: Order }>(`/checkout/orders/${uuid}/cancel`)
  return unwrapData(data)
}

export async function confirmCheckoutOrder(
  uuid: string,
  payload: { number_of_installments: number; payment_method_uuid: string },
  idempotencyKey: string,
): Promise<Payment> {
  const { data } = await api.post<{ data: Payment }>(`/checkout/orders/${uuid}/confirm`, payload, {
    headers: { 'Idempotency-Key': idempotencyKey },
  })
  return unwrapData(data)
}
