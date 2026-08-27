<script setup lang="ts">
import { ref } from 'vue'
import { useForm } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'
import { forgotPassword } from '@/api/auth'
import { ApiError } from '@/api/client'
import AuthCard from '@/components/layout/AuthCard.vue'
import AppButton from '@/components/ui/AppButton.vue'
import FieldLabel from '@/components/ui/FieldLabel.vue'

const sent = ref<string | null>(null)

const schema = toTypedSchema(
  z.object({
    email: z.string().email('Email inválido'),
  }),
)

const { defineField, errors, handleSubmit, isSubmitting, setErrors } = useForm({
  validationSchema: schema,
})

const [email, emailAttrs] = defineField('email')

const onSubmit = handleSubmit(async (values) => {
  try {
    sent.value = await forgotPassword(values.email)
  } catch (err) {
    const message = err instanceof ApiError ? err.message : 'Pedido falhou.'
    setErrors({ email: message })
  }
})
</script>

<template>
  <AuthCard title="Recuperar palavra-passe">
    <p v-if="sent" class="text-sm text-slate-700">{{ sent }}</p>
    <form v-else class="space-y-4" @submit.prevent="onSubmit">
      <FieldLabel label="Email" :error="errors.email">
        <input
          v-model="email"
          v-bind="emailAttrs"
          type="email"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <AppButton type="submit" block :disabled="isSubmitting">Enviar instruções</AppButton>
    </form>
    <p class="mt-4 text-center text-sm">
      <RouterLink class="underline" to="/login">Voltar ao login</RouterLink>
    </p>
  </AuthCard>
</template>
