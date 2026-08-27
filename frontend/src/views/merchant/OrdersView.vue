<script setup lang="ts">
import { onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { storeToRefs } from 'pinia'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useMerchantStore } from '@/stores/merchant'
import { formatMoney } from '@/utils/formatMoney'

const store = useMerchantStore()
const { orders, loading, error } = storeToRefs(store)

onMounted(() => {
  void store.loadOrders()
})
</script>

<template>
  <div class="mx-auto max-w-4xl space-y-4">
    <h1 class="text-2xl font-bold">Vendas</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadOrders()" />
    <div v-if="loading && orders.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="orders.length === 0" title="Ainda não há vendas" />
    <ul v-else class="space-y-2">
      <li v-for="order in orders" :key="order.uuid">
        <RouterLink
          :to="{ name: 'merchant-order-detail', params: { uuid: order.uuid } }"
          class="flex items-center justify-between rounded-2xl bg-white p-4 ring-1 ring-slate-200"
        >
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
  </div>
</template>
