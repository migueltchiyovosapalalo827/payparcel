<script setup lang="ts">
import { onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { storeToRefs } from 'pinia'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAdminStore } from '@/stores/admin'

const store = useAdminStore()
const { customers, loading, error } = storeToRefs(store)

onMounted(() => {
  void store.loadCustomers()
})
</script>

<template>
  <div class="mx-auto max-w-5xl space-y-4">
    <h1 class="text-2xl font-bold">Clientes</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadCustomers()" />
    <div v-if="loading && customers.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="customers.length === 0" title="Sem clientes" />
    <ul v-else class="space-y-2">
      <li v-for="customer in customers" :key="customer.uuid">
        <RouterLink
          :to="{ name: 'admin-customer-detail', params: { uuid: customer.uuid } }"
          class="flex items-center justify-between rounded-2xl bg-white p-4 ring-1 ring-slate-200"
        >
          <div>
            <p class="font-medium">{{ customer.full_name }}</p>
            <p class="text-sm text-slate-500">{{ customer.email }}</p>
          </div>
          <StatusBadge :status="customer.status" />
        </RouterLink>
      </li>
    </ul>
  </div>
</template>
