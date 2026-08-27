import { describe, expect, it } from 'vitest'
import { formatDate } from './formatDate'
import { formatMoney } from './formatMoney'

describe('formatMoney', () => {
  it('formats cents as euro with pt-PT locale', () => {
    expect(formatMoney(10000)).toMatch(/100/)
    expect(formatMoney(2550)).toContain('25')
  })
})

describe('formatDate', () => {
  it('formats a business date', () => {
    expect(formatDate('2026-09-01')).toContain('2026')
  })

  it('returns dash for empty values', () => {
    expect(formatDate(null)).toBe('—')
  })
})
