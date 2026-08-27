<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAdminStore } from '@/stores/admin'

const route = useRoute()
const store = useAdminStore()
const { currentCustomer, loading, error } = storeToRefs(store)
const uuid = computed(() => String(route.params.uuid))
const actionError = ref<string | null>(null)

onMounted(() => {
  void store.loadCustomer(uuid.value)
})

async function setStatus(status: string): Promise<void> {
  actionError.value = null
  try {
    await store.setCustomerStatus(uuid.value, status)
  } catch (err) {
    actionError.value = err instanceof Error ? err.message : 'Não foi possível actualizar o estado.'
  }
}
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-4">
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadCustomer(uuid)" />
    <div v-if="loading && !currentCustomer" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <template v-else-if="currentCustomer">
      <h1 class="text-2xl font-bold">{{ currentCustomer.full_name }}</h1>
      <p class="text-sm text-slate-500">{{ currentCustomer.email }}</p>
      <StatusBadge :status="currentCustomer.status" />
      <p v-if="actionError" class="text-sm text-red-600">{{ actionError }}</p>
      <div class="flex flex-wrap gap-2">
        <AppButton variant="secondary" @click="setStatus('active')">Activar</AppButton>
        <AppButton variant="secondary" @click="setStatus('suspended')">Suspender</AppButton>
        <AppButton variant="danger" @click="setStatus('blocked')">Bloquear</AppButton>
      </div>
    </template>
  </div>
</template>
