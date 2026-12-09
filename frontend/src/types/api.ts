/** Success body. The HTTP status says whether it worked; there is no "success" flag. */
export interface ApiEnvelope<T> {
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

/** Error body: Laravel's native shape. */
export interface ApiErrorBody {
  message: string
  errors?: ValidationErrors
}
