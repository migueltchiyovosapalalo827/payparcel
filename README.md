# PayParcel

**Plataforma FinTech de compra parcelada no cartão (Buy Now, Pay Later — BNPL)**

> Projecto de portfólio em modo sandbox/simulação. Não movimenta dinheiro real e não constitui um serviço de crédito. Inspirado no conceito BNPL (ex.: Floa), mas construído como plataforma fictícia original.

## O que é

O PayParcel permite que um cliente compre um produto ou serviço (ex.: €600) e escolha pagar em prestações no cartão:

| Plano | Prestação |
|-------|-----------|
| 3x    | €200      |
| 4x    | €150      |
| 6x    | €100      |
| 12x   | €50       |

O sistema cria o plano de pagamento, agenda as prestações, processa os pagamentos (via provider simulado com tokenização), regista tudo num **ledger financeiro imutável** e notifica cliente e comerciante.

## Stack

| Camada | Tecnologias |
|--------|-------------|
| Backend | PHP 8.4+, Laravel 12+, Modular Monolith |
| Base de dados | PostgreSQL |
| Cache / Sessões | Redis |
| Mensageria | RabbitMQ |
| Frontend | PWA — Vue 3, TypeScript, Vite, Pinia, Tailwind CSS |
| Infra | Docker Compose, Nginx, GitHub Actions (CI/CD), AWS staging (ECS Fargate, RDS, CloudFront) |
| Testes | Pest (backend), Playwright (E2E) |

## Desenvolvimento guiado por documentação

Este projecto é desenvolvido de forma **documentation-first**: todas as decisões de negócio, arquitectura, dados e código estão documentadas em `docs/` **antes** da implementação. Cada sprint referencia estes documentos como fonte de verdade.

### Índice da documentação

| Documento | Conteúdo |
|-----------|----------|
| [01-visao-negocio.md](docs/01-visao-negocio.md) | Problema, proposta de valor, personas, fluxos de negócio, âmbito do MVP |
| [02-requisitos.md](docs/02-requisitos.md) | Requisitos funcionais por módulo e requisitos não-funcionais |
| [03-arquitetura.md](docs/03-arquitetura.md) | Arquitectura do sistema, Modular Monolith, estrutura de domínios |
| [04-modelo-dados.md](docs/04-modelo-dados.md) | ERD completo: tabelas, colunas, tipos, índices, constraints, enums |
| [05-dominio-financeiro.md](docs/05-dominio-financeiro.md) | Ledger, estados de pagamento, idempotência, providers, risk engine |
| [06-api.md](docs/06-api.md) | Convenções REST, autenticação, catálogo de endpoints |
| [07-frontend-pwa.md](docs/07-frontend-pwa.md) | Estrutura da PWA, rotas, stores, offline, push notifications |
| [08-seguranca.md](docs/08-seguranca.md) | RBAC, tokenização, OWASP, audit logs, gestão de secrets |
| [09-padroes-codigo.md](docs/09-padroes-codigo.md) | Convenções PHP/Laravel, Vue/TypeScript, testes, git |
| [10-infraestrutura.md](docs/10-infraestrutura.md) | Docker Compose, ambientes, CI/CD, plano AWS |
| [11-roadmap.md](docs/11-roadmap.md) | Sprints 1–10 com entregáveis e critérios de aceitação |
| [docs/decisoes/](docs/decisoes/) | Architecture Decision Records (ADRs) |

## Como executar

### Com Docker (recomendado)

```bash
docker compose up -d
docker compose exec app php artisan migrate --seed
# API: http://localhost:8080/api/v1/health
# Emails (Mailpit): http://localhost:8025
# Filas (RabbitMQ): http://localhost:15672 (payparcel / secret)
```

### Sem Docker (PHP 8.4+ local, SQLite)

```bash
cd backend
composer install
php artisan migrate --seed
php artisan serve
# API: http://localhost:8000/api/v1/health
```

```bash
cd frontend
npm install
npm run dev
# PWA: http://localhost:5173 (o Vite faz proxy de /api para :8000)
```

Contas de demonstração (password `password`): `admin@payparcel.test`, `miguel@demo.test`, `ana@demo.test`, `gestor@techstore.test`, `operador@techstore.test`.

Com Docker, a PWA fica em http://localhost:8080 (Nginx) e o Vite em http://localhost:5173. No sandbox, as orders submetidas são auto-aprovadas (`PAYPARCEL_AUTO_APPROVE_ORDERS`) **depois** do risk engine (a avaliação fica auditada). O assistente usa o simulador por omissão (`PAYPARCEL_LLM_DRIVER=simulator`); um LLM OpenAI-compatible é opcional.

### Imagem de produção (ensaio local / CI)

Sem publicar portas de Postgres, Redis ou RabbitMQ. O `APP_KEY` no compose de produção é só para o smoke local.

```bash
docker compose -f docker-compose.prod.yml up -d --build
docker compose -f docker-compose.prod.yml run --rm --no-deps --entrypoint php app artisan migrate --force
./scripts/smoke.sh http://127.0.0.1:8080
./scripts/rollback-rehearsal.sh
docker compose -f docker-compose.prod.yml down -v
# Se a porta 8080 já estiver ocupada pelo compose de desenvolvimento:
# SMOKE_PORT=18080 docker compose -f docker-compose.prod.yml up -d --build
# ./scripts/smoke.sh http://127.0.0.1:18080
```

Staging AWS: ver [`infra/terraform/README.md`](infra/terraform/README.md). Runbooks em [`docs/runbooks/`](docs/runbooks/).

### Qualidade

```bash
cd backend
./vendor/bin/pint --test      # code style
./vendor/bin/phpstan analyse  # análise estática (nível 8)
./vendor/bin/pest             # testes

cd frontend
npm run lint
npm run typecheck
npm test                      # Vitest
npm run test:e2e              # Playwright (sobe API SQLite + preview)
# Na primeira vez: npx playwright install chromium --with-deps
```

## Estado actual

- [x] Documentação completa do projecto
- [x] Sprint 1 — Foundation (Laravel + PostgreSQL + Docker + Auth)
- [x] Sprint 2 — Commerce (Products, Orders)
- [x] Sprint 3 — Installments
- [x] Sprint 4 — Payments + Webhooks
- [x] Sprint 5 — Financial Core (Ledger)
- [x] Sprint 6 — Async (Redis, RabbitMQ, Notifications)
- [x] Sprint 7 — Frontend PWA
- [x] Sprint 8 — Áreas Merchant e Admin
- [x] Sprint 9 — Cloud (AWS, CI/CD, Monitoring)
- [x] Sprint 10 — AI / Risk Engine

## Aviso legal

Este projecto é exclusivamente educativo/demonstrativo. Não presta serviços financeiros, não processa pagamentos reais e não efectua avaliação de crédito real. Qualquer semelhança com produtos comerciais serve apenas de inspiração conceptual.
