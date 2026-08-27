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

const items = computed(() => {
  if (area.value === 'merchant') {
    const merchant = [
      { to: '/merchant', label: 'Início', match: 'merchant-dashboard' },
      { to: '/merchant/orders', label: 'Vendas', match: 'merchant-orders' },
      { to: '/merchant/products', label: 'Produtos', match: 'merchant-products' },
      { to: '/merchant/reports', label: 'Relatórios', match: 'merchant-reports' },
    ]
    if (canManageUsers.value) {
      merchant[3] = { to: '/merchant/users', label: 'Equipa', match: 'merchant-users' }
    }
    return merchant
  }
  if (area.value === 'admin') {
    return [
      { to: '/admin', label: 'Início', match: 'admin-dashboard' },
      { to: '/admin/orders', label: 'Orders', match: 'admin-orders' },
      { to: '/admin/webhooks', label: 'Webhooks', match: 'admin-webhooks' },
      { to: '/admin/ledger', label: 'Ledger', match: 'admin-ledger' },
    ]
  }
  return [
    { to: '/', label: 'Início', match: 'dashboard' },
    { to: '/orders', label: 'Compras', match: 'orders' },
    { to: '/shop', label: 'Loja', match: 'shop' },
    { to: '/assistant', label: 'Ajuda', match: 'assistant' },
    { to: '/profile', label: 'Eu', match: 'profile' },
  ]
})

function isActive(name: string): boolean {
  const current = String(route.name ?? '')
  if (name === 'dashboard') {
    return current === 'dashboard'
  }
  if (name === 'shop') {
    return current === 'shop' || current === 'checkout'
  }
  if (name === 'orders') {
    return current === 'orders' || current === 'order-detail'
  }
  if (name === 'merchant-orders') {
    return current === 'merchant-orders' || current === 'merchant-order-detail'
  }
  if (name === 'admin-orders') {
    return current === 'admin-orders' || current === 'admin-order-detail'
  }
  return current === name
}
</script>

<template>
  <nav
    class="fixed inset-x-0 bottom-0 z-20 border-t border-slate-200 bg-white/95 backdrop-blur md:hidden"
    aria-label="Principal"
  >
    <ul class="grid" :class="area === 'customer' ? 'grid-cols-5' : 'grid-cols-4'">
      <li v-for="item in items" :key="item.to">
        <RouterLink
          :to="item.to"
          class="flex flex-col items-center gap-1 px-2 py-3 text-xs font-medium"
          :class="isActive(item.match) ? 'text-slate-900' : 'text-slate-500'"
        >
          {{ item.label }}
          <span
            v-if="item.match === 'profile' && unreadCount > 0"
            class="sr-only"
          >
            {{ unreadCount }} por ler
          </span>
        </RouterLink>
      </li>
    </ul>
  </nav>
</template>
