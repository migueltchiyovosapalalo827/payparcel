<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import FieldLabel from '@/components/ui/FieldLabel.vue'
import { useMerchantStore } from '@/stores/merchant'
import { formatDate } from '@/utils/formatDate'
import { formatMoney } from '@/utils/formatMoney'

const store = useMerchantStore()
const { report, loading, error } = storeToRefs(store)
const from = ref(new Date(Date.now() - 30 * 24 * 60 * 60 * 1000).toISOString().slice(0, 10))
const to = ref(new Date().toISOString().slice(0, 10))

onMounted(() => {
  void store.loadReport(from.value, to.value)
})

function load(): void {
  void store.loadReport(from.value, to.value)
}
</script>

<template>
  <div class="mx-auto max-w-4xl space-y-4">
    <h1 class="text-2xl font-bold">Relatório de vendas</h1>
    <form class="flex flex-wrap items-end gap-3" @submit.prevent="load">
      <FieldLabel label="De">
        <input v-model="from" type="date" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" />
      </FieldLabel>
      <FieldLabel label="Até">
        <input v-model="to" type="date" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" />
      </FieldLabel>
      <AppButton type="submit">Actualizar</AppButton>
    </form>
    <ErrorBanner v-if="error" :message="error" retryable @retry="load" />
    <div v-if="loading && !report" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <template v-else-if="report">
      <div class="grid gap-3 sm:grid-cols-2">
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <p class="text-xs text-slate-500">Total</p>
          <p class="mt-1 text-2xl font-bold">{{ formatMoney(report.total, report.currency) }}</p>
        </div>
        <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <p class="text-xs text-slate-500">Pagamentos</p>
          <p class="mt-1 text-2xl font-bold">{{ report.payments }}</p>
        </div>
      </div>
      <ul class="space-y-2">
        <li v-for="day in report.days" :key="day.date" class="flex justify-between rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <span>{{ formatDate(day.date) }}</span>
          <span>{{ day.payments }} · {{ formatMoney(day.total, report.currency) }}</span>
        </li>
      </ul>
    </template>
  </div>
</template>
