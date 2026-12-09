import { useEffect, useState, type FormEvent } from 'react'
import { toast } from 'sonner'
import { errorMessage, fieldError } from '../lib/errors'
import { formatDate, formatMoney, formatRate } from '../lib/utils'
import { useConversion, useCurrencies } from '../hooks/useRates'
import { useSaveConversion } from '../hooks/useConversions'
import type { ConvertParams, CurrencyCode } from '../types/rates'
import { CurrencySelect } from './CurrencySelect'
import { ErrorState, LoadingState } from './StateViews'
import { StaleNotice } from './StaleNotice'

interface Props {
  from: CurrencyCode
  to: CurrencyCode
  onPairChange: (from: CurrencyCode, to: CurrencyCode) => void
}

export function ConverterCard({ from, to, onPairChange }: Props) {
  const currencies = useCurrencies()
  const [amount, setAmount] = useState('100')
  const [params, setParams] = useState<ConvertParams | null>(null)
  const conversion = useConversion(params)
  const save = useSaveConversion()

  useEffect(() => {
    if (conversion.error) toast.error(errorMessage(conversion.error))
  }, [conversion.error])

  useEffect(() => {
    if (save.error) toast.error(errorMessage(save.error))
  }, [save.error])

  useEffect(() => {
    if (save.isSuccess) toast.success('Conversão salva no histórico.')
  }, [save.isSuccess])

  if (currencies.isPending) return <section className="card"><LoadingState /></section>
  if (currencies.isError) {
    return (
      <section className="card">
        <ErrorState message={errorMessage(currencies.error)} onRetry={() => void currencies.refetch()} />
      </section>
    )
  }

  const submit = (event: FormEvent) => {
    event.preventDefault()
    setParams({ from, to, amount: Number(amount.replace(',', '.')) })
  }

  const swap = () => onPairChange(to, from)
  // Hide a previous result once the user picks another pair, so it never contradicts the selects.
  const fetched = conversion.data?.result
  const result = fetched && fetched.from === from && fetched.to === to ? fetched : undefined
  const error = conversion.error ?? save.error

  return (
    <section className="card" aria-labelledby="converter-title">
      <h2 id="converter-title">Converter</h2>
      <form className="converter" onSubmit={submit} noValidate>
        <div className="field">
          <label htmlFor="amount">Valor</label>
          <input
            id="amount"
            inputMode="decimal"
            value={amount}
            onChange={(e) => setAmount(e.target.value)}
            aria-invalid={fieldError(error, 'amount') !== undefined}
          />
          {fieldError(error, 'amount') && <span className="field__error">{fieldError(error, 'amount')}</span>}
        </div>
        <CurrencySelect id="from" label="De" value={from} options={currencies.data} onChange={(v) => onPairChange(v, to)} />
        <button type="button" className="button button--icon" onClick={swap} aria-label="Inverter moedas">
          ⇄
        </button>
        <CurrencySelect
          id="to"
          label="Para"
          value={to}
          options={currencies.data}
          onChange={(v) => onPairChange(from, v)}
          error={fieldError(error, 'to')}
        />
        <button type="submit" className="button" disabled={conversion.isFetching}>
          {conversion.isFetching ? 'Convertendo…' : 'Converter'}
        </button>
      </form>

      {result && (
        <div className="result" aria-live="polite">
          <p className="result__value">
            {formatMoney(result.amount, result.from)} = <strong>{formatMoney(result.converted_amount, result.to)}</strong>
          </p>
          <p className="result__meta">
            1 {result.from} = {formatRate(result.rate)} {result.to} · cotação de {formatDate(result.rate_date)}
          </p>
          {result.stale && <StaleNotice date={result.rate_date} />}
          <button
            type="button"
            className="button button--ghost"
            disabled={save.isPending}
            onClick={() => save.mutate({ from: result.from, to: result.to, amount: result.amount })}
          >
            {save.isPending ? 'Salvando…' : 'Salvar no histórico'}
          </button>
        </div>
      )}
    </section>
  )
}
