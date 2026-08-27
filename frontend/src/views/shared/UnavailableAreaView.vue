<script setup lang="ts">
import { useAuthStore } from '@/stores/auth'

defineProps<{
  area: 'merchant' | 'admin'
}>()

const auth = useAuthStore()
</script>

<template>
  <div class="mx-auto flex min-h-svh max-w-lg flex-col justify-center px-6 text-center">
    <p class="text-lg font-bold">PayParcel</p>
    <h1 class="mt-4 text-2xl font-semibold">Área indisponível nesta sprint</h1>
    <p class="mt-3 text-slate-600">
      O dashboard
      {{ area === 'merchant' ? 'do comerciante' : 'de administração' }}
      chega na Sprint 8.
    </p>
    <p class="mt-2 text-sm text-slate-500">Sessão: {{ auth.user?.email }} ({{ auth.user?.role }})</p>
  </div>
</template>
