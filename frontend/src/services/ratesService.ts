import { request } from '../lib/apiClient'
import type { ApiEnvelope } from '../types/api'
import type { ConversionResult, ConvertParams, CurrencyCode, HistoryRange, RateHistory } from '../types/rates'

export async function fetchCurrencies(): Promise<CurrencyCode[]> {
  const res = await request<ApiEnvelope<CurrencyCode[]>>('/currencies')
  return res.data
}

export async function convert(params: ConvertParams): Promise<{ result: ConversionResult; message: string }> {
  const res = await request<ApiEnvelope<ConversionResult>>('/convert', { query: { ...params } })
  return { result: res.data, message: res.message }
}

export async function fetchHistory(from: CurrencyCode, to: CurrencyCode, range: HistoryRange): Promise<RateHistory> {
  const res = await request<ApiEnvelope<RateHistory>>('/rates/history', { query: { from, to, range } })
  return res.data
}
