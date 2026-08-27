<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import FieldLabel from '@/components/ui/FieldLabel.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAuthStore } from '@/stores/auth'
import { useMerchantStore } from '@/stores/merchant'
import type { MerchantUserRole } from '@/types/api'

const auth = useAuthStore()
const store = useMerchantStore()
const { users, loading, error } = storeToRefs(store)
const formError = ref<string | null>(null)
const form = reactive({
  name: '',
  email: '',
  password: '',
  role: 'operator' as MerchantUserRole,
})

onMounted(() => {
  void store.loadUsers()
})

async function add(): Promise<void> {
  formError.value = null
  try {
    await store.addUser({ ...form })
    form.name = ''
    form.email = ''
    form.password = ''
    form.role = 'operator'
  } catch (err) {
    formError.value = err instanceof Error ? err.message : 'Não foi possível criar o utilizador.'
  }
}

async function remove(uuid: string): Promise<void> {
  formError.value = null
  try {
    await store.removeUser(uuid)
  } catch (err) {
    formError.value = err instanceof Error ? err.message : 'Não foi possível remover o utilizador.'
  }
}
</script>

<template>
  <div class="mx-auto max-w-4xl space-y-6">
    <h1 class="text-2xl font-bold">Utilizadores</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadUsers()" />
    <p v-if="formError" class="text-sm text-red-600">{{ formError }}</p>

    <form class="space-y-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200" @submit.prevent="add">
      <h2 class="font-semibold">Novo utilizador</h2>
      <FieldLabel label="Nome">
        <input v-model="form.name" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
      </FieldLabel>
      <FieldLabel label="Email">
        <input v-model="form.email" type="email" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
      </FieldLabel>
      <FieldLabel label="Palavra-passe">
        <input v-model="form.password" type="password" minlength="8" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
      </FieldLabel>
      <FieldLabel label="Papel">
        <select v-model="form.role" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="operator">Operador</option>
          <option value="manager">Gestor</option>
          <option value="admin">Admin</option>
        </select>
      </FieldLabel>
      <AppButton type="submit">Criar</AppButton>
    </form>

    <div v-if="loading && users.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="users.length === 0" title="Sem utilizadores" />
    <ul v-else class="space-y-2">
      <li v-for="member in users" :key="member.uuid" class="flex items-center justify-between rounded-2xl bg-white p-4 ring-1 ring-slate-200">
        <div>
          <p class="font-medium">{{ member.name }}</p>
          <p class="text-sm text-slate-500">{{ member.email }} · {{ member.role }}</p>
        </div>
        <div class="flex items-center gap-2">
          <StatusBadge :status="member.status" />
          <button
            v-if="member.uuid !== auth.user?.uuid"
            type="button"
            class="text-sm text-red-600 underline"
            @click="remove(member.uuid)"
          >
            Remover
          </button>
        </div>
      </li>
    </ul>
  </div>
</template>
