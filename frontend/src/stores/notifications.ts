import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { fetchNotifications, markNotificationRead } from '@/api/customer'
import type { InboxNotification } from '@/types/api'

export const useNotificationsStore = defineStore('notifications', () => {
  const items = ref<InboxNotification[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const unreadCount = computed(() => items.value.filter((item) => item.read_at === null).length)

  async function load(): Promise<void> {
    loading.value = true
    error.value = null
    try {
      const page = await fetchNotifications(1)
      items.value = page.data
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Não foi possível carregar as notificações.'
    } finally {
      loading.value = false
    }
  }

  async function markRead(uuid: string): Promise<void> {
    const updated = await markNotificationRead(uuid)
    items.value = items.value.map((item) => (item.uuid === uuid ? updated : item))
  }

  return { items, loading, error, unreadCount, load, markRead }
})
