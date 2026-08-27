<script setup lang="ts">
defineProps<{
  message: string
  retryable?: boolean
}>()

const emit = defineEmits<{
  retry: []
}>()
</script>

<template>
  <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
    <p>{{ message }}</p>
    <button
      v-if="retryable"
      type="button"
      class="mt-2 font-semibold underline"
      @click="emit('retry')"
    >
      Tentar novamente
    </button>
  </div>
</template>
