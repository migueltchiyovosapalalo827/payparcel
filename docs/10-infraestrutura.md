# 10 — Infraestrutura

## 1. Estrutura do repositório

```
payparcel/
├── docs/                  # Esta documentação
│   ├── decisoes/          # ADRs
│   └── runbooks/          # Restore BD, secrets, webhooks
├── backend/               # Laravel
├── frontend/              # Vue 3 PWA
├── docker/                # Dockerfiles e configs (nginx, php)
├── infra/terraform/       # Staging AWS
├── scripts/               # smoke, rollback, ecs-release
├── docker-compose.yml
├── docker-compose.prod.yml
├── .github/workflows/     # CI/CD
└── README.md
```

Monorepo: backend e frontend versionados juntos — simplifica sincronização do contrato da API neste contexto.

## 2. Docker Compose (desenvolvimento)

| Serviço | Imagem/base | Responsabilidade | Portas (host) |
|---------|-------------|------------------|----------------|
| `nginx` | nginx:alpine | Reverse proxy: `/api` → app, `/` → frontend build (ou proxy p/ Vite em dev) | 8080 |
| `app` | php:8.4-fpm (custom) | Laravel (PHP-FPM) | — |
| `frontend` | node:22-alpine | Vite dev server (apenas em dev) | 5173 |
| `postgres` | postgres:16-alpine | Base de dados | 5432 (apenas dev) |
| `redis` | redis:7-alpine | Cache, sessões, rate limiting, locks | — |
| `rabbitmq` | rabbitmq:3-management-alpine | Broker de filas | 15672 (management UI, dev) |
| `worker` | mesma imagem do `app` | `php artisan queue:work` (consome RabbitMQ) | — |
| `scheduler` | mesma imagem do `app` | `php artisan schedule:work` | — |
| `mailpit` | axllent/mailpit | Captura de emails em dev | 8025 |

Regras:

- Uma única imagem PHP para `app`, `worker` e `scheduler` (comportamento difere só no command).
- Containers non-root; healthchecks em postgres/redis/rabbitmq; `depends_on` com `condition: service_healthy`.
- Volumes nomeados para dados (postgres, rabbitmq); bind mounts do código apenas em dev.
- Serviços de dados sem portas públicas fora de dev.

### Dockerfile PHP (multi-stage)

```
base    → php:8.4-fpm + extensões (pdo_pgsql, redis, amqp, bcmath, opcache)
dev     → base + xdebug + composer
prod    → base + código + composer install --no-dev + opcache agressivo
```

## 3. Variáveis de ambiente principais

| Variável | Exemplo (dev) | Notas |
|----------|----------------|-------|
| `APP_ENV` / `APP_DEBUG` | `local` / `true` | `false` fora de dev |
| `DB_CONNECTION` | `pgsql` | |
| `DB_HOST` / `DB_DATABASE` | `postgres` / `payparcel` | |
| `REDIS_HOST` | `redis` | |
| `QUEUE_CONNECTION` | `rabbitmq` | |
| `RABBITMQ_HOST` | `rabbitmq` | Em staging AWS: AMQPS (`RABBITMQ_SSL=true`, porto 5671) |
| `MAIL_MAILER` / `MAIL_HOST` | `smtp` / `mailpit` | |
| `PAYPARCEL_PAYMENT_PROVIDER` | `fake` | `stripe` no futuro |
| `PAYPARCEL_WEBHOOK_SECRET` | (gerado) | HMAC dos webhooks |
| `SANCTUM_STATEFUL_DOMAINS` / CORS | domínio da PWA | |

`.env.example` mantido actualizado; `.env` nunca commitado.

## 4. CI/CD — GitHub Actions

### Pipeline `ci.yml` (em todos os PRs e push para main)

```mermaid
flowchart LR
    push[push / PR] --> lintB["Backend: Pint + PHPStan + Pest + audit"]
    push --> lintF["Frontend: ESLint + tsc + Vitest + audit"]
    push --> tf["Terraform fmt + validate"]
    lintB --> images["docker build imagens prod"]
    lintF --> images
    lintB --> e2e["Playwright E2E"]
    lintF --> e2e
    images --> smoke["compose.prod: smoke + rollback"]
```

