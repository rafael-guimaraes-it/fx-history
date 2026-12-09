import { useEffect, useState } from 'react'
import { toast } from 'sonner'
import { errorMessage } from '../lib/errors'
import { formatDate, formatDateTime, formatMoney, formatRate } from '../lib/utils'
import { useConversions } from '../hooks/useConversions'
import { useCurrencies } from '../hooks/useRates'
import type { CurrencyCode } from '../types/rates'
import { EmptyState, ErrorState, LoadingState } from './StateViews'

const PER_PAGE = 10

export function ConversionsTable() {
  const [currency, setCurrency] = useState<CurrencyCode | null>(null)
  const [page, setPage] = useState(1)
  const currencies = useCurrencies()
  const conversions = useConversions({ currency, page, perPage: PER_PAGE })

  useEffect(() => {
    if (conversions.error) toast.error(errorMessage(conversions.error))
  }, [conversions.error])

  const rows = conversions.data?.data ?? []
  const pagination = conversions.data?.pagination

  return (
    <section className="card" aria-labelledby="saved-title">
      <header className="card__header">
        <h2 id="saved-title">Conversões salvas</h2>
        <div className="field field--inline">
          <label htmlFor="filter-currency">Moeda</label>
          <select
            id="filter-currency"
            value={currency ?? ''}
            onChange={(e) => {
              setCurrency(e.target.value === '' ? null : e.target.value)
              setPage(1)
            }}
          >
            <option value="">Todas</option>
            {(currencies.data ?? []).map((code) => (
              <option key={code} value={code}>
                {code}
              </option>
            ))}
          </select>
        </div>
      </header>

      {conversions.isPending && <LoadingState message="Carregando conversões…" />}
      {conversions.isError && !conversions.data && (
        <ErrorState message={errorMessage(conversions.error)} onRetry={() => void conversions.refetch()} />
      )}
      {conversions.data && rows.length === 0 && (
        <EmptyState
          message={currency ? `Nenhuma conversão com ${currency}.` : 'Nenhuma conversão salva ainda. Converta um valor e salve.'}
        />
      )}

      {rows.length > 0 && (
        <div className="table-wrap">
          <table>
            <thead>
              <tr>
                <th scope="col">Valor</th>
                <th scope="col">Convertido</th>
                <th scope="col">Cotação</th>
                <th scope="col">Data da cotação</th>
                <th scope="col">Salva em</th>
              </tr>
            </thead>
            <tbody>
              {rows.map((c) => (
                <tr key={c.id}>
                  <td>{formatMoney(c.amount, c.from)}</td>
                  <td>{formatMoney(c.converted_amount, c.to)}</td>
                  <td>
                    {formatRate(c.rate)} {c.from}/{c.to}
                  </td>
                  <td>{formatDate(c.rate_date)}</td>
                  <td>{formatDateTime(c.created_at)}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}

      {pagination && pagination.last_page > 1 && (
        <nav className="pagination" aria-label="Paginação">
          <button type="button" className="button button--ghost" disabled={page <= 1} onClick={() => setPage((p) => p - 1)}>
            Anterior
          </button>
          <span>
            Página {pagination.page} de {pagination.last_page} · {pagination.total} conversões
          </span>
          <button
            type="button"
            className="button button--ghost"
            disabled={page >= pagination.last_page}
            onClick={() => setPage((p) => p + 1)}
          >
            Próxima
          </button>
        </nav>
      )}
    </section>
  )
}
