import { ApiError } from './apiClient'

/** User-facing text for any failure. The UI never shows raw server messages. */
export function errorMessage(error: unknown): string {
  if (!(error instanceof ApiError)) return 'Algo deu errado. Tente novamente.'

  switch (error.statusCode) {
    case 0:
      return 'Não foi possível falar com o servidor. Verifique sua conexão.'
    case 422:
      return 'Confira os campos destacados.'
    case 503:
      return 'As cotações estão indisponíveis agora. Tente de novo em alguns minutos.'
    default:
      return 'Algo deu errado. Tente novamente.'
  }
}

export function fieldError(error: unknown, field: string): string | undefined {
  return error instanceof ApiError ? error.errors[field]?.[0] : undefined
}
