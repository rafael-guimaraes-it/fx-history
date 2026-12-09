export interface ApiEnvelope<T> {
  success: boolean
  message: string
  data: T
}

export interface Pagination {
  page: number
  per_page: number
  total: number
  last_page: number
}

export interface PaginatedEnvelope<T> extends ApiEnvelope<T[]> {
  pagination: Pagination
}

export type ValidationErrors = Record<string, string[]>
