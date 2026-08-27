<script setup lang="ts">
import { onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { storeToRefs } from 'pinia'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import { useAdminStore } from '@/stores/admin'
import { formatMoney } from '@/utils/formatMoney'

const store = useAdminStore()
const { dashboard, loading, error } = storeToRefs(store)

onMounted(() => {
  void store.loadDashboard()
})
</script>

<template>
  <div class="mx-auto max-w-5xl space-y-6">
    <h1 class="text-2xl font-bold" data-testid="admin-dashboard">Administração</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadDashboard()" />
    <div v-if="loading && !dashboard" class="h-40 animate-pulse rounded-2xl bg-slate-200" />
    <template v-else-if="dashboard">
      <div class="grid gap-3 sm:grid-cols-3 lg:grid-cols-6">
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <p class="text-xs text-slate-500">Clientes</p>
          <p class="mt-2 text-2xl font-bold">{{ dashboard.customers }}</p>
        </div>
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <p class="text-xs text-slate-500">Merchants</p>
          <p class="mt-2 text-2xl font-bold">{{ dashboard.merchants }}</p>
        </div>
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <p class="text-xs text-slate-500">Orders pendentes</p>
          <p class="mt-2 text-2xl font-bold">{{ dashboard.pending_orders }}</p>
        </div>
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <p class="text-xs text-slate-500">Pagamentos</p>
          <p class="mt-2 text-2xl font-bold">{{ dashboard.captured_payments }}</p>
        </div>
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <p class="text-xs text-slate-500">Webhooks falhados</p>
          <p class="mt-2 text-2xl font-bold">{{ dashboard.failed_webhooks }}</p>
        </div>
        <div class="rounded-2xl bg-slate-900 p-4 text-white">
          <p class="text-xs text-slate-300">Volume capturado</p>
          <p class="mt-2 text-xl font-bold">{{ formatMoney(dashboard.captured_volume, dashboard.currency) }}</p>
        </div>
      </div>
      <div class="flex flex-wrap gap-3 text-sm">
        <RouterLink class="underline" to="/admin/orders">Orders</RouterLink>
        <RouterLink class="underline" to="/admin/webhooks">Webhooks</RouterLink>
        <RouterLink class="underline" to="/admin/ledger">Ledger</RouterLink>
        <RouterLink class="underline" to="/admin/audit-logs">Auditoria</RouterLink>
      </div>
    </template>
  </div>
</template>
