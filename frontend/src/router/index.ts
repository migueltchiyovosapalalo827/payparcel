import { createRouter, createWebHistory, type RouteRecordRaw } from 'vue-router'
import { homePathForRole, useAuthStore } from '@/stores/auth'
import type { UserRole } from '@/types/api'

const routes: RouteRecordRaw[] = [
  {
    path: '/login',
    name: 'login',
    component: () => import('@/views/auth/LoginView.vue'),
    meta: { guest: true, title: 'Entrar' },
  },
  {
    path: '/two-factor',
    name: 'two-factor',
    component: () => import('@/views/auth/TwoFactorView.vue'),
    meta: { guest: true, title: 'Verificação 2FA' },
  },
  {
    path: '/register',
    name: 'register',
    component: () => import('@/views/auth/RegisterView.vue'),
    meta: { guest: true, title: 'Criar conta' },
  },
  {
    path: '/verify-email',
    name: 'verify-email',
    component: () => import('@/views/auth/VerifyEmailView.vue'),
    meta: { guest: true, title: 'Verificar email' },
  },
  {
    path: '/forgot-password',
    name: 'forgot-password',
    component: () => import('@/views/auth/ForgotPasswordView.vue'),
    meta: { guest: true, title: 'Recuperar palavra-passe' },
  },
  {
    path: '/reset-password',
    name: 'reset-password',
    component: () => import('@/views/auth/ResetPasswordView.vue'),
    meta: { guest: true, title: 'Nova palavra-passe' },
  },
  {
    path: '/',
    component: () => import('@/components/layout/AppShell.vue'),
    meta: { requiresAuth: true, requiresRole: 'customer', area: 'customer' },
    children: [
      {
        path: '',
        name: 'dashboard',
        component: () => import('@/views/customer/DashboardView.vue'),
        meta: { title: 'Início' },
      },
      {
        path: 'orders',
        name: 'orders',
        component: () => import('@/views/customer/OrdersView.vue'),
        meta: { title: 'Compras' },
      },
      {
        path: 'orders/:uuid',
        name: 'order-detail',
        component: () => import('@/views/customer/OrderDetailView.vue'),
        meta: { title: 'Detalhe da compra' },
      },
      {
        path: 'installments',
        name: 'installments',
        component: () => import('@/views/customer/InstallmentsView.vue'),
        meta: { title: 'Prestações' },
      },
      {
        path: 'payments',
        name: 'payments',
        component: () => import('@/views/customer/PaymentsView.vue'),
        meta: { title: 'Pagamentos' },
      },
      {
        path: 'payment-methods',
        name: 'payment-methods',
        component: () => import('@/views/customer/PaymentMethodsView.vue'),
        meta: { title: 'Cartões' },
      },
      {
        path: 'notifications',
        name: 'notifications',
        component: () => import('@/views/customer/NotificationsView.vue'),
        meta: { title: 'Notificações' },
      },
      {
        path: 'profile',
        name: 'profile',
        component: () => import('@/views/customer/ProfileView.vue'),
        meta: { title: 'Perfil' },
      },
      {
        path: 'assistant',
        name: 'assistant',
        component: () => import('@/views/customer/AssistantView.vue'),
        meta: { title: 'Assistente' },
      },
      {
        path: 'shop',
        name: 'shop',
        component: () => import('@/views/customer/ShopView.vue'),
        meta: { title: 'Loja' },
      },
      {
        path: 'shop/:uuid',
        name: 'checkout',
        component: () => import('@/views/customer/CheckoutView.vue'),
        meta: { title: 'Checkout' },
      },
    ],
  },
  {
    path: '/merchant',
    component: () => import('@/components/layout/AppShell.vue'),
    meta: { requiresAuth: true, requiresRole: 'merchant_user', area: 'merchant' },
    children: [
      {
        path: '',
        name: 'merchant-dashboard',
        component: () => import('@/views/merchant/DashboardView.vue'),
        meta: { title: 'Comerciante' },
      },
      {
        path: 'products',
        name: 'merchant-products',
        component: () => import('@/views/merchant/ProductsView.vue'),
        meta: { title: 'Produtos' },
      },
      {
        path: 'orders',
        name: 'merchant-orders',
        component: () => import('@/views/merchant/OrdersView.vue'),
        meta: { title: 'Vendas' },
      },
      {
        path: 'orders/:uuid',
        name: 'merchant-order-detail',
        component: () => import('@/views/merchant/OrderDetailView.vue'),
        meta: { title: 'Detalhe da venda' },
      },
      {
        path: 'payments',
        name: 'merchant-payments',
        component: () => import('@/views/merchant/PaymentsView.vue'),
        meta: { title: 'Pagamentos' },
      },
      {
        path: 'refunds',
        name: 'merchant-refunds',
        component: () => import('@/views/merchant/RefundsView.vue'),
        meta: { title: 'Reembolsos' },
      },
      {
        path: 'reports',
        name: 'merchant-reports',
        component: () => import('@/views/merchant/ReportsView.vue'),
        meta: { title: 'Relatórios' },
      },
      {
        path: 'users',
        name: 'merchant-users',
        component: () => import('@/views/merchant/UsersView.vue'),
        meta: { title: 'Utilizadores', requiresMerchantRole: 'admin' },
      },
    ],
  },
  {
    path: '/admin',
    component: () => import('@/components/layout/AppShell.vue'),
    meta: { requiresAuth: true, requiresRole: 'admin', area: 'admin' },
    children: [
      {
        path: '',
        name: 'admin-dashboard',
        component: () => import('@/views/admin/DashboardView.vue'),
        meta: { title: 'Administração' },
      },
      {
        path: 'customers',
        name: 'admin-customers',
        component: () => import('@/views/admin/CustomersView.vue'),
        meta: { title: 'Clientes' },
      },
      {
        path: 'customers/:uuid',
        name: 'admin-customer-detail',
        component: () => import('@/views/admin/CustomerDetailView.vue'),
        meta: { title: 'Cliente' },
      },
      {
        path: 'merchants',
        name: 'admin-merchants',
        component: () => import('@/views/admin/MerchantsView.vue'),
        meta: { title: 'Merchants' },
      },
      {
        path: 'merchants/:uuid',
        name: 'admin-merchant-detail',
        component: () => import('@/views/admin/MerchantDetailView.vue'),
        meta: { title: 'Merchant' },
      },
      {
        path: 'orders',
        name: 'admin-orders',
        component: () => import('@/views/admin/OrdersView.vue'),
        meta: { title: 'Orders' },
      },
      {
        path: 'orders/:uuid',
        name: 'admin-order-detail',
        component: () => import('@/views/admin/OrderDetailView.vue'),
        meta: { title: 'Order' },
      },
      {
        path: 'payments',
        name: 'admin-payments',
        component: () => import('@/views/admin/PaymentsView.vue'),
        meta: { title: 'Pagamentos' },
      },
      {
        path: 'payments/:uuid',
        name: 'admin-payment-detail',
        component: () => import('@/views/admin/PaymentDetailView.vue'),
        meta: { title: 'Pagamento' },
      },
      {
        path: 'refunds',
        name: 'admin-refunds',
        component: () => import('@/views/admin/RefundsView.vue'),
        meta: { title: 'Reembolsos' },
      },
      {
        path: 'risk',
        name: 'admin-risk',
        component: () => import('@/views/admin/RiskView.vue'),
        meta: { title: 'Risco' },
      },
      {
        path: 'webhooks',
        name: 'admin-webhooks',
        component: () => import('@/views/admin/WebhooksView.vue'),
        meta: { title: 'Webhooks' },
      },
      {
        path: 'ledger',
        name: 'admin-ledger',
        component: () => import('@/views/admin/LedgerView.vue'),
        meta: { title: 'Ledger' },
      },
      {
        path: 'audit-logs',
        name: 'admin-audit-logs',
        component: () => import('@/views/admin/AuditLogsView.vue'),
        meta: { title: 'Auditoria' },
      },
    ],
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'not-found',
    component: () => import('@/views/shared/NotFoundView.vue'),
    meta: { title: 'Página não encontrada' },
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior() {
    return { top: 0 }
  },
})

function matchesRole(required: UserRole | UserRole[] | undefined, role: UserRole | undefined): boolean {
  if (!required) {
    return true
  }
  const allowed = Array.isArray(required) ? required : [required]
  return role !== undefined && allowed.includes(role)
}

router.beforeEach(async (to) => {
  const auth = useAuthStore()
  await auth.hydrate()

  document.title = to.meta.title ? `${to.meta.title} · PayParcel` : 'PayParcel'

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return { name: 'login', query: { returnUrl: to.fullPath } }
  }

  if (to.meta.guest && auth.isAuthenticated) {
    return homePathForRole(auth.role)
  }

  if (to.name === 'two-factor' && auth.twoFactorChallenge === null) {
    return { name: 'login' }
  }

  const required = to.matched.map((record) => record.meta.requiresRole).find((role) => role !== undefined)
  if (required && !matchesRole(required, auth.role)) {
    return homePathForRole(auth.role)
  }

  const merchantRole = to.matched
    .map((record) => record.meta.requiresMerchantRole)
    .find((role) => role !== undefined)
  if (merchantRole && auth.merchantRole !== merchantRole) {
    return '/merchant'
  }

  return true
})

export default router
