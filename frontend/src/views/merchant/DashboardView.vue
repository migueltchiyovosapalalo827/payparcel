<script setup lang="ts">
import { onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { storeToRefs } from 'pinia'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAuthStore } from '@/stores/auth'
import { useMerchantStore } from '@/stores/merchant'
import { formatMoney } from '@/utils/formatMoney'

const auth = useAuthStore()
const store = useMerchantStore()
const { dashboard, loading, error } = storeToRefs(store)

onMounted(() => {
  void store.loadDashboard()
})
</script>

<template>
  <div class="mx-auto max-w-4xl space-y-6">
    <div>
      <p class="text-sm text-slate-500">{{ auth.user?.merchant?.name }}</p>
      <h1 class="text-2xl font-bold" data-testid="merchant-dashboard">{{ auth.user?.name }}</h1>
    </div>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadDashboard()" />
    <div v-if="loading && !dashboard" class="h-40 animate-pulse rounded-2xl bg-slate-200" />
    <template v-else-if="dashboard">
      <div class="grid gap-3 sm:grid-cols-4">
        <div class="rounded-2xl bg-slate-900 p-4 text-white">
          <p class="text-xs text-slate-300">Vendas capturadas</p>
          <p class="mt-2 text-2xl font-bold">{{ formatMoney(dashboard.sales_captured, dashboard.currency) }}</p>
        </div>
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <p class="text-xs text-slate-500">Pagamentos</p>
          <p class="mt-2 text-2xl font-bold">{{ dashboard.payments_captured }}</p>
        </div>
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <p class="text-xs text-slate-500">Pendentes</p>
          <p class="mt-2 text-2xl font-bold">{{ dashboard.pending_orders }}</p>
        </div>
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <p class="text-xs text-slate-500">Reembolsos abertos</p>
          <p class="mt-2 text-2xl font-bold">{{ dashboard.open_refunds }}</p>
        </div>
      </div>
      <section>
        <div class="mb-3 flex items-center justify-between">
          <h2 class="text-lg font-semibold">Vendas recentes</h2>
          <RouterLink class="text-sm underline" to="/merchant/orders">Ver todas</RouterLink>
        </div>
        <ul class="space-y-2">
          <li
            v-for="order in dashboard.recent_orders"
            :key="order.uuid"
            class="rounded-2xl bg-white p-4 ring-1 ring-slate-200"
          >
            <RouterLink :to="{ name: 'merchant-order-detail', params: { uuid: order.uuid } }" class="flex justify-between gap-3">
              <div>
                <p class="font-medium">{{ order.customer?.full_name ?? order.reference }}</p>
                <p class="text-sm text-slate-500">{{ order.reference }}</p>
              </div>
              <div class="text-right">
                <StatusBadge :status="order.status" />
                <p class="mt-1 font-semibold">{{ formatMoney(order.total, order.currency) }}</p>
              </div>
            </RouterLink>
          </li>
        </ul>
      </section>
    </template>
  </div>
</template>
