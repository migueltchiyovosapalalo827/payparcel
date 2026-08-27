<script setup lang="ts">
import { onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { storeToRefs } from 'pinia'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAdminStore } from '@/stores/admin'
import { formatDate } from '@/utils/formatDate'
import { formatMoney } from '@/utils/formatMoney'

const store = useAdminStore()
const { payments, loading, error } = storeToRefs(store)

onMounted(() => {
  void store.loadPayments()
})
</script>

<template>
  <div class="mx-auto max-w-5xl space-y-4">
    <h1 class="text-2xl font-bold">Pagamentos</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadPayments()" />
    <div v-if="loading && payments.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="payments.length === 0" title="Sem pagamentos" />
    <ul v-else class="space-y-2">
      <li v-for="payment in payments" :key="payment.uuid">
        <RouterLink
          :to="{ name: 'admin-payment-detail', params: { uuid: payment.uuid } }"
          class="flex items-center justify-between rounded-2xl bg-white p-4 ring-1 ring-slate-200"
        >
          <div>
            <p class="font-medium">{{ formatMoney(payment.amount, payment.currency) }}</p>
            <p class="text-sm text-slate-500">
              {{ payment.order?.reference }} · {{ formatDate(payment.paid_at ?? payment.created_at) }}
            </p>
          </div>
          <StatusBadge :status="payment.status" />
        </RouterLink>
      </li>
    </ul>
  </div>
</template>
