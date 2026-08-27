<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'
import { storeToRefs } from 'pinia'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAdminStore } from '@/stores/admin'
import { formatMoney } from '@/utils/formatMoney'

const store = useAdminStore()
const { orders, loading, error } = storeToRefs(store)
const status = ref('')

onMounted(() => {
  void store.loadOrders()
})

function filter(): void {
  void store.loadOrders(status.value || undefined)
}
</script>

<template>
  <div class="mx-auto max-w-5xl space-y-4">
    <h1 class="text-2xl font-bold">Orders</h1>
    <select v-model="status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" @change="filter">
      <option value="">Todas</option>
      <option value="pending_approval">A aguardar aprovação</option>
      <option value="approved">Aprovadas</option>
      <option value="declined">Recusadas</option>
    </select>
    <ErrorBanner v-if="error" :message="error" retryable @retry="filter" />
    <div v-if="loading && orders.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="orders.length === 0" title="Sem orders" />
    <ul v-else class="space-y-2">
      <li v-for="order in orders" :key="order.uuid">
        <RouterLink
          :to="{ name: 'admin-order-detail', params: { uuid: order.uuid } }"
          class="flex items-center justify-between rounded-2xl bg-white p-4 ring-1 ring-slate-200"
        >
          <div>
            <p class="font-medium">{{ order.reference }}</p>
            <p class="text-sm text-slate-500">{{ order.merchant?.name }} · {{ order.customer?.full_name }}</p>
          </div>
          <div class="text-right">
            <StatusBadge :status="order.status" />
            <p class="mt-1 font-semibold">{{ formatMoney(order.total, order.currency) }}</p>
          </div>
        </RouterLink>
      </li>
    </ul>
  </div>
</template>
