import { useEffect, useState } from 'react'
import { CartesianGrid, Line, LineChart, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts'
import { toast } from 'sonner'
import { errorMessage } from '../lib/errors'
import { formatDate, formatPercent, formatRate, formatShortDate, percentChange } from '../lib/utils'
import { useRateHistory } from '../hooks/useRates'
import { HISTORY_RANGES, type CurrencyCode, type HistoryRange } from '../types/rates'
import { EmptyState, ErrorState, LoadingState } from './StateViews'
import { StaleNotice } from './StaleNotice'

export function HistoryChart({ from, to }: { from: CurrencyCode; to: CurrencyCode }) {
  const [range, setRange] = useState<HistoryRange>(30)
  const history = useRateHistory(from, to, range)

  useEffect(() => {
    if (history.error) toast.error(errorMessage(history.error))
  }, [history.error])

  const points = history.data?.points ?? []
  const first = points[0]
  const last = points[points.length - 1]

  return (
    <section className="card" aria-labelledby="history-title">
      <header className="card__header">
        <h2 id="history-title">
          Histórico {from}/{to}
        </h2>
        <div className="segmented" role="group" aria-label="Período">
          {HISTORY_RANGES.map((r) => (
            <button
              key={r}
              type="button"
              className={r === range ? 'segmented__item is-active' : 'segmented__item'}
              aria-pressed={r === range}
              onClick={() => setRange(r)}
            >
              {r === 365 ? '1 ano' : `${r} dias`}
            </button>
          ))}
        </div>
      </header>

      {from === to && <EmptyState message="Escolha duas moedas diferentes para ver o histórico." />}
      {from !== to && history.isPending && <LoadingState message="Carregando histórico…" />}
      {from !== to && history.isError && !history.data && (
        <ErrorState message={errorMessage(history.error)} onRetry={() => void history.refetch()} />
      )}
      {history.data && points.length === 0 && <EmptyState message="Sem cotações neste período." />}

      {history.data && first && last && (
        <>
          <p className="result__meta">
            {formatRate(last.rate)} em {formatDate(last.date)} · {formatPercent(percentChange(first.rate, last.rate))} no
            período
          </p>
          {history.data.stale && <StaleNotice />}
          <div className="chart" aria-label={`Gráfico da cotação ${from}/${to}`}>
            <ResponsiveContainer width="100%" height={280}>
              <LineChart data={points} margin={{ top: 8, right: 8, bottom: 0, left: 0 }}>
                <CartesianGrid stroke="var(--grid)" vertical={false} />
                <XAxis dataKey="date" tickFormatter={formatShortDate} minTickGap={32} stroke="var(--muted)" fontSize={12} />
                <YAxis
                  domain={['auto', 'auto']}
                  tickFormatter={formatRate}
                  width={72}
                  stroke="var(--muted)"
                  fontSize={12}
                />
                <Tooltip
                  labelFormatter={(label) => formatDate(String(label))}
                  formatter={(value) => [formatRate(Number(value)), `${from}/${to}`]}
                />
                <Line type="monotone" dataKey="rate" stroke="var(--accent)" strokeWidth={2} dot={false} />
              </LineChart>
            </ResponsiveContainer>
          </div>
        </>
      )}
    </section>
  )
}
