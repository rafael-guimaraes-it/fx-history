const LOCALE = 'pt-BR'

export function formatMoney(value: number, currency: string): string {
  return new Intl.NumberFormat(LOCALE, { style: 'currency', currency, maximumFractionDigits: 2 }).format(value)
}

export function formatRate(value: number): string {
  return new Intl.NumberFormat(LOCALE, { minimumFractionDigits: 4, maximumFractionDigits: 6 }).format(value)
}

/** Formats an ISO date (YYYY-MM-DD) without timezone shifts. */
export function formatDate(isoDate: string): string {
  const [year, month, day] = isoDate.slice(0, 10).split('-')
  return `${day}/${month}/${year}`
}

export function formatShortDate(isoDate: string): string {
  return formatDate(isoDate).slice(0, 5)
}

export function formatDateTime(iso: string): string {
  return new Intl.DateTimeFormat(LOCALE, { dateStyle: 'short', timeStyle: 'short' }).format(new Date(iso))
}

export function percentChange(first: number, last: number): number {
  return first === 0 ? 0 : ((last - first) / first) * 100
}

export function formatPercent(value: number): string {
  const formatted = new Intl.NumberFormat(LOCALE, { maximumFractionDigits: 2, signDisplay: 'exceptZero' }).format(value)
  return `${formatted}%`
}
