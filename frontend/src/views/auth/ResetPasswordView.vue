<script setup lang="ts">
import { useForm } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import { useRoute, useRouter } from 'vue-router'
import { z } from 'zod'
import { resetPassword } from '@/api/auth'
import { ApiError } from '@/api/client'
import AuthCard from '@/components/layout/AuthCard.vue'
import AppButton from '@/components/ui/AppButton.vue'
import FieldLabel from '@/components/ui/FieldLabel.vue'

const route = useRoute()
const router = useRouter()

const schema = toTypedSchema(
  z
    .object({
      token: z.string().min(1, 'Token em falta'),
      email: z.string().email('Email inválido'),
      password: z.string().min(8, 'Mínimo de 8 caracteres'),
      password_confirmation: z.string().min(8),
    })
    .refine((value) => value.password === value.password_confirmation, {
      message: 'As palavras-passe não coincidem',
      path: ['password_confirmation'],
    }),
)

const { defineField, errors, handleSubmit, isSubmitting, setErrors } = useForm({
  validationSchema: schema,
  initialValues: {
    token: typeof route.query.token === 'string' ? route.query.token : '',
    email: typeof route.query.email === 'string' ? route.query.email : '',
    password: '',
    password_confirmation: '',
  },
})

const [token, tokenAttrs] = defineField('token')
const [email, emailAttrs] = defineField('email')
const [password, passwordAttrs] = defineField('password')
const [passwordConfirmation, passwordConfirmationAttrs] = defineField('password_confirmation')

const onSubmit = handleSubmit(async (values) => {
  try {
    await resetPassword(values)
    await router.push({ name: 'login' })
  } catch (err) {
    const message = err instanceof ApiError ? err.message : 'Não foi possível alterar a palavra-passe.'
    setErrors({ password: message })
  }
})
</script>

<template>
  <AuthCard title="Nova palavra-passe">
    <form class="space-y-4" @submit.prevent="onSubmit">
      <input v-model="token" v-bind="tokenAttrs" type="hidden" />
      <FieldLabel label="Email" :error="errors.email">
        <input
          v-model="email"
          v-bind="emailAttrs"
          type="email"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <FieldLabel label="Nova palavra-passe" :error="errors.password">
        <input
          v-model="password"
          v-bind="passwordAttrs"
          type="password"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <FieldLabel label="Confirmar" :error="errors.password_confirmation">
        <input
          v-model="passwordConfirmation"
          v-bind="passwordConfirmationAttrs"
          type="password"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <AppButton type="submit" block :disabled="isSubmitting">Guardar</AppButton>
    </form>
  </AuthCard>
</template>
