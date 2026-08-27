<script setup lang="ts">
import { computed } from 'vue'
import { useForm } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import { useRouter } from 'vue-router'
import { z } from 'zod'
import { ApiError } from '@/api/client'
import AuthCard from '@/components/layout/AuthCard.vue'
import AppButton from '@/components/ui/AppButton.vue'
import FieldLabel from '@/components/ui/FieldLabel.vue'
import { homePathForRole, useAuthStore } from '@/stores/auth'

const router = useRouter()
const auth = useAuthStore()

const schema = toTypedSchema(
  z.object({
    code: z.string().regex(/^\d{6}$/, 'O código tem 6 dígitos'),
  }),
)

const { defineField, errors, handleSubmit, isSubmitting, setErrors } = useForm({
  validationSchema: schema,
  initialValues: { code: '' },
})

const [code, codeAttrs] = defineField('code')

const challenge = computed(() => auth.twoFactorChallenge)
const setup = computed(() => challenge.value?.two_factor_setup_required === true)
const secret = computed(() => {
  const uri = challenge.value?.otpauth_uri
  if (!uri) {
    return null
  }
  const query = uri.split('?')[1] ?? ''
  const secretParam = query.split('&').find((part) => part.startsWith('secret='))
  return secretParam ? decodeURIComponent(secretParam.slice('secret='.length)) : null
})

const onSubmit = handleSubmit(async (values) => {
  try {
    const user = await auth.completeTwoFactor(values.code)
    await router.replace(homePathForRole(user.role))
  } catch (err) {
    const message = err instanceof ApiError ? err.message : 'Código inválido.'
    setErrors({ code: message })
  }
})
</script>

<template>
  <AuthCard :title="setup ? 'Activar 2FA' : 'Código 2FA'">
    <p class="mb-4 text-sm text-slate-600">
      <template v-if="setup">
        As contas de administração exigem TOTP. Adiciona o PayParcel na app autenticadora e introduz o código.
      </template>
      <template v-else>
        Introduz o código de 6 dígitos da tua app autenticadora.
      </template>
    </p>
    <div v-if="setup && secret" class="mb-4 rounded-xl bg-slate-100 p-3 text-sm">
      <p class="font-medium text-slate-800">Segredo</p>
      <p class="mt-1 break-all font-mono text-slate-700" data-testid="totp-secret">{{ secret }}</p>
      <a v-if="challenge?.otpauth_uri" class="mt-2 inline-block text-xs underline" :href="challenge.otpauth_uri">
        Abrir na app autenticadora
      </a>
    </div>
    <form class="space-y-4" data-testid="two-factor-form" @submit.prevent="onSubmit">
      <FieldLabel label="Código" :error="errors.code">
        <input
          v-model="code"
          v-bind="codeAttrs"
          inputmode="numeric"
          autocomplete="one-time-code"
          maxlength="6"
          data-testid="two-factor-code"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm tracking-widest"
        />
      </FieldLabel>
      <AppButton type="submit" block :disabled="isSubmitting" data-testid="two-factor-submit">
        {{ isSubmitting ? 'A verificar…' : 'Continuar' }}
      </AppButton>
    </form>
  </AuthCard>
</template>
