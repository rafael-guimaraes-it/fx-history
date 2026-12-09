import { formatDate } from '../lib/utils'

export function StaleNotice({ date }: { date?: string }) {
  return (
    <p className="stale-notice" role="note">
      Fonte de cotações indisponível. Mostrando o último valor conhecido
      {date ? ` (cotação de ${formatDate(date)})` : ''}.
    </p>
  )
}
