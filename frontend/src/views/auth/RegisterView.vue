<script setup lang="ts">
import { useForm } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import { useRouter } from 'vue-router'
import { z } from 'zod'
import { ApiError } from '@/api/client'
import AuthCard from '@/components/layout/AuthCard.vue'
import AppButton from '@/components/ui/AppButton.vue'
import FieldLabel from '@/components/ui/FieldLabel.vue'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const auth = useAuthStore()

const schema = toTypedSchema(
  z
    .object({
      name: z.string().min(2, 'Indica o teu nome'),
      email: z.string().email('Email inválido'),
      password: z.string().min(8, 'Mínimo de 8 caracteres'),
      password_confirmation: z.string().min(8, 'Confirma a palavra-passe'),
    })
    .refine((value) => value.password === value.password_confirmation, {
      message: 'As palavras-passe não coincidem',
      path: ['password_confirmation'],
    }),
)

const { defineField, errors, handleSubmit, isSubmitting, setErrors } = useForm({
  validationSchema: schema,
})

const [name, nameAttrs] = defineField('name')
const [email, emailAttrs] = defineField('email')
const [password, passwordAttrs] = defineField('password')
const [passwordConfirmation, passwordConfirmationAttrs] = defineField('password_confirmation')

const onSubmit = handleSubmit(async (values) => {
  try {
    await auth.register(values)
    await router.push({ name: 'verify-email', query: { email: values.email } })
  } catch (err) {
    const message = err instanceof ApiError ? err.message : 'Não foi possível criar a conta.'
    setErrors({ email: message })
  }
})
</script>

<template>
  <AuthCard title="Criar conta">
    <form class="space-y-4" @submit.prevent="onSubmit">
      <FieldLabel label="Nome" :error="errors.name">
        <input
          v-model="name"
          v-bind="nameAttrs"
          type="text"
          autocomplete="name"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <FieldLabel label="Email" :error="errors.email">
        <input
          v-model="email"
          v-bind="emailAttrs"
          type="email"
          autocomplete="email"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <FieldLabel label="Palavra-passe" :error="errors.password">
        <input
          v-model="password"
          v-bind="passwordAttrs"
          type="password"
          autocomplete="new-password"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <FieldLabel label="Confirmar palavra-passe" :error="errors.password_confirmation">
        <input
          v-model="passwordConfirmation"
          v-bind="passwordConfirmationAttrs"
          type="password"
          autocomplete="new-password"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <AppButton type="submit" block :disabled="isSubmitting">
        {{ isSubmitting ? 'A criar…' : 'Registar' }}
      </AppButton>
    </form>
    <p class="mt-4 text-center text-sm text-slate-600">
      Já tens conta?
      <RouterLink class="font-medium text-slate-900 underline" to="/login">Entrar</RouterLink>
    </p>
  </AuthCard>
</template>
