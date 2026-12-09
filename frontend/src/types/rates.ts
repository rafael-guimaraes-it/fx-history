export type CurrencyCode = string

export type HistoryRange = 30 | 90 | 365

export const HISTORY_RANGES: readonly HistoryRange[] = [30, 90, 365]

export interface ConversionResult {
  from: CurrencyCode
  to: CurrencyCode
  amount: number
  rate: number
  converted_amount: number
  rate_date: string
  stale: boolean
}

export interface RatePoint {
  date: string
  rate: number
}

export interface RateHistory {
  from: CurrencyCode
  to: CurrencyCode
  range: HistoryRange
  stale: boolean
  points: RatePoint[]
}

export interface ConvertParams {
  from: CurrencyCode
  to: CurrencyCode
  amount: number
}
