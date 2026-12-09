import { request } from '../lib/apiClient'
import type { ApiEnvelope, PaginatedEnvelope } from '../types/api'
import type { Conversion, ConversionFilters } from '../types/conversions'
import type { ConvertParams } from '../types/rates'

export async function fetchConversions(filters: ConversionFilters): Promise<PaginatedEnvelope<Conversion>> {
  return request<PaginatedEnvelope<Conversion>>('/conversions', {
    query: { currency: filters.currency, page: filters.page, per_page: filters.perPage },
  })
}

export async function saveConversion(params: ConvertParams): Promise<{ conversion: Conversion; message: string }> {
  const res = await request<ApiEnvelope<Conversion>>('/conversions', { method: 'POST', body: params })
  return { conversion: res.data, message: res.message }
}
