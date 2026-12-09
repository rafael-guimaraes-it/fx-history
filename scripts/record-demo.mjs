// Records docs/screenshots/demo.gif: a full walkthrough of the running app.
//
// Usage (app must be running via docker compose):
//   npm i --no-save playwright && npx playwright install chromium
//   FRONT_URL=http://localhost:5173 node scripts/record-demo.mjs
// Requires ffmpeg on PATH to convert the recorded video into a GIF.
import { chromium } from 'playwright'
import { execFileSync } from 'node:child_process'
import { mkdtempSync, readdirSync, rmSync } from 'node:fs'
import { tmpdir } from 'node:os'
import { join, resolve } from 'node:path'

const FRONT_URL = process.env.FRONT_URL ?? 'http://localhost:5173'
const OUT = resolve(process.env.OUT ?? 'docs/screenshots/demo.gif')
const size = { width: 1280, height: 900 }
const videoDir = mkdtempSync(join(tmpdir(), 'fx-demo-'))

const browser = await chromium.launch()

// Warm-up pass (not recorded) so the video doesn't start with cold-cache spinners.
const warmup = await browser.newPage()
await warmup.goto(FRONT_URL)
await warmup.getByRole('cell').first().waitFor({ timeout: 60_000 })
await warmup.close()

const context = await browser.newContext({
  viewport: size,
  colorScheme: 'dark',
  locale: 'pt-BR',
  recordVideo: { dir: videoDir, size },
})
const page = await context.newPage()
const pause = (ms) => page.waitForTimeout(ms)
const apiCall = (path) => page.waitForResponse((r) => r.url().includes(path) && r.ok(), { timeout: 30_000 })

await page.goto(FRONT_URL)
await page.getByText(/no período/).waitFor({ timeout: 60_000 })
await page.getByRole('cell').first().waitFor()
await pause(1500)

// 1. Convert
const amount = page.getByLabel('Valor', { exact: true })
await amount.click()
await amount.fill('')
await amount.pressSequentially('250', { delay: 120 })
await page.getByLabel('De', { exact: true }).selectOption('EUR')
await pause(800)
await Promise.all([apiCall('/convert'), page.getByRole('button', { name: 'Converter', exact: true }).click()])
await page.getByText(/cotação de \d{2}\/\d{2}\/\d{4}/).first().waitFor()
await pause(1800)

// 2. Save it and see it at the top of the list
await Promise.all([apiCall('/conversions?'), page.getByRole('button', { name: 'Salvar no histórico' }).click()])
await page.getByText('Conversão salva no histórico.').waitFor()
await pause(1800)

// 3. History ranges
await Promise.all([apiCall('range=90'), page.getByRole('button', { name: '90 dias' }).click()])
await pause(1800)
await Promise.all([apiCall('range=365'), page.getByRole('button', { name: '1 ano' }).click()])
await pause(2200)

// 4. Swap currencies
await Promise.all([apiCall('from=BRL'), page.getByRole('button', { name: 'Inverter moedas' }).click()])
await pause(2000)

// 5. Server-side pagination and filter
await page.getByRole('button', { name: 'Próxima' }).scrollIntoViewIfNeeded()
await Promise.all([apiCall('page=2'), page.getByRole('button', { name: 'Próxima' }).click()])
await pause(1500)
await Promise.all([apiCall('currency=JPY'), page.getByLabel('Moeda', { exact: true }).selectOption('JPY')])
await pause(2000)
await page.getByLabel('Moeda', { exact: true }).selectOption('')
await pause(800)
await page.evaluate(() => window.scrollTo({ top: 0, behavior: 'smooth' }))
await pause(1500)

await context.close()
await browser.close()

const video = join(videoDir, readdirSync(videoDir).find((f) => f.endsWith('.webm')))
const palette = join(videoDir, 'palette.png')
const filters = 'fps=10,scale=960:-1:flags=lanczos'
execFileSync('ffmpeg', ['-y', '-loglevel', 'error', '-i', video, '-vf', `${filters},palettegen=stats_mode=diff`, palette])
execFileSync('ffmpeg', [
  '-y', '-loglevel', 'error', '-i', video, '-i', palette,
  '-lavfi', `${filters}[x];[x][1:v]paletteuse=dither=bayer:bayer_scale=5:diff_mode=rectangle`,
  OUT,
])
rmSync(videoDir, { recursive: true, force: true })
console.info(`GIF written to ${OUT}`)
