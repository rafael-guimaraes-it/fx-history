# fx-history 💱

[![CI](https://github.com/rafael-guimaraes-it/fx-history/actions/workflows/ci.yml/badge.svg)](https://github.com/rafael-guimaraes-it/fx-history/actions/workflows/ci.yml)

Conversor de moedas com **histórico de câmbio**, para quem viaja ou compra em moeda estrangeira: converte valores com a cotação do dia, mostra a evolução do par em gráfico e guarda as conversões feitas. Se a fonte de cotações cair, o app **continua respondendo** com o último valor conhecido e avisa que o dado está desatualizado.

> Projeto pessoal de portfólio · React + TypeScript · Laravel 13 · PostgreSQL · Docker · 33 testes

![Demonstração do fx-history: conversão, gráfico em 30/90/365 dias, inversão de moedas e conversões salvas com paginação](docs/screenshots/demo.gif)

---

## ✨ O que ele faz

- **Converte** entre 31 moedas com a cotação de referência do dia.
- **Histórico do par** em 30, 90 ou 365 dias, com a variação no período.
- **Conversões salvas,** com paginação e filtro por moeda feitos no servidor.
- **Aviso de cotação desatualizada** quando a fonte externa está fora do ar e o app usa o último valor conhecido.

> As cotações são as de referência do Banco Central Europeu (via [Frankfurter](https://frankfurter.dev)), publicadas uma vez por dia útil. Não são cotações em tempo real.

## 🔎 Destaques técnicos

1. **A fonte de cotações é um detalhe trocável.** O app depende só da interface `RateSource`; a implementação (`FrankfurterRateSource`) é escolhida no container a partir de `config/rates.php`. Uma fonte nova é uma classe nova, sem tocar em controller nem em regra de negócio.
2. **A falha do terceiro não derruba o app.** Toda chamada externa tem timeout explícito. O `RateService` guarda um cache curto (para não repetir a mesma chamada a uma API gratuita e sem SLA) e o *último valor conhecido*. Se o provedor falha, a resposta sai com `stale: true` e a tela avisa. Só sem nenhum valor anterior a API responde 503, com mensagem genérica.
3. **O servidor não confia no cliente.** Ao salvar uma conversão, a cotação é sempre buscada no backend; um `rate` enviado pelo navegador é ignorado (e há teste para isso).
4. **Contrato da API enxuto.** Sucesso vem em `{data}` (listagens com o bloco `pagination` completo) e erro em `{message}`, mais `errors` por campo no 422, que é o formato nativo do Laravel. Sem campo `success`: quem diz se deu certo é o status HTTP, e não existe chance de os dois discordarem. Paginação e filtro acontecem no banco, nunca no front.
5. **Controller fino.** Validação em FormRequest, regra em Actions (`ConvertAmount`, `SaveConversion`, `ListConversions`), resposta em API Resource. Moedas e períodos são Backed Enums.
6. **Erros com nome no front.** Uma classe `ApiError` com `statusCode` e erros por campo; 422 nunca é repetido, e a tela mostra uma mensagem própria por situação, nunca o texto cru do servidor.
7. **Rápido também no Windows.** O `vendor` fica num volume do Docker e o PHP roda com opcache: cada chamada caiu de 3–5 s para ~200 ms.
8. **33 testes:** 21 no back (sucesso, validação 422, timeout, erro 500, payload inesperado, fallback e formato do erro, com `Http::fake`) e 12 no front (cliente HTTP, formatação e paginação da tabela).

## 🧱 Stack

**Frontend:** React 19 · TypeScript (strict) · Vite · TanStack Query · Recharts
**Backend:** Laravel 13 · PHP 8.3
**Banco:** PostgreSQL 16 (SQLite em memória nos testes)
**Infra:** Docker Compose · GitHub Actions

## 🏗️ Arquitetura

```
React ──HTTP /api──▶ Laravel ──▶ PostgreSQL
 (TanStack Query)      │  FormRequest → Action → API Resource  {data} · erro {message}
                       └── RateService ──▶ RateSource (interface)
                             │  cache curto + último valor conhecido
                             └── FrankfurterRateSource ──▶ api.frankfurter.dev (BCE)
```

Frontend, por módulo: `types/` → `services/` (HTTP) → `hooks/` (TanStack Query) → `components/` e `pages/`. Página nunca faz `fetch` direto.

<details>
<summary><b>Endpoints da API</b></summary>

Sucesso em `{ "data": ... }` (listagens com `pagination`); erro em `{ "message" }`, com `errors` por campo na validação (422).

| Método | Rota | O que faz |
|---|---|---|
| GET | `/api/currencies` | Moedas suportadas |
| GET | `/api/convert?from&to&amount` | Converte um valor |
| GET | `/api/rates/history?from&to&range=30\|90\|365` | Série histórica do par |
| GET | `/api/conversions?currency&page&per_page` | Conversões salvas (paginadas) |
| POST | `/api/conversions` | Salva uma conversão `{from, to, amount}` |

</details>

---

## 🚀 Como rodar localmente

Pré-requisito: [Docker](https://www.docker.com/).

```bash
cp .env.example .env                  # Windows: copy .env.example .env
docker compose up -d --build --wait   # instala dependências e roda as migrations
docker compose exec backend php artisan db:seed   # opcional: conversões fictícias
```

- Frontend: http://localhost:5173
- API: http://localhost:8000/api (ex.: `/api/convert?from=USD&to=BRL&amount=100`)

Se a porta 8000 ou 5173 já estiver em uso, ajuste `BACKEND_PORT`, `FRONTEND_PORT` e `VITE_API_URL` no `.env`.

## 🧪 Testes

```bash
docker compose exec backend php artisan test
docker compose exec frontend npm run lint
docker compose exec frontend npm run typecheck
docker compose exec frontend npm test
```

Os testes não chamam a API de cotações de verdade: `Http::fake()` simula sucesso, timeout, erro e resposta fora do formato. A cada push, o **GitHub Actions** ([`.github/workflows/ci.yml`](.github/workflows/ci.yml)) roda Pint e testes no back, e lint, typecheck e testes no front.

O GIF do topo é gravado por script: [`scripts/record-demo.mjs`](scripts/record-demo.mjs) (Playwright).

## ⚠️ Limitações conhecidas

- **Cotações diárias, não em tempo real:** o BCE publica uma vez por dia útil.
- **31 moedas**, as publicadas pelo BCE. Sem cripto por enquanto.
- **Sem login:** as conversões salvas são compartilhadas por quem usa a instância.

## 🗺️ Próximos passos

- Cripto via CoinGecko, como segunda implementação de `RateSource`
- Login e conversões por usuário
- Alertas de cotação por e-mail, com fila
- Deploy com demo pública

---

## 👤 Autor

Rafael Guimarães · [LinkedIn](https://www.linkedin.com/in/rafael-guimar%C3%A3es-944068308) · [GitHub](https://github.com/rafael-guimaraes-it)

## 📄 Licença

[MIT](LICENSE)
