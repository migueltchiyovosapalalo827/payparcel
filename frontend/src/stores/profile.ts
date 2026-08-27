import { defineStore } from 'pinia'
import { ref } from 'vue'
import {
  fetchProfile,
  fetchVapidPublicKey,
  subscribeToPush,
  updateProfile,
} from '@/api/customer'
import type { CustomerProfile } from '@/types/api'

export const useProfileStore = defineStore('profile', () => {
  const profile = ref<CustomerProfile | null>(null)
  const vapidKey = ref<string | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function load(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      profile.value = await fetchProfile()
      vapidKey.value = await fetchVapidPublicKey()
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível carregar o perfil.'
    } finally {
      loading.value = false
    }
  }

  async function save(payload: {
    full_name: string
    phone?: string | null
    tax_number?: string | null
  }): Promise<void> {
    profile.value = await updateProfile(payload)
  }

  async function subscribePush(subscription: {
    endpoint: string
    keys: { p256dh: string; auth: string }
  }): Promise<void> {
    await subscribeToPush(subscription)
  }

  return { profile, vapidKey, loading, error, load, save, subscribePush }
})
