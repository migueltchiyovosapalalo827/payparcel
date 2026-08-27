<script setup lang="ts">
import { useForm } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import { useRoute, useRouter } from 'vue-router'
import { z } from 'zod'
import { ApiError } from '@/api/client'
import AuthCard from '@/components/layout/AuthCard.vue'
import AppButton from '@/components/ui/AppButton.vue'
import FieldLabel from '@/components/ui/FieldLabel.vue'
import { homePathForRole, useAuthStore } from '@/stores/auth'

const router = useRouter()
const route = useRoute()
const auth = useAuthStore()

const schema = toTypedSchema(
  z.object({
    email: z.string().email('Email inválido'),
    password: z.string().min(1, 'Indica a palavra-passe'),
  }),
)

const { defineField, errors, handleSubmit, isSubmitting, setErrors } = useForm({
  validationSchema: schema,
  initialValues: { email: '', password: '' },
})

const [email, emailAttrs] = defineField('email')
const [password, passwordAttrs] = defineField('password')

const onSubmit = handleSubmit(async (values) => {
  try {
    const result = await auth.login(values.email, values.password)
    if (result.kind === 'two_factor') {
      await router.replace({ name: 'two-factor' })
      return
    }
    const returnUrl = typeof route.query.returnUrl === 'string' ? route.query.returnUrl : null
    await router.replace(returnUrl && returnUrl.startsWith('/') ? returnUrl : homePathForRole(result.user.role))
  } catch (err) {
    const message = err instanceof ApiError ? err.message : 'Não foi possível entrar.'
    setErrors({ password: message })
  }
})
</script>

<template>
  <AuthCard title="Entrar">
    <form class="space-y-4" data-testid="login-form" @submit.prevent="onSubmit">
      <FieldLabel label="Email" :error="errors.email">
        <input
          v-model="email"
          v-bind="emailAttrs"
          type="email"
          autocomplete="email"
          data-testid="login-email"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <FieldLabel label="Palavra-passe" :error="errors.password">
        <input
          v-model="password"
          v-bind="passwordAttrs"
          type="password"
          autocomplete="current-password"
          data-testid="login-password"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <AppButton type="submit" block :disabled="isSubmitting" data-testid="login-submit">
        {{ isSubmitting ? 'A entrar…' : 'Entrar' }}
      </AppButton>
    </form>
    <p class="mt-4 text-center text-sm text-slate-600">
      <RouterLink class="font-medium text-slate-900 underline" to="/forgot-password">
        Esqueceste a palavra-passe?
      </RouterLink>
    </p>
    <p class="mt-2 text-center text-sm text-slate-600">
      Ainda não tens conta?
      <RouterLink class="font-medium text-slate-900 underline" to="/register">Registar</RouterLink>
    </p>
  </AuthCard>
</template>
