import type { CurrencyCode } from '../types/rates'

interface Props {
  id: string
  label: string
  value: CurrencyCode
  options: CurrencyCode[]
  onChange: (value: CurrencyCode) => void
  error?: string
}

export function CurrencySelect({ id, label, value, options, onChange, error }: Props) {
  return (
    <div className="field">
      <label htmlFor={id}>{label}</label>
      <select id={id} value={value} onChange={(e) => onChange(e.target.value)} aria-invalid={error !== undefined}>
        {options.map((code) => (
          <option key={code} value={code}>
            {code}
          </option>
        ))}
      </select>
      {error && <span className="field__error">{error}</span>}
    </div>
  )
}
