interface MessageProps {
  message: string
}

export function LoadingState({ message = 'Carregando…' }: Partial<MessageProps>) {
  return (
    <div className="state state--loading" role="status">
      <span className="spinner" aria-hidden="true" />
      {message}
    </div>
  )
}

export function EmptyState({ message }: MessageProps) {
  return <div className="state state--empty">{message}</div>
}

export function ErrorState({ message, onRetry }: MessageProps & { onRetry?: () => void }) {
  return (
    <div className="state state--error" role="alert">
      <span>{message}</span>
      {onRetry && (
        <button type="button" className="button button--ghost" onClick={onRetry}>
          Tentar de novo
        </button>
      )}
    </div>
  )
}
