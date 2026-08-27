<script setup lang="ts">
import { useForm } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import { useRoute, useRouter } from 'vue-router'
import { z } from 'zod'
import { verifyEmail } from '@/api/auth'
import { ApiError } from '@/api/client'
import AuthCard from '@/components/layout/AuthCard.vue'
import AppButton from '@/components/ui/AppButton.vue'
import FieldLabel from '@/components/ui/FieldLabel.vue'

const route = useRoute()
const router = useRouter()

const schema = toTypedSchema(
  z.object({
    email: z.string().email('Email inválido'),
    code: z.string().length(6, 'O código tem 6 dígitos'),
  }),
)

const { defineField, errors, handleSubmit, isSubmitting, setErrors } = useForm({
  validationSchema: schema,
  initialValues: {
    email: typeof route.query.email === 'string' ? route.query.email : '',
    code: '',
  },
})

const [email, emailAttrs] = defineField('email')
const [code, codeAttrs] = defineField('code')

const onSubmit = handleSubmit(async (values) => {
  try {
    await verifyEmail(values.email, values.code)
    await router.push({ name: 'login', query: { verified: '1' } })
  } catch (err) {
    const message = err instanceof ApiError ? err.message : 'Código inválido.'
    setErrors({ code: message })
  }
})
</script>

<template>
  <AuthCard title="Verificar email">
    <p class="mb-4 text-sm text-slate-600">
      Introduz o código de 6 dígitos que envíamos para o teu email (Mailpit em desenvolvimento).
    </p>
    <form class="space-y-4" @submit.prevent="onSubmit">
      <FieldLabel label="Email" :error="errors.email">
        <input
          v-model="email"
          v-bind="emailAttrs"
          type="email"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <FieldLabel label="Código" :error="errors.code">
        <input
          v-model="code"
          v-bind="codeAttrs"
          inputmode="numeric"
          maxlength="6"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm tracking-widest"
        />
      </FieldLabel>
      <AppButton type="submit" block :disabled="isSubmitting">Verificar</AppButton>
    </form>
    <p class="mt-4 text-center text-sm">
      <RouterLink class="underline" to="/login">Voltar ao login</RouterLink>
    </p>
  </AuthCard>
</template>
