<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import EmptyState from '@/components/ui/EmptyState.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import SimulationBanner from '@/components/ui/SimulationBanner.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import { useAdminStore } from '@/stores/admin'
import { formatDate } from '@/utils/formatDate'
import { formatMoney } from '@/utils/formatMoney'
import type { RiskFactor } from '@/types/api'

const store = useAdminStore()
const { riskAssessments, loading, error } = storeToRefs(store)
const levelFilter = ref('')
const decisionFilter = ref('')
const expanded = ref<string | null>(null)

onMounted(() => {
  void store.loadRisk()
})

const filtersActive = computed(() => levelFilter.value !== '' || decisionFilter.value !== '')

function reload(): void {
  void store.loadRisk(levelFilter.value || undefined, decisionFilter.value || undefined)
}

function factorFlags(factors: RiskFactor[]): string[] {
  return factors
    .filter((factor) => factor.code === 'fraud_flags')
    .flatMap((factor) => (Array.isArray(factor.input) ? factor.input.map(String) : []))
}

function visibleFactors(factors: RiskFactor[]): RiskFactor[] {
  return factors.filter((factor) => factor.code !== 'fraud_flags')
}
</script>

<template>
  <div class="mx-auto max-w-5xl space-y-4">
    <div>
      <h1 class="text-2xl font-bold">Risco</h1>
      <p class="mt-1 text-sm text-slate-500">Scores explicáveis do motor por regras, gerados no submit da order.</p>
    </div>
    <SimulationBanner />
    <ErrorBanner v-if="error" :message="error" retryable @retry="reload" />

    <div class="flex flex-wrap gap-2">
      <select v-model="levelFilter" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" @change="reload">
        <option value="">Todos os níveis</option>
        <option value="low">Baixo</option>
        <option value="medium">Médio</option>
        <option value="high">Alto</option>
      </select>
      <select v-model="decisionFilter" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" @change="reload">
        <option value="">Todas as decisões</option>
        <option value="approved">Aprovada</option>
        <option value="manual_review">Revisão manual</option>
        <option value="declined">Recusada</option>
      </select>
    </div>

    <div v-if="loading && riskAssessments.length === 0" class="h-32 animate-pulse rounded-2xl bg-slate-200" />
    <EmptyState
      v-else-if="riskAssessments.length === 0"
      title="Sem avaliações"
      :body="filtersActive ? 'Não há resultados para estes filtros.' : 'Ainda não foi submetida nenhuma order.'"
    />
    <ul v-else class="space-y-3">
      <li
        v-for="assessment in riskAssessments"
        :key="assessment.uuid"
        class="rounded-2xl bg-white p-4 ring-1 ring-slate-200"
      >
        <div class="flex flex-wrap items-start justify-between gap-3">
          <div>
            <p class="font-medium">
              {{ assessment.order?.reference ?? 'Order' }}
              <span class="text-sm font-normal text-slate-500">· {{ assessment.customer?.full_name }}</span>
            </p>
            <p class="text-sm text-slate-500">
              Score {{ assessment.score }}/100
              <span v-if="assessment.order">
                · {{ formatMoney(assessment.order.total, assessment.order.currency) }}
              </span>
              · {{ formatDate(assessment.created_at) }}
            </p>
            <p v-if="factorFlags(assessment.factors).length > 0" class="mt-1 text-sm text-amber-800">
              Flags de fraude (simulação): {{ factorFlags(assessment.factors).join(', ') }}
            </p>
          </div>
          <div class="flex items-center gap-2">
            <StatusBadge :status="assessment.level" />
            <StatusBadge :status="assessment.decision" />
          </div>
        </div>
        <button
          type="button"
          class="mt-3 text-sm font-medium underline"
          @click="expanded = expanded === assessment.uuid ? null : assessment.uuid"
        >
          {{ expanded === assessment.uuid ? 'Esconder factores' : 'Ver factores' }}
        </button>
        <ul v-if="expanded === assessment.uuid" class="mt-3 space-y-1 text-sm">
          <li
            v-for="factor in visibleFactors(assessment.factors)"
            :key="factor.code"
            class="flex justify-between gap-4 rounded-xl bg-slate-50 px-3 py-2"
          >
            <span>
              {{ factor.label }}
              <span v-if="factor.fraud_flag" class="ml-1 text-xs font-semibold text-amber-800">flag</span>
            </span>
            <span class="font-medium tabular-nums">{{ factor.contribution > 0 ? '+' : '' }}{{ factor.contribution }}</span>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</template>
