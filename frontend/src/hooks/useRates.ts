import { keepPreviousData, useQuery } from '@tanstack/react-query'
import { convert, fetchCurrencies, fetchHistory } from '../services/ratesService'
import type { ConvertParams, HistoryRange } from '../types/rates'
import { queryKeys } from './queryKeys'

export function useCurrencies() {
  return useQuery({ queryKey: queryKeys.currencies, queryFn: fetchCurrencies, staleTime: Infinity })
}

export function useConversion(params: ConvertParams | null) {
  return useQuery({
    queryKey: queryKeys.convert(params ?? { from: '', to: '', amount: 0 }),
    queryFn: () => convert(params as ConvertParams),
    enabled: params !== null,
  })
}

export function useRateHistory(from: string, to: string, range: HistoryRange) {
  return useQuery({
    queryKey: queryKeys.history(from, to, range),
    queryFn: () => fetchHistory(from, to, range),
    enabled: from !== '' && to !== '' && from !== to,
    placeholderData: keepPreviousData,
  })
}
