import { afterEach, describe, expect, it, vi } from 'vitest'
import { ApiError, request, shouldRetry } from './apiClient'

function mockFetch(status: number, body: unknown) {
  vi.stubGlobal('fetch', vi.fn().mockResolvedValue(new Response(JSON.stringify(body), { status })))
}

afterEach(() => vi.unstubAllGlobals())

describe('apiClient', () => {
  it('returns the envelope on success', async () => {
    mockFetch(200, { data: ['USD'] })
    await expect(request('/currencies')).resolves.toEqual({ data: ['USD'] })
  })

  it('throws ApiError with status and field errors on 422', async () => {
    mockFetch(422, { message: 'Invalid', errors: { amount: ['Too small'] } })

    const error = await request('/convert').catch((e: unknown) => e)

    expect(error).toBeInstanceOf(ApiError)
    expect((error as ApiError).statusCode).toBe(422)
    expect((error as ApiError).errors.amount).toEqual(['Too small'])
  })

  it('uses the server message on errors without field errors', async () => {
    mockFetch(503, { message: 'Rates unavailable' })
    await expect(request('/convert')).rejects.toMatchObject({ statusCode: 503, message: 'Rates unavailable', errors: {} })
  })

  it('rejects a 200 without a data envelope', async () => {
    mockFetch(200, { foo: 'bar' })
    await expect(request('/convert')).rejects.toBeInstanceOf(ApiError)
  })

  it('maps network failures to status 0', async () => {
    vi.stubGlobal('fetch', vi.fn().mockRejectedValue(new TypeError('Failed to fetch')))
    await expect(request('/x')).rejects.toMatchObject({ statusCode: 0 })
  })

  it('never retries validation errors', () => {
    expect(shouldRetry(0, new ApiError('x', 422))).toBe(false)
    expect(shouldRetry(0, new ApiError('x', 503))).toBe(true)
    expect(shouldRetry(2, new ApiError('x', 503))).toBe(false)
  })
})
