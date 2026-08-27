export type UserRole = 'customer' | 'merchant_user' | 'admin'
export type MerchantUserRole = 'admin' | 'manager' | 'operator'

export interface User {
  uuid: string
  name: string
  email: string
  role: UserRole
  status: string
  email_verified: boolean
  two_factor_enabled: boolean
  merchant?: {
    role: MerchantUserRole | null
    uuid: string | null
    name: string | null
  } | null
}

export interface TwoFactorChallenge {
  two_factor_required: boolean
  two_factor_setup_required: boolean
  challenge_id: string
  otpauth_uri: string | null
  user: { email: string; name: string }
}

export interface Paginated<T> {
  data: T[]
  meta?: {
    current_page: number
    last_page: number
    per_page: number
    total: number
  }
}

export interface Product {
  uuid: string
  name: string
  description: string | null
  price: number
  currency: string
  status: string
  merchant?: { uuid: string; name: string }
}

export interface OrderItem {
  product_name: string
  unit_price: number
  quantity: number
  line_total: number
}

export interface Installment {
  uuid: string
  number: number
  amount: number
  due_date: string
  paid_at: string | null
  status: 'pending' | 'processing' | 'paid' | 'overdue' | 'cancelled'
  plan?: { uuid: string; number_of_installments: number }
}

export interface InstallmentPlan {
  uuid: string
  number_of_installments: number
  installment_amount: number
  total_amount: number
  first_payment_at: string
  status: string
  installments?: Installment[]
}

export interface Order {
  uuid: string
  reference: string
  subtotal: number
  discount: number
  total: number
  currency: string
  status: string
  approved_at: string | null
  created_at: string | null
  items?: OrderItem[]
  installment_plan?: InstallmentPlan | null
  merchant?: { uuid: string; name: string }
  customer?: { uuid: string; full_name: string }
  payments?: Payment[]
}

export interface PaymentMethod {
  uuid: string
  brand: string
  last_four: string
  expiry_month: number
  expiry_year: number
  is_default: boolean
  status: string
}

export interface Payment {
  uuid: string
  amount: number
  currency: string
  status: string
  failure_reason: string | null
  paid_at: string | null
  created_at: string | null
  installment?: Installment | null
  order?: { uuid: string; reference: string } | null
  customer?: { uuid: string; full_name: string } | null
  attempts?: PaymentAttempt[]
}

export interface PaymentAttempt {
  attempt_number: number
  status: string
  error_code: string | null
  error_message: string | null
  attempted_at: string
}

export interface Refund {
  uuid: string
  amount: number
  currency: string
  reason: string | null
  status: string
  completed_at: string | null
  created_at: string | null
  payment?: { uuid: string; amount: number; status: string } | null
}

export interface MerchantDashboard {
  sales_captured: number
  payments_captured: number
  currency: string
  pending_orders: number
  open_refunds: number
  recent_orders: Order[]
}

export interface SalesReport {
  from: string
  to: string
  currency: string
  total: number
  payments: number
  days: { date: string; payments: number; total: number }[]
}

export interface MerchantMember {
  uuid: string
  name: string
  email: string
  role: MerchantUserRole
  status: string
}

export interface MerchantRecord {
  uuid: string
  name: string
  legal_name: string
  tax_number: string
  email: string
  phone: string | null
  status: string
  commission_rate: string | number
  created_at: string | null
}

export interface AdminCustomer {
  uuid: string
  full_name: string
  phone: string | null
  tax_number: string | null
  date_of_birth: string | null
  status: string
  email: string | null
  user_uuid: string | null
  user_status: string | null
  created_at: string | null
}

export interface AdminDashboard {
  customers: number
  merchants: number
  pending_orders: number
  captured_payments: number
  failed_webhooks: number
  currency: string
  captured_volume: number
}

export interface WebhookEvent {
  id: number
  provider: string
  event_id: string
  event_type: string
  status: string
  error_message: string | null
  processed_at: string | null
  created_at: string | null
}

export interface AuditLogEntry {
  id: number
  action: string
  entity_type: string | null
  entity_id: number | null
  old_values: Record<string, unknown> | null
  new_values: Record<string, unknown> | null
  ip_address: string | null
  created_at: string | null
  actor?: { uuid: string; name: string; email: string } | null
}

export interface LedgerAccount {
  uuid: string
  owner_type: string
  type: string
  currency: string
}

export interface LedgerEntryRow {
  id: number
  direction: string
  amount: number
  currency: string
  created_at: string
}

export interface ReconciliationReport {
  balanced: boolean
  captured_payments_missing_ledger: { uuid: string; amount: number }[]
  unbalanced_transactions: { uuid: string; debits: number; credits: number }[]
  installment_payment_mismatches: {
    order_reference: string
    installments_paid: number
    payments_captured: number
  }[]
}

export interface InboxNotification {
  uuid: string
  type: string
  channel: string
  title: string
  body: string
  payload: Record<string, unknown> | null
  read_at: string | null
  created_at: string | null
}

export interface SimulatePlan {
  number_of_installments: number
  installment_amount: number
  total: number
}

export interface DashboardData {
  next_payment: {
    uuid: string
    amount: number
    currency: string
    due_date: string
    status: string
    number: number
    order_uuid: string | null
    order_reference: string | null
    merchant_name: string | null
  } | null
  totals: { paid: number; remaining: number; currency: string }
  active_plans: number
  recent_orders: Order[]
}

export interface CustomerProfile {
  uuid: string
  full_name: string
  phone: string | null
  tax_number: string | null
  date_of_birth: string | null
  status: string
  email: string | null
  two_factor_enabled: boolean
}

export interface RiskFactor {
  code: string
  label: string
  weight: number
  contribution: number
  input: unknown
  fraud_flag?: boolean
}

export interface RiskAssessment {
  uuid: string
  score: number
  level: string
  decision: string
  factors: RiskFactor[]
  simulation: boolean
  created_at: string | null
  order?: {
    uuid: string
    reference: string
    total: number
    currency: string
    status: string
  } | null
  customer?: { uuid: string; full_name: string } | null
}

export interface AssistantReply {
  answer: string
  refused: boolean
  simulation: true
}

export interface ApiErrorBody {
  error: {
    code: string
    message: string
    details?: Record<string, string[]>
  }
}
