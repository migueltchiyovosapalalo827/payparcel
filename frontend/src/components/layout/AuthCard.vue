<script setup lang="ts">
defineProps<{
  title: string
}>()
</script>

<template>
  <div class="mx-auto flex min-h-svh max-w-md flex-col justify-center px-4 py-10">
    <p class="mb-8 text-center text-2xl font-bold tracking-tight text-slate-900">PayParcel</p>
    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
      <h1 class="mb-6 text-xl font-semibold text-slate-900">{{ title }}</h1>
      <slot />
    </div>
    <p class="mt-6 text-center text-sm text-slate-500">Sandbox educativo — sem dinheiro real.</p>
  </div>
</template>