| Job | Passos | Falha se |
|-----|--------|----------|
| backend | Pint `--test`, PHPStan nível 8, Pest, `composer audit` | qualquer erro |
| frontend | ESLint, `vue-tsc --noEmit`, Vitest, `npm audit --audit-level=high` | warnings / teste / vuln high |
| e2e | Playwright nos fluxos críticos | fluxo quebra |
| images | `docker build` PHP, nginx ECS, frontend prod | build falha |
| terraform | `fmt -check`, `init -backend=false`, `validate` | HCL inválido |
| compose-smoke | `docker-compose.prod.yml` + migrate + `scripts/smoke.sh` + `scripts/rollback-rehearsal.sh` | health falha ou rollback não recupera |

### Pipeline `deploy.yml`

Dispara quando o CI em `main` fica verde (ou `workflow_dispatch`). Com `AWS_ROLE_ARN` no environment GitHub `staging`:

1. Login ECR via OIDC (sem access keys).
2. Build + push das imagens PHP e nginx (`:sha` e `:latest`).
3. `npm run build` → `s3 sync` + invalidação CloudFront.
4. Guarda a task definition actual; `scripts/ecs-release.sh` regista uma nova e espera `services-stable`.
5. Smoke em `STAGING_URL/api/v1/health`.
6. Se o smoke falhar, `update-service` volta à task definition anterior e o smoke corre outra vez.

Sem credenciais AWS o job não publica nada — o ensaio de rollback continua a ser o job `compose-smoke` do CI.

## 5. Ambientes

| Ambiente | Onde | Dados | Provider |
|----------|------|-------|----------|
| local | Docker Compose | seeders de demo | Fake |
| ci | GitHub Actions | efémero | Fake |
| staging | AWS (Terraform em `infra/terraform/`) | seeders de demo | Fake |
| production (futuro) | AWS | real (demo pública) | Fake ou sandbox PSP |

## 6. AWS staging

IaC em [`infra/terraform/`](../infra/terraform/). Decisão: [ADR-009](decisoes/ADR-009-aws-ecs-cloudfront.md).

```mermaid
flowchart TB
    U[Utilizador] --> CF[CloudFront]
    CF -->|assets estáticos| S3["S3 (frontend build)"]
    CF -->|"/api/*"| ALB[Application Load Balancer]
    ALB --> ECS["ECS Fargate<br/>app + worker + scheduler"]
    ECS --> RDS[("RDS PostgreSQL")]
    ECS --> EC[("ElastiCache Redis")]
    ECS --> MQx["Amazon MQ (RabbitMQ)"]
    ECS --> CW[CloudWatch Logs + Alarms]
    SM[Secrets Manager] --> ECS
```

| Peça | Serviço AWS |
|------|-------------|
| Frontend | S3 privado + CloudFront (OAC); SPA 403/404 → `index.html` |
| API/Workers | ECS Fargate (imagens no ECR); app = nginx + PHP-FPM sidecar |
| BD | RDS PostgreSQL 16, `publicly_accessible = false`, backups 7 dias, PITR |
| Cache | ElastiCache Redis 7, sem acesso público |
| Filas | Amazon MQ (RabbitMQ) — paridade com dev; AMQPS 5671 |
| DNS/TLS | Route 53 + ACM (us-east-1) se `domain_name` estiver definido; senão hostname CloudFront |
| Secrets | Secrets Manager (`APP_KEY`, passwords); injectados na task, nunca na imagem |
| Observabilidade | CloudWatch: logs JSON (`LOG_CHANNEL=stderr`), `X-Correlation-Id`, alarmes 5xx / `MessageReadyCount` / `reconciliation_failed` |
| Deploy | GitHub Actions OIDC → ECR + S3 + ECS |

Custos controlados: 1 instância por serviço, Single-AZ, `mq.t3.micro` / `db.t4g.micro` / `cache.t3.micro`. **Não há NAT Gateway** — o ECS corre em subnets públicas (IP público); RDS/Redis/MQ ficam privados.

Logs da API incluem `correlation_id` (header `X-Correlation-Id`). O job `payparcel:reconciliation-report` emite `event=reconciliation_failed` para o metric filter do log group do scheduler.

## 7. Backups, recuperação e runbooks

- RDS: snapshots automáticos diários, retenção 7 dias; point-in-time recovery activo.
- Restore testado (runbook). Um backup não testado não é backup.
- Runbooks:
  - [Restore de BD](runbooks/restore-bd.md)
  - [Rotação de secrets](runbooks/rotacao-secrets.md)
  - [Reprocessamento de webhooks](runbooks/reprocessar-webhooks.md)

