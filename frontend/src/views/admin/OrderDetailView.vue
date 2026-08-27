<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAdminStore } from '@/stores/admin'
import { formatMoney } from '@/utils/formatMoney'

const route = useRoute()
const store = useAdminStore()
const { currentOrder, loading, error } = storeToRefs(store)
const uuid = computed(() => String(route.params.uuid))
const actionError = ref<string | null>(null)

onMounted(() => {
  void store.loadOrder(uuid.value)
})

async function approve(): Promise<void> {
  actionError.value = null
  try {
    await store.approve(uuid.value)
  } catch (err) {
    actionError.value = err instanceof Error ? err.message : 'Não foi possível aprovar.'
  }
}

async function decline(): Promise<void> {
  actionError.value = null
  try {
    await store.decline(uuid.value)
  } catch (err) {
    actionError.value = err instanceof Error ? err.message : 'Não foi possível recusar.'
  }
}
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-4">
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadOrder(uuid)" />
    <div v-if="loading && !currentOrder" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <template v-else-if="currentOrder">
      <h1 class="text-2xl font-bold">{{ currentOrder.reference }}</h1>
      <p class="text-sm text-slate-500">{{ currentOrder.merchant?.name }} · {{ currentOrder.customer?.full_name }}</p>
      <StatusBadge :status="currentOrder.status" />
      <p class="font-semibold">{{ formatMoney(currentOrder.total, currentOrder.currency) }}</p>
      <p v-if="actionError" class="text-sm text-red-600">{{ actionError }}</p>
      <div v-if="currentOrder.status === 'pending_approval'" class="flex gap-2">
        <AppButton @click="approve">Aprovar</AppButton>
        <AppButton variant="danger" @click="decline">Recusar</AppButton>
      </div>
    </template>
  </div>
</template>
