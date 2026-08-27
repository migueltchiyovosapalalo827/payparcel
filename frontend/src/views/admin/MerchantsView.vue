<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue'
import { RouterLink } from 'vue-router'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import FieldLabel from '@/components/ui/FieldLabel.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAdminStore } from '@/stores/admin'

const store = useAdminStore()
const { merchants, loading, error } = storeToRefs(store)
const formError = ref<string | null>(null)
const form = reactive({
  name: '',
  legal_name: '',
  email: '',
  tax_number: '',
  admin_name: '',
  admin_email: '',
  admin_password: '',
})

onMounted(() => {
  void store.loadMerchants()
})

async function create(): Promise<void> {
  formError.value = null
  try {
    await store.addMerchant({ ...form })
    form.name = ''
    form.legal_name = ''
    form.email = ''
    form.tax_number = ''
    form.admin_name = ''
    form.admin_email = ''
    form.admin_password = ''
  } catch (err) {
    formError.value = err instanceof Error ? err.message : 'Não foi possível criar o merchant.'
  }
}
</script>

<template>
  <div class="mx-auto max-w-5xl space-y-6">
    <h1 class="text-2xl font-bold">Merchants</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadMerchants()" />
    <p v-if="formError" class="text-sm text-red-600">{{ formError }}</p>

    <form class="grid gap-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200 sm:grid-cols-2" @submit.prevent="create">
      <h2 class="font-semibold sm:col-span-2">Novo merchant</h2>
      <FieldLabel label="Nome"><input v-model="form.name" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" /></FieldLabel>
      <FieldLabel label="Nome legal"><input v-model="form.legal_name" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" /></FieldLabel>
      <FieldLabel label="Email"><input v-model="form.email" type="email" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" /></FieldLabel>
      <FieldLabel label="NIF"><input v-model="form.tax_number" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" /></FieldLabel>
      <FieldLabel label="Admin"><input v-model="form.admin_name" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" /></FieldLabel>
      <FieldLabel label="Email do admin"><input v-model="form.admin_email" type="email" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" /></FieldLabel>
      <FieldLabel label="Password do admin" class="sm:col-span-2">
        <input v-model="form.admin_password" type="password" minlength="8" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
      </FieldLabel>
      <div class="sm:col-span-2"><AppButton type="submit">Criar</AppButton></div>
    </form>

    <div v-if="loading && merchants.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="merchants.length === 0" title="Sem merchants" />
    <ul v-else class="space-y-2">
      <li v-for="merchant in merchants" :key="merchant.uuid">
        <RouterLink
          :to="{ name: 'admin-merchant-detail', params: { uuid: merchant.uuid } }"
          class="flex items-center justify-between rounded-2xl bg-white p-4 ring-1 ring-slate-200"
        >
          <div>
            <p class="font-medium">{{ merchant.name }}</p>
            <p class="text-sm text-slate-500">{{ merchant.email }}</p>
          </div>
          <StatusBadge :status="merchant.status" />
        </RouterLink>
      </li>
    </ul>
  </div>
</template>
