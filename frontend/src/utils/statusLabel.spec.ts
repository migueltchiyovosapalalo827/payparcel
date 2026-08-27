import { describe, expect, it } from 'vitest'
import { statusLabel, statusTone } from './statusLabel'

describe('statusLabel', () => {
  it('labels risk levels and decisions', () => {
    expect(statusLabel('low')).toBe('Baixo')
    expect(statusLabel('medium')).toBe('Médio')
    expect(statusLabel('high')).toBe('Alto')
    expect(statusLabel('manual_review')).toBe('Revisão manual')
    expect(statusTone('low')).toBe('ok')
    expect(statusTone('manual_review')).toBe('warn')
    expect(statusTone('high')).toBe('danger')
  })
})
