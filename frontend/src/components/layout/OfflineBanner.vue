<script setup lang="ts">
import { useOnline } from '@/composables/useOnline'

const { online } = useOnline()
</script>

<template>
  <div
    v-if="!online"
    class="bg-amber-500 px-4 py-2 text-center text-sm font-medium text-amber-950"
    role="status"
    data-testid="offline-banner"
  >
    Sem ligação — a mostrar dados guardados. Operações financeiras ficam bloqueadas.
  </div>
</template>
