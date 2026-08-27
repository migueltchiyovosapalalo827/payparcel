<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { RouterView, useRoute } from 'vue-router'
import { useNotificationsStore } from '@/stores/notifications'
import AppSidebar from './AppSidebar.vue'
import BottomNav from './BottomNav.vue'
import OfflineBanner from './OfflineBanner.vue'

const route = useRoute()
const notifications = useNotificationsStore()
const area = computed(() => route.meta.area ?? 'customer')

onMounted(() => {
  if (area.value === 'customer') {
    void notifications.load()
  }
})
</script>

<template>
  <div class="flex min-h-svh flex-col bg-slate-50">
    <OfflineBanner />
    <div class="flex min-h-0 flex-1">
      <AppSidebar />
      <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 md:hidden">
          <p class="text-base font-bold text-slate-900">PayParcel</p>
        </header>
        <main class="flex-1 px-4 py-6 pb-24 md:px-8 md:pb-8">
          <RouterView />
        </main>
      </div>
    </div>
    <BottomNav />
  </div>
</template>
