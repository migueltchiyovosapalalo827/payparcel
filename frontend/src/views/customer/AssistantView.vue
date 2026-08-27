<script setup lang="ts">
import { nextTick, ref } from 'vue'
import { storeToRefs } from 'pinia'
import AppButton from '@/components/ui/AppButton.vue'
import ErrorBanner from '@/components/ui/ErrorBanner.vue'
import SimulationBanner from '@/components/ui/SimulationBanner.vue'
import { useAssistantStore } from '@/stores/assistant'

const store = useAssistantStore()
const { messages, loading, error } = storeToRefs(store)
const draft = ref('')
const thread = ref<{ scrollHeight: number; scrollTo: (options: { top: number; behavior: 'smooth' }) => void } | null>(
  null,
)

async function send(): Promise<void> {
  const question = draft.value
  draft.value = ''
  await store.ask(question)
  await nextTick()
  thread.value?.scrollTo({ top: thread.value.scrollHeight, behavior: 'smooth' })
}
</script>

<template>
  <div class="mx-auto flex max-w-xl flex-col gap-4">
    <div>
      <h1 class="text-2xl font-bold">Assistente</h1>
      <p class="mt-1 text-sm text-slate-500">Perguntas sobre os teus planos e prestações. Só lê os teus dados.</p>
    </div>
    <SimulationBanner />
    <ErrorBanner v-if="error" :message="error" />

    <div ref="thread" class="max-h-[28rem] space-y-3 overflow-y-auto rounded-2xl bg-white p-4 ring-1 ring-slate-200">
      <p v-if="messages.length === 0" class="text-sm text-slate-500">
        Exemplos: «Qual é a minha próxima prestação?», «Quanto tenho em aberto?»
      </p>
      <div
        v-for="(message, index) in messages"
        :key="index"
        class="max-w-[90%] rounded-2xl px-3 py-2 text-sm whitespace-pre-wrap"
        :class="
          message.role === 'user'
            ? 'ml-auto bg-slate-900 text-white'
            : message.refused
              ? 'bg-amber-50 text-amber-950'
              : 'bg-slate-100 text-slate-800'
        "
      >
        {{ message.text }}
      </div>
    </div>

    <form class="flex gap-2" @submit.prevent="send">
      <label class="sr-only" for="assistant-question">Pergunta</label>
      <input
        id="assistant-question"
        v-model="draft"
        type="text"
        maxlength="500"
        class="flex-1 rounded-xl border border-slate-200 px-3 py-2 text-sm"
        placeholder="Pergunta sobre as tuas prestações…"
        :disabled="loading"
      />
      <AppButton type="submit" :disabled="loading || draft.trim().length < 3">
        {{ loading ? 'A pensar…' : 'Enviar' }}
      </AppButton>
    </form>
  </div>
</template>
