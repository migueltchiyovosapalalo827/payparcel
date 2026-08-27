<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useForm } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import { storeToRefs } from 'pinia'
import { z } from 'zod'
import AppButton from '@/components/ui/AppButton.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import FieldLabel from '@/components/ui/FieldLabel.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { usePaymentMethodsStore } from '@/stores/paymentMethods'

const store = usePaymentMethodsStore()
const { items, loading, saving, error } = storeToRefs(store)
const showForm = ref(false)

const schema = toTypedSchema(
  z.object({
    brand: z.enum(['visa', 'mastercard', 'amex']),
    last_four: z.string().regex(/^\d{4}$/, 'Quatro dígitos'),
    expiry_month: z.coerce.number().min(1).max(12),
    expiry_year: z.coerce.number().min(new Date().getFullYear()),
  }),
)

const { defineField, errors, handleSubmit, resetForm } = useForm({
  validationSchema: schema,
  initialValues: {
    brand: 'visa',
    last_four: '4242',
    expiry_month: 12,
    expiry_year: new Date().getFullYear() + 3,
  },
})

const [brand, brandAttrs] = defineField('brand')
const [lastFour, lastFourAttrs] = defineField('last_four')
const [expiryMonth, expiryMonthAttrs] = defineField('expiry_month')
const [expiryYear, expiryYearAttrs] = defineField('expiry_year')

onMounted(() => {
  void store.load()
})

const onSubmit = handleSubmit(async (values) => {
  await store.add({
    brand: values.brand,
    last_four: values.last_four,
    expiry_month: values.expiry_month,
    expiry_year: values.expiry_year,
  })
  showForm.value = false
  resetForm()
})
</script>

<template>
  <div class="mx-auto max-w-3xl space-y-4">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Cartões</h1>
      <AppButton variant="secondary" @click="showForm = !showForm">Adicionar</AppButton>
    </div>
    <p class="text-sm text-slate-500">
      Sandbox: usa os últimos 4 dígitos <strong>4242</strong> para um pagamento com sucesso. O cartão é tokenizado
      — o PAN nunca é enviado.
    </p>
    <ErrorBanner v-if="error" :message="error" retryable @retry="store.load()" />

    <form v-if="showForm" class="space-y-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200" @submit.prevent="onSubmit">
      <FieldLabel label="Bandeira" :error="errors.brand">
        <select v-model="brand" v-bind="brandAttrs" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
          <option value="visa">Visa</option>
          <option value="mastercard">Mastercard</option>
          <option value="amex">Amex</option>
        </select>
      </FieldLabel>
      <FieldLabel label="Últimos 4 dígitos" :error="errors.last_four">
        <input
          v-model="lastFour"
          v-bind="lastFourAttrs"
          inputmode="numeric"
          maxlength="4"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <div class="grid grid-cols-2 gap-3">
        <FieldLabel label="Mês" :error="errors.expiry_month">
          <input
            v-model="expiryMonth"
            v-bind="expiryMonthAttrs"
            type="number"
            min="1"
            max="12"
            class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
          />
        </FieldLabel>
        <FieldLabel label="Ano" :error="errors.expiry_year">
          <input
            v-model="expiryYear"
            v-bind="expiryYearAttrs"
            type="number"
            class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
          />
        </FieldLabel>
      </div>
      <AppButton type="submit" :disabled="saving">Guardar cartão</AppButton>
    </form>

    <div v-if="loading && items.length === 0" class="h-24 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState v-else-if="items.length === 0" title="Nenhum cartão" body="Adiciona um cartão de teste para pagar prestações." />
    <ul v-else class="space-y-2">
      <li
        v-for="method in items"
        :key="method.uuid"
        class="flex items-center justify-between gap-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200"
      >
        <div>
          <p class="font-medium capitalize">{{ method.brand }} •••• {{ method.last_four }}</p>
          <p class="text-sm text-slate-500">{{ method.expiry_month }}/{{ method.expiry_year }}</p>
        </div>
        <div class="flex items-center gap-2">
          <StatusBadge v-if="method.is_default" status="active" />
          <AppButton v-if="!method.is_default" variant="ghost" :disabled="saving" @click="store.makeDefault(method.uuid)">
            Definir default
          </AppButton>
          <AppButton variant="danger" :disabled="saving" @click="store.remove(method.uuid)">Remover</AppButton>
        </div>
      </li>
    </ul>
  </div>
</template>
