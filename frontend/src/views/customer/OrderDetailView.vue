<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useInstallmentsStore } from '@/stores/installments'
import { useOrdersStore } from '@/stores/orders'
import { formatDate } from '@/utils/formatDate'
import { formatMoney } from '@/utils/formatMoney'

const route = useRoute()
const orders = useOrdersStore()
const installments = useInstallmentsStore()
const { current, loading, error } = storeToRefs(orders)
const payingUuid = ref<string | null>(null)
const payError = ref<string | null>(null)

const uuid = computed(() => String(route.params.uuid))
const plan = computed(() => current.value?.installment_plan)

onMounted(() => {
  void orders.loadOne(uuid.value)
})

async function pay(installmentUuid: string): Promise<void> {
  payingUuid.value = installmentUuid
  payError.value = null
  try {
    await installments.pay(installmentUuid)
    await orders.loadOne(uuid.value)
  } catch (err) {
    payError.value = err instanceof Error ? err.message : 'O pagamento falhou.'
  } finally {
    payingUuid.value = null
  }
}
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-4">
    <ErrorBanner v-if="error" :message="error" retryable @retry="orders.loadOne(uuid)" />
    <div v-if="loading && !current" class="h-48 animate-pulse rounded-2xl bg-slate-200" />
    <template v-else-if="current">
      <div>
        <p class="text-sm text-slate-500">{{ current.reference }}</p>
        <h1 class="text-2xl font-bold">{{ current.merchant?.name ?? 'Compra' }}</h1>
        <div class="mt-2 flex flex-wrap items-center gap-2">
          <StatusBadge :status="current.status" />
          <span class="font-semibold">{{ formatMoney(current.total, current.currency) }}</span>
        </div>
      </div>

      <ul class="space-y-2 rounded-2xl bg-white p-4 ring-1 ring-slate-200">
        <li v-for="(item, index) in current.items" :key="index" class="flex justify-between text-sm">
          <span>{{ item.product_name }} × {{ item.quantity }}</span>
          <span>{{ formatMoney(item.line_total, current.currency) }}</span>
        </li>
      </ul>

      <section v-if="plan" class="space-y-3" data-testid="installment-plan">
        <h2 class="text-lg font-semibold">
          Plano em {{ plan.number_of_installments }}×
        </h2>
        <p v-if="payError" class="text-sm text-red-600">{{ payError }}</p>
        <ol class="space-y-2">
          <li
            v-for="installment in plan.installments ?? []"
            :key="installment.uuid"
            class="flex items-center justify-between gap-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200"
            :data-testid="`installment-${installment.number}`"
          >
            <div>
              <p class="font-medium">
                {{ installment.number }}ª · {{ formatMoney(installment.amount, current.currency) }}
              </p>
              <p class="text-sm text-slate-500">{{ formatDate(installment.due_date) }}</p>
            </div>
            <div class="flex items-center gap-2">
              <StatusBadge
                :status="installment.status"
                :data-testid="`installment-${installment.number}-status`"
              />
              <AppButton
                v-if="installment.status === 'pending' || installment.status === 'overdue'"
                :disabled="payingUuid !== null"
                data-testid="pay-installment"
                @click="pay(installment.uuid)"
              >
                {{ payingUuid === installment.uuid ? 'A pagar…' : 'Pagar' }}
              </AppButton>
            </div>
          </li>
        </ol>
      </section>
    </template>
  </div>
</template>
