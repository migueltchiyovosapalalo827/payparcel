<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useInstallmentsStore } from '@/stores/installments'
import { formatDate } from '@/utils/formatDate'
import { formatMoney } from '@/utils/formatMoney'

const store = useInstallmentsStore()
const { items, loading, error, paying } = storeToRefs(store)
const actionError = ref<string | null>(null)

onMounted(() => {
  void store.load()
})

async function pay(uuid: string): Promise<void> {
  actionError.value = null
  try {
    await store.pay(uuid)
  } catch (err) {
    actionError.value = err instanceof Error ? err.message : 'O pagamento falhou.'
  }
}
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-4">
    <h1 class="text-2xl font-bold">Prestações</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.load()" />
    <p v-if="actionError" class="text-sm text-red-600">{{ actionError }}</p>
    <div v-if="loading && items.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="items.length === 0" title="Sem prestações" />
    <ul v-else class="space-y-2">
      <li
        v-for="item in items"
        :key="item.uuid"
        class="flex items-center justify-between gap-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200"
      >
        <div>
          <p class="font-medium">{{ item.number }}ª prestação · {{ formatMoney(item.amount) }}</p>
          <p class="text-sm text-slate-500">{{ formatDate(item.due_date) }}</p>
        </div>
        <div class="flex items-center gap-2">
          <StatusBadge :status="item.status" />
          <AppButton
            v-if="item.status === 'pending' || item.status === 'overdue'"
            :disabled="paying"
            @click="pay(item.uuid)"
          >
            Pagar
          </AppButton>
        </div>
      </li>
    </ul>
  </div>
</template>
