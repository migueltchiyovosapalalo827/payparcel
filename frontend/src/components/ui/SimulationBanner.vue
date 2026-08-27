<script setup lang="ts">
withDefaults(
  defineProps<{
    compact?: boolean
  }>(),
  { compact: false },
)
</script>

<template>
  <p
    class="border border-amber-200 bg-amber-50 text-amber-950"
    :class="compact ? 'rounded-lg px-3 py-2 text-xs' : 'rounded-xl px-4 py-3 text-sm'"
    role="note"
  >
    Simulação educativa — não é avaliação de crédito nem aconselhamento financeiro reais.
  </p>
</template>
