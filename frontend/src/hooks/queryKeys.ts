import type { ConversionFilters } from '../types/conversions'
import type { ConvertParams, HistoryRange } from '../types/rates'

export const queryKeys = {
  currencies: ['currencies'] as const,
  convert: (params: ConvertParams) => ['convert', params] as const,
  history: (from: string, to: string, range: HistoryRange) => ['history', from, to, range] as const,
  conversions: {
    all: ['conversions'] as const,
    list: (filters: ConversionFilters) => ['conversions', filters] as const,
  },
}
