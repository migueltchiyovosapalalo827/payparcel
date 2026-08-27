<script setup lang="ts">
import { onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import { useAdminStore } from '@/stores/admin'
import { formatDate } from '@/utils/formatDate'

const store = useAdminStore()
const { auditLogs, loading, error } = storeToRefs(store)

onMounted(() => {
  void store.loadAuditLogs()
})
</script>

<template>
  <div class="mx-auto max-w-5xl space-y-4">
    <h1 class="text-2xl font-bold">Auditoria</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadAuditLogs()" />
    <div v-if="loading && auditLogs.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="auditLogs.length === 0" title="Sem eventos" />
    <ul v-else class="space-y-2">
      <li v-for="log in auditLogs" :key="log.id" class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
        <p class="font-medium">{{ log.action }}</p>
        <p class="text-sm text-slate-500">
          {{ log.actor?.email ?? 'sistema' }} · {{ formatDate(log.created_at) }}
        </p>
      </li>
    </ul>
  </div>
</template>
