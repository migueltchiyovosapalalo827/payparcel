<script setup lang="ts">
import { onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import SimulationBanner from '@/components/ui/SimulationBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAuthStore } from '@/stores/auth'
import { useDashboardStore } from '@/stores/dashboard'
import { formatDate } from '@/utils/formatDate'
import { formatMoney } from '@/utils/formatMoney'

const auth = useAuthStore()
const dashboard = useDashboardStore()
const { data, loading, error } = storeToRefs(dashboard)

onMounted(() => {
  void dashboard.load()
})
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-6">
    <div>
      <p class="text-sm text-slate-500">Olá</p>
      <h1 class="text-2xl font-bold text-slate-900" data-testid="dashboard-greeting">
        {{ auth.user?.name }}
      </h1>
    </div>

    <SimulationBanner />
    <p class="text-sm">
      <RouterLink class="font-medium underline" to="/assistant">Perguntar ao assistente sobre as tuas prestações</RouterLink>
    </p>

    <ErrorBanner v-if="error" :message="error" retryable @retry="dashboard.load()" />

    <div v-if="loading && !data" class="h-40 animate-pulse rounded-2xl bg-slate-200" />

    <section v-else-if="data" class="space-y-6">
      <div class="rounded-2xl bg-slate-900 p-6 text-white shadow-sm">
        <p class="text-sm text-slate-300">Próximo pagamento</p>
        <template v-if="data.next_payment">
          <p class="mt-2 text-4xl font-bold" data-testid="next-payment-amount">
            {{ formatMoney(data.next_payment.amount, data.next_payment.currency) }}
          </p>
          <p class="mt-1 text-sm text-slate-300">
            {{ formatDate(data.next_payment.due_date) }}
            <span v-if="data.next_payment.merchant_name"> · {{ data.next_payment.merchant_name }}</span>
          </p>
          <RouterLink
            :to="{ name: 'order-detail', params: { uuid: data.next_payment.order_uuid } }"
            class="mt-4 inline-block"
          >
            <AppButton data-testid="pay-now">Pagar agora</AppButton>
          </RouterLink>
        </template>
        <p v-else class="mt-2 text-lg">Não tens prestações pendentes.</p>
      </div>

      <div class="grid grid-cols-3 gap-3">
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <p class="text-xs text-slate-500">Pago</p>
          <p class="mt-1 font-semibold">{{ formatMoney(data.totals.paid, data.totals.currency) }}</p>
        </div>
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <p class="text-xs text-slate-500">Por pagar</p>
          <p class="mt-1 font-semibold">{{ formatMoney(data.totals.remaining, data.totals.currency) }}</p>
        </div>
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <p class="text-xs text-slate-500">Planos</p>
          <p class="mt-1 font-semibold">{{ data.active_plans }}</p>
        </div>
      </div>

      <section>
        <div class="mb-3 flex items-center justify-between">
          <h2 class="text-lg font-semibold">Minhas compras</h2>
          <RouterLink class="text-sm font-medium underline" to="/orders">Ver todas</RouterLink>
        </div>
        <ul class="space-y-3">
          <li
            v-for="order in data.recent_orders"
            :key="order.uuid"
            class="rounded-2xl bg-white p-4 ring-1 ring-slate-200"
          >
            <RouterLink :to="{ name: 'order-detail', params: { uuid: order.uuid } }" class="block">
              <div class="flex items-start justify-between gap-3">
                <div>
                  <p class="font-medium">{{ order.merchant?.name ?? order.reference }}</p>
                  <p class="text-sm text-slate-500">{{ order.reference }}</p>
                </div>
                <StatusBadge :status="order.status" />
              </div>
              <p class="mt-2 text-sm font-semibold">{{ formatMoney(order.total, order.currency) }}</p>
            </RouterLink>
          </li>
        </ul>
      </section>
    </section>
  </div>
</template>
