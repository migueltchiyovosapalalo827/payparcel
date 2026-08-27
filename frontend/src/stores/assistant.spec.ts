import { beforeEach, describe, expect, it, vi } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import { useAssistantStore } from './assistant'

vi.mock('@/api/customer', () => ({
  askAssistant: vi.fn(async () => ({
    answer: 'A tua próxima prestação (simulação educativa): n.º 1',
    refused: false,
    simulation: true as const,
  })),
}))

describe('useAssistantStore', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
  })

  it('appends the question and the simulated answer', async () => {
    const store = useAssistantStore()
    await store.ask('Qual é a minha próxima prestação?')

    expect(store.messages).toHaveLength(2)
    expect(store.messages[0]).toMatchObject({ role: 'user', text: 'Qual é a minha próxima prestação?' })
    expect(store.messages[1]?.text).toContain('simulação educativa')
    expect(store.messages[1]?.refused).toBe(false)
  })

  it('rejects questions that are too short', async () => {
    const store = useAssistantStore()
    await store.ask('oi')

    expect(store.messages).toHaveLength(0)
    expect(store.error).toContain('3 caracteres')
  })
})
