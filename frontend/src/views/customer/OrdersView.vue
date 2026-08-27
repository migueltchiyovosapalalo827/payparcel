<script setup lang="ts">
import { onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { storeToRefs } from 'pinia'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useOrdersStore } from '@/stores/orders'
import { formatMoney } from '@/utils/formatMoney'

const orders = useOrdersStore()
const { items, loading, error } = storeToRefs(orders)

onMounted(() => {
  void orders.loadList()
})
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-4">
    <h1 class="text-2xl font-bold">Compras</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="orders.loadList()" />
    <div v-if="loading && items.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="items.length === 0" title="Ainda não tens compras" body="Visita a loja de demonstração para simular um plano.">
      <RouterLink class="font-medium underline" to="/shop">Ir à loja</RouterLink>
    </EmptyState>
    <ul v-else class="space-y-3" data-testid="orders-list">
      <li v-for="order in items" :key="order.uuid">
        <RouterLink
          :to="{ name: 'order-detail', params: { uuid: order.uuid } }"
          class="block rounded-2xl bg-white p-4 ring-1 ring-slate-200"
        >
          <div class="flex items-start justify-between gap-3">
            <div>
              <p class="font-medium">{{ order.merchant?.name ?? 'Compra' }}</p>
              <p class="text-sm text-slate-500">{{ order.reference }}</p>
            </div>
            <StatusBadge :status="order.status" />
          </div>
          <p class="mt-2 font-semibold">{{ formatMoney(order.total, order.currency) }}</p>
        </RouterLink>
      </li>
    </ul>
  </div>
</template>
