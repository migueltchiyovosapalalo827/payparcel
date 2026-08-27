<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAdminStore } from '@/stores/admin'
import { formatDate } from '@/utils/formatDate'

const store = useAdminStore()
const { webhooks, loading, error } = storeToRefs(store)
const actionError = ref<string | null>(null)

onMounted(() => {
  void store.loadWebhooks()
})

async function reprocess(id: number): Promise<void> {
  actionError.value = null
  try {
    await store.reprocess(id)
  } catch (err) {
    actionError.value = err instanceof Error ? err.message : 'Não foi possível reprocessar.'
  }
}
</script>

<template>
  <div class="mx-auto max-w-5xl space-y-4">
    <h1 class="text-2xl font-bold">Webhooks</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadWebhooks()" />
    <p v-if="actionError" class="text-sm text-red-600">{{ actionError }}</p>
    <div v-if="loading && webhooks.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="webhooks.length === 0" title="Sem eventos" />
    <ul v-else class="space-y-2">
      <li v-for="hook in webhooks" :key="hook.id" class="flex items-center justify-between gap-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200">
        <div>
          <p class="font-medium">{{ hook.event_type }}</p>
          <p class="text-sm text-slate-500">{{ hook.event_id }} · {{ formatDate(hook.created_at) }}</p>
          <p v-if="hook.error_message" class="text-sm text-red-600">{{ hook.error_message }}</p>
        </div>
        <div class="flex items-center gap-2">
          <StatusBadge :status="hook.status" />
          <AppButton v-if="hook.status === 'failed'" variant="secondary" @click="reprocess(hook.id)">
            Reprocessar
          </AppButton>
        </div>
      </li>
    </ul>
  </div>
</template>
