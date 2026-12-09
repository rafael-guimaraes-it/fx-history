import type { ApiEnvelope, ApiErrorBody, ValidationErrors } from '../types/api'

const API_URL: string = import.meta.env.VITE_API_URL ?? 'http://localhost:8000/api'

export class ApiError extends Error {
  readonly statusCode: number
  readonly errors: ValidationErrors

  constructor(message: string, statusCode: number, errors: ValidationErrors = {}) {
    super(message)
    this.name = 'ApiError'
    this.statusCode = statusCode
    this.errors = errors
  }
}

type Query = Record<string, string | number | null | undefined>

function buildUrl(path: string, query?: Query): string {
  const url = new URL(`${API_URL}${path}`)
  for (const [key, value] of Object.entries(query ?? {})) {
    if (value !== null && value !== undefined && value !== '') {
      url.searchParams.set(key, String(value))
    }
  }
  return url.toString()
}

function isEnvelope(body: unknown): body is ApiEnvelope<unknown> {
  return typeof body === 'object' && body !== null && 'data' in body
}

function isErrorBody(body: unknown): body is ApiErrorBody {
  return typeof body === 'object' && body !== null && 'message' in body && typeof body.message === 'string'
}

/** Calls the API and returns the full envelope, or throws ApiError. */
export async function request<TEnvelope extends ApiEnvelope<unknown>>(
  path: string,
  options: { method?: 'GET' | 'POST'; query?: Query; body?: unknown } = {},
): Promise<TEnvelope> {
  let response: Response
  try {
    response = await fetch(buildUrl(path, options.query), {
      method: options.method ?? 'GET',
      headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
      body: options.body === undefined ? undefined : JSON.stringify(options.body),
    })
  } catch {
    throw new ApiError('Could not reach the server. Check your connection.', 0)
  }

  const body: unknown = await response.json().catch(() => null)

  if (!response.ok) {
    const message = isErrorBody(body) ? body.message : 'Unexpected server response.'
    const errors = isErrorBody(body) && body.errors ? body.errors : {}
    throw new ApiError(message, response.status, errors)
  }

  if (!isEnvelope(body)) {
    throw new ApiError('Unexpected server response.', response.status)
  }

  return body as TEnvelope
}

/** Never retry validation errors; retry other failures at most twice. */
export function shouldRetry(failureCount: number, error: Error): boolean {
  if (error instanceof ApiError && error.statusCode === 422) return false
  return failureCount < 2
}
