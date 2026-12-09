import { useState } from 'react'
import { ConverterCard } from '../components/ConverterCard'
import { ConversionsTable } from '../components/ConversionsTable'
import { HistoryChart } from '../components/HistoryChart'
import type { CurrencyCode } from '../types/rates'

export function HomePage() {
  const [pair, setPair] = useState<{ from: CurrencyCode; to: CurrencyCode }>({ from: 'USD', to: 'BRL' })

  return (
    <main className="page">
      <header className="page__header">
        <h1>fx-history</h1>
        <p>Conversão e histórico de câmbio com cotações diárias de referência do Banco Central Europeu.</p>
      </header>
      <div className="grid">
        <ConverterCard from={pair.from} to={pair.to} onPairChange={(from, to) => setPair({ from, to })} />
        <HistoryChart from={pair.from} to={pair.to} />
      </div>
      <ConversionsTable />
      <footer className="page__footer">
        Cotações de referência, não em tempo real. Fonte: frankfurter.dev / BCE.
      </footer>
    </main>
  )
}
