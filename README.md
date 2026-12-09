# fx-history

![CI](https://github.com/rafael-guimaraes-it/fx-history/actions/workflows/ci.yml/badge.svg)

Conversor de moedas com histórico de câmbio, para quem viaja ou compra em moeda estrangeira.

![Demonstração do fx-history](docs/screenshots/demo.gif)

## Funcionalidades
- Conversão entre 31 moedas com a cotação de referência do dia.
- Gráfico do histórico do par em 30, 90 ou 365 dias, com variação no período.
- Conversões salvas, com paginação e filtro por moeda feitos no servidor.
- Aviso de "cotação desatualizada" quando a fonte externa cai e o app responde com o último valor conhecido.

> As cotações são as de referência do Banco Central Europeu (via [Frankfurter](https://frankfurter.dev)), publicadas uma vez por dia útil. Não são cotações em tempo real.

## Stack
React · TypeScript · TanStack Query · Recharts · Laravel 13 · PHP 8.3 · PostgreSQL · Docker · GitHub Actions

## Decisões técnicas
**A fonte de cotações é um detalhe trocável, e a falha dela não derruba o app.**
- O app depende só da interface `RateSource`. A implementação (`FrankfurterRateSource`) é escolhida no container a partir de `config/rates.php`. Pra adicionar outra fonte, basta criar uma classe nova, sem tocar em controller nem na regra de negócio.
- Toda chamada externa tem timeout explícito. O `RateService` guarda duas cópias: um cache curto, para não repetir a mesma chamada a uma API gratuita e sem SLA, e o "último valor conhecido". Se o provedor falhar, o usuário recebe esse valor marcado como `stale: true` e a tela mostra o aviso. Só quando não existe nenhum valor anterior a API responde 503, com mensagem genérica.
- Ao salvar uma conversão, a cotação usada é sempre buscada pelo servidor. O valor enviado pelo cliente é ignorado.
- Esses caminhos de falha têm testes (`Http::fake`): timeout, erro 500, payload inesperado e fallback.

## Como rodar
Pré-requisito: Docker.

```bash
cp .env.example .env          # Windows: copy .env.example .env
docker compose up -d --build --wait   # instala dependências e roda as migrations
docker compose exec backend php artisan db:seed   # opcional: conversões fictícias
```

- Frontend: http://localhost:5173
- API: http://localhost:8000/api (ex.: `/api/convert?from=USD&to=BRL&amount=100`)

Se a porta 8000 ou 5173 já estiver em uso, ajuste `BACKEND_PORT`, `FRONTEND_PORT` e `VITE_API_URL` no `.env`.

**Testes**
```bash
docker compose exec backend php artisan test
docker compose exec frontend npm run lint
docker compose exec frontend npm run typecheck
docker compose exec frontend npm test
```

### Endpoints
| Método | Rota | Descrição |
|---|---|---|
| GET | `/api/currencies` | Moedas suportadas |
| GET | `/api/convert?from&to&amount` | Converte um valor |
| GET | `/api/rates/history?from&to&range=30\|90\|365` | Série histórica do par |
| GET | `/api/conversions?currency&page&per_page` | Conversões salvas (paginadas) |
| POST | `/api/conversions` | Salva uma conversão `{from, to, amount}` |

Todas as respostas seguem o formato `{success, message, data}`. As listagens trazem também o bloco `pagination`.

## Próximos passos
- Cripto via CoinGecko, como segunda implementação de `RateSource`
- Login e conversões por usuário
- Alertas de cotação por e-mail, com fila
- PWA
- Outros idiomas

## Autor
Rafael Guimarães · [LinkedIn](https://www.linkedin.com/in/rafael-guimarães-944068308) · [GitHub](https://github.com/rafael-guimaraes-it)
