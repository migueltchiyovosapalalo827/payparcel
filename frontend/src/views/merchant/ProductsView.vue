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
import { formatMoney } from '@/utils/formatMoney'

const auth = useAuthStore()
const store = useMerchantStore()
const { products, loading, error } = storeToRefs(store)
const { canManageProducts } = storeToRefs(auth)

const formError = ref<string | null>(null)
const editingUuid = ref<string | null>(null)
const form = reactive({
  name: '',
  description: '',
  price: 1000,
  status: 'active',
})

onMounted(() => {
  void store.loadProducts()
})

function startEdit(uuid: string, name: string, description: string | null, price: number, status: string): void {
  editingUuid.value = uuid
  form.name = name
  form.description = description ?? ''
  form.price = price
  form.status = status
}

function resetForm(): void {
  editingUuid.value = null
  form.name = ''
  form.description = ''
  form.price = 1000
  form.status = 'active'
}

async function save(): Promise<void> {
  formError.value = null
  try {
    await store.saveProduct({
      uuid: editingUuid.value ?? undefined,
      name: form.name,
      description: form.description || null,
      price: Number(form.price),
      status: form.status,
    })
    resetForm()
  } catch (err) {
    formError.value = err instanceof Error ? err.message : 'Não foi possível guardar o produto.'
  }
}

async function remove(uuid: string): Promise<void> {
  formError.value = null
  try {
    await store.removeProduct(uuid)
  } catch (err) {
    formError.value = err instanceof Error ? err.message : 'Não foi possível remover o produto.'
  }
}
</script>

<template>
  <div class="mx-auto max-w-4xl space-y-6">
    <h1 class="text-2xl font-bold">Produtos</h1>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.loadProducts()" />
    <p v-if="formError" class="text-sm text-red-600">{{ formError }}</p>

    <form v-if="canManageProducts" class="space-y-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200" @submit.prevent="save">
      <h2 class="font-semibold">{{ editingUuid ? 'Editar produto' : 'Novo produto' }}</h2>
      <FieldLabel label="Nome">
        <input v-model="form.name" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
      </FieldLabel>
      <FieldLabel label="Descrição">
        <textarea v-model="form.description" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
      </FieldLabel>
      <FieldLabel label="Preço (cêntimos)">
        <input v-model.number="form.price" type="number" min="1" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
      </FieldLabel>
      <FieldLabel label="Estado">
        <select v-model="form.status" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="active">Activo</option>
          <option value="inactive">Inactivo</option>
        </select>
      </FieldLabel>
      <div class="flex gap-2">
        <AppButton type="submit">Guardar</AppButton>
        <AppButton v-if="editingUuid" type="button" variant="secondary" @click="resetForm">Cancelar</AppButton>
      </div>
    </form>

    <div v-if="loading && products.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="products.length === 0" title="Ainda não há produtos" />
    <ul v-else class="space-y-2">
      <li v-for="product in products" :key="product.uuid" class="flex items-center justify-between gap-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200">
        <div>
          <p class="font-medium">{{ product.name }}</p>
          <p class="text-sm text-slate-500">{{ formatMoney(product.price, product.currency) }}</p>
        </div>
        <div class="flex items-center gap-2">
          <StatusBadge :status="product.status" />
          <template v-if="canManageProducts">
            <button type="button" class="text-sm underline" @click="startEdit(product.uuid, product.name, product.description, product.price, product.status)">
              Editar
            </button>
            <button type="button" class="text-sm text-red-600 underline" @click="remove(product.uuid)">Remover</button>
          </template>
        </div>
      </li>
    </ul>
  </div>
</template>
