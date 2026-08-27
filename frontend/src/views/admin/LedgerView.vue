<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import { useAdminStore } from '@/stores/admin'
import { formatDate } from '@/utils/formatDate'
import { formatMoney } from '@/utils/formatMoney'

const store = useAdminStore()
const { accounts, entries, reconciliation, loading, error } = storeToRefs(store)
const selected = ref<string | null>(null)

onMounted(() => {
  void store.loadLedger()
})

async function openAccount(uuid: string): Promise<void> {
  selected.value = uuid
  await store.loadEntries(uuid)
}
</script>

<template>
  <div class="mx-auto max-w-5xl space-y-6">
    <h1 class="text-2xl font-bold">Ledger</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadLedger()" />
    <section v-if="reconciliation" class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
      <p class="font-semibold">Reconciliação</p>
      <p class="mt-1 text-sm" :class="reconciliation.balanced ? 'text-emerald-700' : 'text-red-700'">
        {{ reconciliation.balanced ? 'Balanced' : 'Há divergências' }}
      </p>
      <p class="mt-2 text-sm text-slate-500">
        Pagamentos sem ledger: {{ reconciliation.captured_payments_missing_ledger.length }} ·
        Transacções desequilibradas: {{ reconciliation.unbalanced_transactions.length }}
      </p>
    </section>
    <div v-if="loading && accounts.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="accounts.length === 0" title="Sem contas" />
    <ul v-else class="grid gap-2 sm:grid-cols-2">
      <li v-for="account in accounts" :key="account.uuid">
        <button
          type="button"
          class="w-full rounded-2xl bg-white p-4 text-left ring-1 ring-slate-200"
          :class="selected === account.uuid ? 'ring-slate-900' : ''"
          @click="openAccount(account.uuid)"
        >
          <p class="font-medium">{{ account.type }}</p>
          <p class="text-sm text-slate-500">{{ account.owner_type }} · {{ account.currency }}</p>
        </button>
      </li>
    </ul>
    <section v-if="selected" class="space-y-2">
      <h2 class="font-semibold">Extracto</h2>
      <AppButton variant="ghost" @click="selected && openAccount(selected)">Actualizar</AppButton>
      <ul class="space-y-2">
        <li v-for="entry in entries" :key="entry.id" class="flex justify-between rounded-2xl bg-white p-4 ring-1 ring-slate-200">
          <span>{{ entry.direction }} · {{ formatDate(entry.created_at) }}</span>
          <span>{{ formatMoney(entry.amount, entry.currency) }}</span>
        </li>
      </ul>
    </section>
  </div>
</template>
