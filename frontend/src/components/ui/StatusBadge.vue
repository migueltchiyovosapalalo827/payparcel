<script setup lang="ts">
import { statusLabel, statusTone } from '@/utils/statusLabel'

defineProps<{
  status: string
}>()

const tones: Record<string, string> = {
  ok: 'bg-emerald-50 text-emerald-800 ring-emerald-200',
  warn: 'bg-amber-50 text-amber-800 ring-amber-200',
  danger: 'bg-red-50 text-red-800 ring-red-200',
  muted: 'bg-slate-100 text-slate-700 ring-slate-200',
}
</script>

<template>
  <span
    class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium ring-1"
    :class="tones[statusTone(status)]"
  >
    <span aria-hidden="true">●</span>
    {{ statusLabel(status) }}
  </span>
</template>
