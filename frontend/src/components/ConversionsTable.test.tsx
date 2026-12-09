import { QueryClientProvider } from '@tanstack/react-query'
import { render, screen } from '@testing-library/react'
import userEvent from '@testing-library/user-event'
import { beforeEach, describe, expect, it, vi } from 'vitest'
import { createQueryClient } from '../lib/queryClient'
import { fetchConversions } from '../services/conversionsService'
import { fetchCurrencies } from '../services/ratesService'
import { ConversionsTable } from './ConversionsTable'

vi.mock('../services/conversionsService')
vi.mock('../services/ratesService')

const conversion = {
  id: 1,
  from: 'USD',
  to: 'BRL',
  amount: 100,
  rate: 5.5,
  converted_amount: 550,
  rate_date: '2026-12-08',
  created_at: '2026-12-09T10:00:00Z',
}

function renderTable() {
  return render(
    <QueryClientProvider client={createQueryClient()}>
      <ConversionsTable />
    </QueryClientProvider>,
  )
}

describe('ConversionsTable', () => {
  beforeEach(() => {
    vi.mocked(fetchCurrencies).mockResolvedValue(['USD', 'BRL'])
  })

  it('shows the empty state', async () => {
    vi.mocked(fetchConversions).mockResolvedValue({
      success: true,
      message: 'OK',
      data: [],
      pagination: { page: 1, per_page: 10, total: 0, last_page: 1 },
    })

    renderTable()

    expect(await screen.findByText(/Nenhuma conversão salva ainda/)).toBeInTheDocument()
  })

  it('asks the server for the next page', async () => {
    vi.mocked(fetchConversions).mockResolvedValue({
      success: true,
      message: 'OK',
      data: [conversion],
      pagination: { page: 1, per_page: 10, total: 25, last_page: 3 },
    })

    renderTable()
    await userEvent.click(await screen.findByRole('button', { name: 'Próxima' }))

    expect(fetchConversions).toHaveBeenLastCalledWith({ currency: null, page: 2, perPage: 10 })
  })

  it('resets to page 1 when filtering by currency', async () => {
    vi.mocked(fetchConversions).mockResolvedValue({
      success: true,
      message: 'OK',
      data: [conversion],
      pagination: { page: 1, per_page: 10, total: 1, last_page: 1 },
    })

    renderTable()
    await screen.findByRole('option', { name: 'BRL' })
    await userEvent.selectOptions(screen.getByLabelText('Moeda'), 'BRL')

    expect(fetchConversions).toHaveBeenLastCalledWith({ currency: 'BRL', page: 1, perPage: 10 })
  })
})
