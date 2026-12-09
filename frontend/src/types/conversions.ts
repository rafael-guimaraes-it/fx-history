import type { CurrencyCode } from './rates'

export interface Conversion {
  id: number
  from: CurrencyCode
  to: CurrencyCode
  amount: number
  rate: number
  converted_amount: number
  rate_date: string
  created_at: string
}

export interface ConversionFilters {
  currency: CurrencyCode | null
  page: number
  perPage: number
}
