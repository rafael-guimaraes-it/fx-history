# fx-history

## Objetivo
Converter valores e ver o histórico de câmbio, para quem viaja ou compra em moeda estrangeira.
Projeto de portfólio: o objetivo nº 1 é terminar e publicar.

Cotações diárias do Banco Central Europeu via [Frankfurter](https://frankfurter.dev/v1/) (sem chave). Não são cotações em tempo real.

## Stack
- Backend: Laravel 12 (API) · PHP 8.3 · PostgreSQL 16
- Frontend: React + TypeScript (Vite) · TanStack Query
- Docker Compose · GitHub Actions

## Comandos
```bash
cp .env.example .env
docker compose up -d --build --wait   # composer install + migrations no entrypoint
docker compose exec backend php artisan db:seed
docker compose exec backend php artisan test
docker compose exec frontend npm run lint
docker compose exec frontend npm run typecheck
docker compose exec frontend npm test
```
Frontend em http://localhost:5173 · API em http://localhost:8000/api

## Escopo do MVP
1. Converter um valor entre duas moedas usando a cotação do dia.
2. Gráfico do histórico do par em 30, 90 ou 365 dias.
3. Salvar conversões e listar com paginação e filtro por moeda, tudo no servidor.
4. Aviso de "cotação de dd/mm, fonte indisponível" quando a API externa cair e o app servir o cache.

**Diferencial técnico:** interface `RateSource` (implementação trocável via container), com timeout explícito,
cache com motivo (respeitar a API externa) e fallback para o último valor conhecido. Testes de falha com `Http::fake`.

**Depois (fora do MVP):** cripto via CoinGecko (segunda implementação de `RateSource`), login, alertas de cotação
por e-mail com fila, PWA, outros idiomas.

**Prazo:** 4 fins de semana.
- FS1: Docker, CI e endpoint de conversão com testes.
- FS2: histórico, cache e fallback.
- FS3: front completo.
- FS4: README, print, checklist de publicação e deploy grátis.

## Convenções
- Código, nomes e comentários em inglês. Commits em português.
- Nada de código, SQL, nomes de tabela, endpoints ou dados da clínica/empregador. Projeto escrito do zero.

## Padrões técnicos

**Backend (Laravel)**
- Chamada externa sempre com timeout explícito (`Http::timeout(5)`). A falha do terceiro não derruba a ação principal: `try/catch` com `report($e)` e, quando der, servir o último valor em cache com aviso de "dado desatualizado".
- Integração externa atrás de uma interface (`RateSource`), com implementação trocável via container.
- Resposta da API: sucesso em `{data}`, erro em `{message}` (+ `errors` no 422, formato nativo do Laravel). Sem campo `success`: o status HTTP já diz. Listagens com bloco `pagination` completo (`page`, `per_page`, `total`, `last_page`). Paginação sempre no servidor.
- Controller fino: valida (FormRequest), chama a regra (Action/Service) e devolve a resposta (API Resource). Regra de negócio nunca no controller.
- Valores fixos em `config/`. `env()` só dentro de `config/` e sempre com valor padrão.
- Status e tipos como Backed Enum em `app/Enums/`, nunca strings soltas.
- Cache com motivo. Chave montada num único lugar e versionada quando o formato mudar. Quem grava invalida (`forget`).
- Erro para o cliente é mensagem genérica. Nunca devolver `$e->getMessage()`: `report($e)` e mensagem legível.
- Banco só por migrations, com seeders de dados fictícios.
- Testes de feature nos endpoints críticos (sucesso, validação 422, falha do serviço externo com `Http::fake`).

**Frontend (React + TypeScript)**
- TypeScript strict, zero `any`, sem `@ts-ignore` sem justificativa.
- Receita de módulo, nesta ordem: tipos (`src/types/`) → chamadas HTTP (`src/services/`) → hooks do TanStack Query (`src/hooks/`) → página e componentes. Página nunca faz `fetch` direto.
- Erro padronizado: classe `ApiError` com `statusCode` e `errors`. Nunca repetir um 422 (`retry: (n, e) => e.statusCode !== 422 && n < 2`). Mutations invalidam as queries afetadas no `onSuccess`.
- Toast de erro dentro de `useEffect`, nunca no corpo do render.
- Formatação centralizada em `src/lib/utils.ts` (moeda, data, número). Nada de `Intl` solto nos componentes.
- Estados explícitos em toda tela: carregando, vazio, erro.

**Qualidade**
- GitHub Actions rodando lint, typecheck e testes em todo push. Badge do CI no README.
- Um único arquivo de contexto de IA (este `CLAUDE.md`).

**Não fazer:** models gigantes com SQL bruto, deploy sem migrations nem CI, front sem testes, cache em tudo "por via das dúvidas".
