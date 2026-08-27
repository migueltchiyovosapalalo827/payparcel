<script setup lang="ts">
import { onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { usePaymentsStore } from '@/stores/payments'
import { formatDate } from '@/utils/formatDate'
import { formatMoney } from '@/utils/formatMoney'

const store = usePaymentsStore()
const { items, loading, error } = storeToRefs(store)

onMounted(() => {
  void store.load()
})

async function openReceipt(uuid: string): Promise<void> {
  const html = await store.receipt(uuid)
  const blob = new Blob([html], { type: 'text/html' })
  const url = URL.createObjectURL(blob)
  window.open(url, '_blank', 'noopener')
}
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-4">
    <h1 class="text-2xl font-bold">Pagamentos</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.load()" />
    <div v-if="loading" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="items.length === 0" title="Ainda não há pagamentos" />
    <ul v-else class="space-y-2">
      <li
        v-for="payment in items"
        :key="payment.uuid"
        class="flex items-center justify-between gap-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200"
      >
        <div>
          <p class="font-medium">{{ formatMoney(payment.amount, payment.currency) }}</p>
          <p class="text-sm text-slate-500">
            {{ payment.order?.reference ?? 'Pagamento' }} ·
            {{ formatDate(payment.paid_at ?? payment.created_at) }}
          </p>
        </div>
        <div class="flex items-center gap-2">
          <StatusBadge :status="payment.status" />
          <button
            v-if="payment.status === 'captured' || payment.status === 'refunded'"
            type="button"
            class="text-sm font-medium underline"
            @click="openReceipt(payment.uuid)"
          >
            Recibo
          </button>
        </div>
      </li>
    </ul>
  </div>
</template>
