<script setup lang="ts">
defineProps<{
  title: string
  body?: string
}>()
</script>

<template>
  <div class="rounded-2xl border border-dashed border-slate-200 bg-white px-6 py-10 text-center">
    <p class="font-semibold text-slate-800">{{ title }}</p>
    <p v-if="body" class="mt-1 text-sm text-slate-500">{{ body }}</p>
    <div class="mt-4">
      <slot />
    </div>
  </div>
</template>
