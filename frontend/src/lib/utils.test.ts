import { describe, expect, it } from 'vitest'
import { formatDate, formatPercent, percentChange } from './utils'

describe('utils', () => {
  it('formats ISO dates without timezone shifts', () => {
    expect(formatDate('2026-01-01')).toBe('01/01/2026')
  })

  it('computes percent change', () => {
    expect(percentChange(5, 5.5)).toBeCloseTo(10)
    expect(percentChange(0, 3)).toBe(0)
  })

  it('shows the sign on percentages', () => {
    expect(formatPercent(2.5)).toBe('+2,5%')
    expect(formatPercent(0)).toBe('0%')
  })
})
