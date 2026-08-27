<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import FieldLabel from '@/components/ui/FieldLabel.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAuthStore } from '@/stores/auth'
import { useMerchantStore } from '@/stores/merchant'
import { formatMoney } from '@/utils/formatMoney'

const auth = useAuthStore()
const store = useMerchantStore()
const { refunds, loading, error } = storeToRefs(store)
const { canRequestRefund } = storeToRefs(auth)
const formError = ref<string | null>(null)
const form = reactive({ payment_uuid: '', amount: 100, reason: '' })

onMounted(() => {
  void store.loadRefunds()
})

async function submit(): Promise<void> {
  formError.value = null
  try {
    await store.createRefund(form.payment_uuid, Number(form.amount), form.reason || undefined)
    form.payment_uuid = ''
    form.amount = 100
    form.reason = ''
  } catch (err) {
    formError.value = err instanceof Error ? err.message : 'Não foi possível pedir o reembolso.'
  }
}
</script>

<template>
  <div class="mx-auto max-w-4xl space-y-6">
    <h1 class="text-2xl font-bold">Reembolsos</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadRefunds()" />
    <p v-if="formError" class="text-sm text-red-600">{{ formError }}</p>

    <form v-if="canRequestRefund" class="space-y-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200" data-testid="refund-form" @submit.prevent="submit">
      <h2 class="font-semibold">Pedir reembolso</h2>
      <FieldLabel label="UUID do pagamento">
        <input v-model="form.payment_uuid" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
      </FieldLabel>
      <FieldLabel label="Montante (cêntimos)">
        <input v-model.number="form.amount" type="number" min="1" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
      </FieldLabel>
      <FieldLabel label="Motivo">
        <input v-model="form.reason" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
      </FieldLabel>
      <AppButton type="submit">Pedir</AppButton>
    </form>

    <div v-if="loading && refunds.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="refunds.length === 0" title="Ainda não há reembolsos" />
    <ul v-else class="space-y-2">
      <li v-for="refund in refunds" :key="refund.uuid" class="flex justify-between rounded-2xl bg-white p-4 ring-1 ring-slate-200">
        <div>
          <p class="font-medium">{{ formatMoney(refund.amount, refund.currency) }}</p>
          <p class="text-sm text-slate-500">{{ refund.payment?.uuid }}</p>
        </div>
        <StatusBadge :status="refund.status" />
      </li>
    </ul>
  </div>
</template>
