import { defineStore } from 'pinia'
import { ref } from 'vue'
import { askAssistant } from '@/api/customer'

export interface AssistantMessage {
  role: 'user' | 'assistant'
  text: string
  refused?: boolean
}

function asError(err: unknown): string {
  return err instanceof Error ? err.message : 'Não foi possível obter uma resposta do assistente.'
}

export const useAssistantStore = defineStore('assistant', () => {
  const messages = ref<AssistantMessage[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function ask(question: string): Promise<void> {
    const trimmed = question.trim()
    if (trimmed.length < 3) {
      error.value = 'Escreve uma pergunta com pelo menos 3 caracteres.'
      return
    }

    loading.value = true
    error.value = null
    messages.value.push({ role: 'user', text: trimmed })
    try {
      const reply = await askAssistant(trimmed)
      messages.value.push({
        role: 'assistant',
        text: reply.answer,
        refused: reply.refused,
      })
    } catch (err) {
      error.value = asError(err)
      messages.value.pop()
    } finally {
      loading.value = false
    }
  }

  function reset(): void {
    messages.value = []
    error.value = null
  }

  return { messages, loading, error, ask, reset }
})
