<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import FieldLabel from '@/components/ui/FieldLabel.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAdminStore } from '@/stores/admin'

const route = useRoute()
const store = useAdminStore()
const { currentMerchant, loading, error } = storeToRefs(store)
const uuid = computed(() => String(route.params.uuid))
const name = ref('')
const legalName = ref('')
const status = ref('active')
const actionError = ref<string | null>(null)

onMounted(async () => {
  await store.loadMerchant(uuid.value)
  if (store.currentMerchant) {
    name.value = store.currentMerchant.name
    legalName.value = store.currentMerchant.legal_name
    status.value = store.currentMerchant.status
  }
})

async function save(): Promise<void> {
  actionError.value = null
  try {
    await store.saveMerchant(uuid.value, { name: name.value, legal_name: legalName.value, status: status.value })
  } catch (err) {
    actionError.value = err instanceof Error ? err.message : 'Não foi possível guardar.'
  }
}
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-4">
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadMerchant(uuid)" />
    <div v-if="loading && !currentMerchant" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <form v-else-if="currentMerchant" class="space-y-3" @submit.prevent="save">
      <h1 class="text-2xl font-bold">{{ currentMerchant.name }}</h1>
      <StatusBadge :status="currentMerchant.status" />
      <p v-if="actionError" class="text-sm text-red-600">{{ actionError }}</p>
      <FieldLabel label="Nome"><input v-model="name" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" /></FieldLabel>
      <FieldLabel label="Nome legal"><input v-model="legalName" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" /></FieldLabel>
      <FieldLabel label="Estado">
        <select v-model="status" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="pending">Pendente</option>
          <option value="active">Activo</option>
          <option value="suspended">Suspenso</option>
        </select>
      </FieldLabel>
      <AppButton type="submit">Guardar</AppButton>
    </form>
  </div>
</template>
