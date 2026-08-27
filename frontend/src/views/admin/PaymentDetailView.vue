<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { storeToRefs } from 'pinia'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAdminStore } from '@/stores/admin'
import { formatDate } from '@/utils/formatDate'
import { formatMoney } from '@/utils/formatMoney'

const route = useRoute()
const store = useAdminStore()
const { currentPayment, loading, error } = storeToRefs(store)
const uuid = computed(() => String(route.params.uuid))

onMounted(() => {
  void store.loadPayment(uuid.value)
})
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-4">
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadPayment(uuid)" />
    <div v-if="loading && !currentPayment" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <template v-else-if="currentPayment">
      <h1 class="text-2xl font-bold">{{ formatMoney(currentPayment.amount, currentPayment.currency) }}</h1>
      <StatusBadge :status="currentPayment.status" />
      <p class="text-sm text-slate-500">{{ currentPayment.order?.reference }} · {{ currentPayment.customer?.full_name }}</p>
      <section v-if="currentPayment.attempts?.length" class="space-y-2">
        <h2 class="font-semibold">Tentativas</h2>
        <ul class="space-y-2">
          <li
            v-for="attempt in currentPayment.attempts"
            :key="attempt.attempt_number"
            class="rounded-2xl bg-white p-4 ring-1 ring-slate-200"
          >
            <div class="flex justify-between">
              <span>#{{ attempt.attempt_number }}</span>
              <StatusBadge :status="attempt.status" />
            </div>
            <p class="mt-1 text-sm text-slate-500">{{ formatDate(attempt.attempted_at) }}</p>
            <p v-if="attempt.error_message" class="mt-1 text-sm text-red-600">{{ attempt.error_message }}</p>
          </li>
        </ul>
      </section>
    </template>
  </div>
</template>
