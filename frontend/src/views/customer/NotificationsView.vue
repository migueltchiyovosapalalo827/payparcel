<script setup lang="ts">
import { onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import { useNotificationsStore } from '@/stores/notifications'
import { formatDate } from '@/utils/formatDate'

const store = useNotificationsStore()
const { items, loading, error } = storeToRefs(store)

onMounted(() => {
  void store.load()
})
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-4">
    <h1 class="text-2xl font-bold">Notificações</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.load()" />
    <div v-if="loading && items.length === 0" class="h-24 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="items.length === 0" title="Caixa vazia" />
    <ul v-else class="space-y-2">
      <li
        v-for="item in items"
        :key="item.uuid"
        class="rounded-2xl bg-white p-4 ring-1 ring-slate-200"
        :class="item.read_at ? 'opacity-70' : ''"
      >
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-medium">{{ item.title }}</p>
            <p class="mt-1 text-sm text-slate-600">{{ item.body }}</p>
            <p class="mt-2 text-xs text-slate-400">{{ formatDate(item.created_at) }}</p>
          </div>
          <button
            v-if="!item.read_at"
            type="button"
            class="text-sm font-medium underline"
            @click="store.markRead(item.uuid)"
          >
            Marcar lida
          </button>
        </div>
      </li>
    </ul>
  </div>
</template>
