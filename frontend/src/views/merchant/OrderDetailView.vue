<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { storeToRefs } from 'pinia'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useMerchantStore } from '@/stores/merchant'
import { formatDate } from '@/utils/formatDate'
import { formatMoney } from '@/utils/formatMoney'

const route = useRoute()
const store = useMerchantStore()
const { currentOrder, loading, error } = storeToRefs(store)
const uuid = computed(() => String(route.params.uuid))

onMounted(() => {
  void store.loadOrder(uuid.value)
})
</script>

<template>
  <div class="mx-auto max-w-4xl space-y-4">
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadOrder(uuid)" />
    <div v-if="loading && !currentOrder" class="h-40 animate-pulse rounded-2xl bg-slate-200" />
    <template v-else-if="currentOrder">
      <div>
        <p class="text-sm text-slate-500">{{ currentOrder.reference }}</p>
        <h1 class="text-2xl font-bold">{{ currentOrder.customer?.full_name ?? 'Venda' }}</h1>
        <div class="mt-2 flex items-center gap-2">
          <StatusBadge :status="currentOrder.status" />
          <span class="font-semibold">{{ formatMoney(currentOrder.total, currentOrder.currency) }}</span>
        </div>
      </div>
      <ul class="space-y-2 rounded-2xl bg-white p-4 ring-1 ring-slate-200">
        <li v-for="(item, index) in currentOrder.items ?? []" :key="index" class="flex justify-between text-sm">
          <span>{{ item.product_name }} × {{ item.quantity }}</span>
          <span>{{ formatMoney(item.line_total, currentOrder.currency) }}</span>
        </li>
      </ul>
      <section v-if="currentOrder.installment_plan" class="space-y-2">
        <h2 class="font-semibold">Plano {{ currentOrder.installment_plan.number_of_installments }}×</h2>
        <ul class="space-y-2">
          <li
            v-for="installment in currentOrder.installment_plan.installments ?? []"
            :key="installment.uuid"
            class="flex justify-between rounded-2xl bg-white p-4 ring-1 ring-slate-200"
          >
            <span>{{ installment.number }}ª · {{ formatDate(installment.due_date) }}</span>
            <StatusBadge :status="installment.status" />
          </li>
        </ul>
      </section>
      <section v-if="currentOrder.payments?.length" class="space-y-2">
        <h2 class="font-semibold">Pagamentos</h2>
        <ul class="space-y-2">
          <li
            v-for="payment in currentOrder.payments"
            :key="payment.uuid"
            class="flex justify-between rounded-2xl bg-white p-4 ring-1 ring-slate-200"
          >
            <span>{{ formatMoney(payment.amount, payment.currency) }}</span>
            <StatusBadge :status="payment.status" />
          </li>
        </ul>
      </section>
    </template>
  </div>
</template>
