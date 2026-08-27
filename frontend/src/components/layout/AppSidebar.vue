<script setup lang="ts">
import { computed } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { storeToRefs } from 'pinia'
import { useAuthStore } from '@/stores/auth'
import { useNotificationsStore } from '@/stores/notifications'

const route = useRoute()
const auth = useAuthStore()
const notifications = useNotificationsStore()
const { unreadCount } = storeToRefs(notifications)
const { canManageUsers } = storeToRefs(auth)

const area = computed(() => route.meta.area ?? 'customer')

const customerLinks = [
  { to: '/', label: 'Dashboard', name: 'dashboard' },
  { to: '/orders', label: 'Compras', name: 'orders' },
  { to: '/installments', label: 'Prestações', name: 'installments' },
  { to: '/payments', label: 'Pagamentos', name: 'payments' },
  { to: '/payment-methods', label: 'Cartões', name: 'payment-methods' },
  { to: '/shop', label: 'Loja', name: 'shop' },
  { to: '/assistant', label: 'Assistente', name: 'assistant' },
  { to: '/notifications', label: 'Notificações', name: 'notifications' },
  { to: '/profile', label: 'Perfil', name: 'profile' },
]

const merchantLinks = computed(() => {
  const links = [
    { to: '/merchant', label: 'Dashboard', name: 'merchant-dashboard' },
    { to: '/merchant/products', label: 'Produtos', name: 'merchant-products' },
    { to: '/merchant/orders', label: 'Vendas', name: 'merchant-orders' },
    { to: '/merchant/payments', label: 'Pagamentos', name: 'merchant-payments' },
    { to: '/merchant/refunds', label: 'Reembolsos', name: 'merchant-refunds' },
    { to: '/merchant/reports', label: 'Relatórios', name: 'merchant-reports' },
  ]
  if (canManageUsers.value) {
    links.push({ to: '/merchant/users', label: 'Utilizadores', name: 'merchant-users' })
  }
  return links
})

const adminLinks = [
  { to: '/admin', label: 'Dashboard', name: 'admin-dashboard' },
  { to: '/admin/customers', label: 'Clientes', name: 'admin-customers' },
  { to: '/admin/merchants', label: 'Merchants', name: 'admin-merchants' },
  { to: '/admin/orders', label: 'Orders', name: 'admin-orders' },
  { to: '/admin/payments', label: 'Pagamentos', name: 'admin-payments' },
  { to: '/admin/refunds', label: 'Reembolsos', name: 'admin-refunds' },
  { to: '/admin/webhooks', label: 'Webhooks', name: 'admin-webhooks' },
  { to: '/admin/ledger', label: 'Ledger', name: 'admin-ledger' },
  { to: '/admin/audit-logs', label: 'Auditoria', name: 'admin-audit-logs' },
  { to: '/admin/risk', label: 'Risco', name: 'admin-risk' },
]

const links = computed(() => {
  if (area.value === 'merchant') {
    return merchantLinks.value
  }
  if (area.value === 'admin') {
    return adminLinks
  }
  return customerLinks
})

const navLabel = computed(() => {
  if (area.value === 'merchant') {
    return 'Área do comerciante'
  }
  if (area.value === 'admin') {
    return 'Área de administração'
  }
  return 'Área do cliente'
})

function active(name: string): boolean {
  const current = String(route.name ?? '')
  if (name === 'orders') {
    return current === 'orders' || current === 'order-detail'
  }
  if (name === 'shop') {
    return current === 'shop' || current === 'checkout'
  }
  if (name === 'merchant-orders') {
    return current === 'merchant-orders' || current === 'merchant-order-detail'
  }
  if (name === 'admin-orders') {
    return current === 'admin-orders' || current === 'admin-order-detail'
  }
  if (name === 'admin-customers') {
    return current === 'admin-customers' || current === 'admin-customer-detail'
  }
  if (name === 'admin-merchants') {
    return current === 'admin-merchants' || current === 'admin-merchant-detail'
  }
  if (name === 'admin-payments') {
    return current === 'admin-payments' || current === 'admin-payment-detail'
  }
  return current === name
}

async function logout(): Promise<void> {
  await auth.logout()
}
</script>

<template>
  <aside class="hidden w-60 shrink-0 border-r border-slate-200 bg-white md:flex md:flex-col">
    <div class="px-6 py-6">
      <p class="text-lg font-bold tracking-tight text-slate-900">PayParcel</p>
      <p class="mt-1 truncate text-sm text-slate-500">{{ auth.user?.name }}</p>
      <p v-if="area !== 'customer'" class="mt-1 text-xs uppercase tracking-wide text-slate-400">
        {{ area === 'admin' ? 'Admin' : auth.merchantRole }}
      </p>
    </div>
    <nav class="flex-1 space-y-1 px-3" :aria-label="navLabel">
      <RouterLink
        v-for="link in links"
        :key="link.to"
        :to="link.to"
        class="flex items-center justify-between rounded-xl px-3 py-2 text-sm font-medium"
        :class="active(link.name) ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'"
      >
        <span>{{ link.label }}</span>
        <span
          v-if="link.name === 'notifications' && unreadCount > 0"
          class="rounded-full bg-amber-400 px-2 py-0.5 text-xs font-semibold text-amber-950"
        >
          {{ unreadCount }}
        </span>
      </RouterLink>
    </nav>
    <div class="border-t border-slate-100 p-3">
      <button type="button" class="w-full rounded-xl px-3 py-2 text-left text-sm text-slate-600 hover:bg-slate-100" @click="logout">
        Sair
      </button>
    </div>
  </aside>
</template>
