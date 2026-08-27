<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useForm } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import { storeToRefs } from 'pinia'
import { z } from 'zod'
import { ApiError } from '@/api/client'
import AppButton from '@/components/ui/AppButton.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import FieldLabel from '@/components/ui/FieldLabel.vue'
import { useAuthStore } from '@/stores/auth'
import { useProfileStore } from '@/stores/profile'

const router = useRouter()
const auth = useAuthStore()
const store = useProfileStore()
const { profile, vapidKey, loading, error } = storeToRefs(store)
const saved = ref(false)
const pushMessage = ref<string | null>(null)

const schema = toTypedSchema(
  z.object({
    full_name: z.string().min(2, 'Indica o nome'),
    phone: z.string().optional(),
    tax_number: z.string().optional(),
  }),
)

const { defineField, errors, handleSubmit, isSubmitting, resetForm } = useForm({
  validationSchema: schema,
})

const [fullName, fullNameAttrs] = defineField('full_name')
const [phone, phoneAttrs] = defineField('phone')
const [taxNumber, taxNumberAttrs] = defineField('tax_number')

onMounted(async () => {
  await store.load()
  if (profile.value) {
    resetForm({
      values: {
        full_name: profile.value.full_name,
        phone: profile.value.phone ?? '',
        tax_number: profile.value.tax_number ?? '',
      },
    })
  }
})

const onSubmit = handleSubmit(async (values) => {
  saved.value = false
  try {
    await store.save({
      full_name: values.full_name,
      phone: values.phone || null,
      tax_number: values.tax_number || null,
    })
    saved.value = true
  } catch (err) {
    store.error = err instanceof ApiError ? err.message : 'Não foi possível guardar.'
  }
})

function urlBase64ToArrayBuffer(base64: string): ArrayBuffer {
  const padding = '='.repeat((4 - (base64.length % 4)) % 4)
  const raw = atob(base64.replace(/-/g, '+').replace(/_/g, '/') + padding)
  const output = new Uint8Array(raw.length)
  for (let i = 0; i < raw.length; i += 1) {
    output[i] = raw.charCodeAt(i)
  }
  const copy = new ArrayBuffer(output.byteLength)
  new Uint8Array(copy).set(output)
  return copy
}

async function enablePush(): Promise<void> {
  pushMessage.value = null
  if (!vapidKey.value) {
    pushMessage.value = 'Push não está configurado neste ambiente (chaves VAPID em falta).'
    return
  }
  if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
    pushMessage.value = 'Este browser não suporta Web Push.'
    return
  }
  const permission = await Notification.requestPermission()
  if (permission !== 'granted') {
    pushMessage.value = 'Permissão de notificações recusada.'
    return
  }
  const registration = await navigator.serviceWorker.ready
  const subscription = await registration.pushManager.subscribe({
    userVisibleOnly: true,
    applicationServerKey: urlBase64ToArrayBuffer(vapidKey.value),
  })
  const json = subscription.toJSON()
  const keys = json.keys
  if (!json.endpoint || !keys?.p256dh || !keys.auth) {
    pushMessage.value = 'Não foi possível obter a subscrição push.'
    return
  }
  await store.subscribePush({
    endpoint: json.endpoint,
    keys: { p256dh: keys.p256dh, auth: keys.auth },
  })
  pushMessage.value = 'Notificações push activadas.'
}

async function leave(): Promise<void> {
  await auth.logout()
  await router.push({ name: 'login' })
}
</script>

<template>
  <div class="mx-auto max-w-xl space-y-6">
    <h1 class="text-2xl font-bold">Perfil</h1>
    <ErrorBanner v-if="error" :message="error" />
    <div v-if="loading" class="h-40 animate-pulse rounded-2xl bg-slate-200" />
    <form v-else class="space-y-4 rounded-2xl bg-white p-5 ring-1 ring-slate-200" @submit.prevent="onSubmit">
      <FieldLabel label="Nome" :error="errors.full_name">
        <input
          v-model="fullName"
          v-bind="fullNameAttrs"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <FieldLabel label="Telefone" :error="errors.phone">
        <input
          v-model="phone"
          v-bind="phoneAttrs"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <FieldLabel label="NIF" :error="errors.tax_number">
        <input
          v-model="taxNumber"
          v-bind="taxNumberAttrs"
          class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"
        />
      </FieldLabel>
      <p v-if="saved" class="text-sm text-emerald-700">Perfil actualizado.</p>
      <AppButton type="submit" :disabled="isSubmitting">Guardar</AppButton>
    </form>

    <section class="space-y-3 rounded-2xl bg-white p-5 ring-1 ring-slate-200">
      <h2 class="font-semibold">Segurança</h2>
      <p class="text-sm text-slate-600">
        2FA (TOTP):
        <strong>{{ profile?.two_factor_enabled ? 'activo' : 'inactivo' }}</strong>.
        A activação completa para administradores chega na Sprint 8.
      </p>
      <p class="text-sm text-slate-600">Email: {{ profile?.email ?? auth.user?.email }}</p>
    </section>

    <section class="space-y-3 rounded-2xl bg-white p-5 ring-1 ring-slate-200">
      <h2 class="font-semibold">Notificações push</h2>
      <p class="text-sm text-slate-600">
        Pedimos permissão só quando quiseres — nunca no primeiro carregamento.
      </p>
      <AppButton variant="secondary" :disabled="!vapidKey" @click="enablePush">Activar push</AppButton>
      <p v-if="!vapidKey" class="text-sm text-slate-500">Chaves VAPID não configuradas neste servidor.</p>
      <p v-if="pushMessage" class="text-sm text-slate-700">{{ pushMessage }}</p>
    </section>

    <AppButton variant="ghost" @click="leave">Sair</AppButton>
  </div>
</template>
