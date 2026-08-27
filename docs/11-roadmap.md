# 11 — Roadmap

10 sprints incrementais. Cada sprint termina com CI verde, testes a passar e documentação actualizada. Não implementar módulos de sprints futuras (regra do desenvolvimento guiado por IA — ver [09-padroes-codigo.md](09-padroes-codigo.md)).

```mermaid
flowchart LR
    S1[S1 Foundation] --> S2[S2 Commerce] --> S3[S3 Installments] --> S4[S4 Payments] --> S5[S5 Financial Core]
    S5 --> S6[S6 Async] --> S7[S7 PWA Cliente] --> S8[S8 Merchant+Admin] --> S9[S9 Cloud] --> S10[S10 AI/Risk]
```

---

## Sprint 1 — Foundation

**Objectivo**: esqueleto do projecto a correr em Docker com autenticação funcional.

**Entregáveis**

- Estrutura do repo (`backend/`, `frontend/` placeholder, `docker/`, `docker-compose.yml`).
- Laravel 12 + PostgreSQL + Redis a correr via `docker compose up`.
- Migrations: `users`, `customers`, `merchants`, `merchant_users` (conforme [04-modelo-dados.md](04-modelo-dados.md)).
- Módulos `Domain/Auth`, `Domain/Customers`, `Domain/Merchants` com estrutura padrão.
- Endpoints Auth: register, login, logout, verify-email, forgot/reset-password, `GET /auth/me` (Sanctum).
- Rate limiting em auth; audit log de login.
- CI: Pint + PHPStan + Pest a correr no GitHub Actions.
- Seeders: 1 admin, 2 clientes demo, 1 merchant com 2 utilizadores.

**Critérios de aceitação**

- `docker compose up` → `GET /api/health` responde OK (BD + Redis).
- Fluxo completo registo → verificação → login → `me` coberto por Feature tests.
- Login de conta não verificada falha; 6.ª tentativa de login num minuto devolve 429.

**Documentos de referência**: 03, 04 (§1), 06 (§5.1), 08.

---

## Sprint 2 — Commerce

**Objectivo**: produtos e orders com máquina de estados.

**Entregáveis**

- Migrations: `products`, `orders`, `order_items`.
- Módulos `Products`, `Orders` com Actions (`CreateOrder`, `SubmitOrder`, `CancelOrder`).
- Máquina de estados da Order (sem risk ainda: submit → `pending_approval` → aprovação manual admin).
- Endpoints: CRUD de produtos (merchant), criação/submissão de orders (checkout §5.3 parcial), listagens cliente/merchant/admin.
- Geração de referência `ORD-YYYY-NNNNN`.
- Policies: cliente vê só o seu, merchant só o seu.

**Critérios de aceitação**

- Order com total ≠ subtotal − discount é rejeitada (CHECK + validação).
- Snapshot de nome/preço do produto no order_item (alterar produto não muda orders passadas).
- Testes de autorização: cliente A não vê orders do cliente B (404).

**Documentos de referência**: 02 (§1.4–1.5), 04 (§2), 05 (§2.2), 06.

---

## Sprint 3 — Installments

**Objectivo**: planos de parcelamento com agendamento correcto.

**Entregáveis**

- Migrations: `installment_plans`, `installments`.
- Módulo `Installments`: `CreateInstallmentPlan`, `InstallmentScheduler` (datas), cálculo com arredondamento na 1.ª prestação.
- `GET /checkout/simulate` (planos 3x/4x/6x/12x com valores).
- Endpoints de consulta de prestações (cliente).
- Job agendado `mark-overdue-installments`.

**Critérios de aceitação**

- Invariante `SUM(prestações) = total` coberto por teste de propriedade (múltiplos valores, incluindo primos).
- Datas: mês sem dia 31 → último dia do mês (testado com 31 Jan → 28/29 Fev).
- Prestação vencida ontem e `pending` fica `overdue` após o job.

**Documentos de referência**: 02 (§1.6), 04 (§3), 05 (§6).

---

## Sprint 4 — Payments

**Objectivo**: pagamentos de ponta a ponta com provider fake, webhooks e idempotência.

**Entregáveis**

- Migrations: `payment_methods`, `payments`, `payment_attempts`, `webhooks`.
- `PaymentProviderInterface` + `FakePaymentProvider` (cartões de teste, webhooks assinados HMAC).
- Actions: `CreatePayment`, `CapturePayment`, `FailPayment` + `PaymentStateMachine`.
- Endpoint de webhooks com validação de assinatura + idempotência `UNIQUE(provider, event_id)`.
- Idempotency-Key na criação de pagamentos.
- Gestão de payment methods (tokenizados).
- `POST /checkout/orders/{uuid}/confirm` cobra a 1.ª prestação; `POST /customer/installments/{uuid}/pay`.
- Scheduler: `charge-due-installments`, `retry-failed-payments` (D+1/D+3/D+5).

**Critérios de aceitação**

- Webhook duplicado (3 entregas) → 1 só efeito (teste de integração).
- Mesma Idempotency-Key 2× → 1 payment.
- Assinatura inválida → 401 e evento não persistido.
- Cartão `0002` → payment `failed` + attempt registado; `4242` → `captured` e prestação `paid`.
- Transições inválidas de estado lançam excepção (testadas exaustivamente).

**Documentos de referência**: 02 (§1.7, 1.12), 04 (§4, §6.2), 05 (§2–4, §7–8), 08 (§4).

---

## Sprint 5 — Financial Core

**Objectivo**: ledger de dupla entrada e reembolsos.

**Entregáveis**

- Migrations: `accounts`, `ledger_transactions`, `ledger_entries` (+ trigger de imutabilidade), `refunds`.
- Módulo `Ledger`: `PostLedgerTransaction` (valida débitos = créditos), criação automática de contas.
- Listener: `PaymentCaptured` → transação no ledger (mesma transação de BD que a captura).
- Módulo `Refunds`: pedir, processar via provider, webhook de confirmação, estorno no ledger.
- Endpoints admin: extracto de conta, relatório de reconciliação.
- Job diário de reconciliação.

**Critérios de aceitação**

- Toda a transação do ledger balanceia (teste de propriedade).
- UPDATE/DELETE em ledger_entries falha ao nível da BD (teste contra o trigger).
- Reembolso > valor capturado é rejeitado.
- Reconciliação detecta payment captured sem transação (teste com dado corrompido de propósito).

**Documentos de referência**: 02 (§1.8–1.9), 04 (§5), 05 (§5, §10).

---

## Sprint 6 — Async

**Objectivo**: RabbitMQ, filas e notificações.

**Entregáveis**

- RabbitMQ no compose; `QUEUE_CONNECTION=rabbitmq`; containers `worker` e `scheduler`.
- Migration `notifications`; módulo `Notifications` (in-app + email via Mailpit).
- Eventos → jobs em fila: pagamento confirmado/falhado, prestação D-3/D-1, reembolso.
- Recibo de pagamento (PDF simples ou HTML) gerado em job.
- Retry/backoff e dead-letter para jobs falhados.
- Centro de notificações (endpoints §5.2).

**Critérios de aceitação**

- Falha no envio de email não afecta a transação financeira (job re-tenta).
- Notificações D-3/D-1 disparam para as prestações certas (teste com time travel).
- Jobs despachados apenas após commit da transação de BD.

**Documentos de referência**: 02 (§1.11), 03 (§4–5), 04 (§6.3).

---

## Sprint 7 — PWA Cliente

**Objectivo**: frontend do cliente completo e instalável.

**Entregáveis**

- Projecto Vue 3 + TS + Vite + Pinia + Tailwind + vite-plugin-pwa (estrutura de [07-frontend-pwa.md](07-frontend-pwa.md)).
- Fluxos: registo/login/verificação/2FA, dashboard, compras, detalhe do plano, prestações, pagar prestação, payment methods, notificações, perfil.
- Checkout de demonstração (loja fictícia → escolher plano → confirmar).
- PWA: manifest, service worker, offline para conteúdo já visto, página offline.
- Push notifications (VAPID).
- Vitest para stores/utils; Playwright: login → compra → plano → pagamento fake → prestação paga.

**Critérios de aceitação**

- Lighthouse PWA instalável; app funciona como standalone no Android/Chrome.
- Operações financeiras bloqueadas offline com mensagem clara.
- E2E do fluxo principal verde na CI.

**Documentos de referência**: 06, 07, 09 (§2–3).

---

## Sprint 8 — Merchant + Admin

**Objectivo**: dashboards de merchant e backoffice admin na PWA.

**Entregáveis**

- Área `/merchant`: dashboard (vendas/pagamentos/pendentes/reembolsos), produtos, vendas, reembolsos, relatórios, gestão de utilizadores do merchant.
- Área `/admin`: dashboard global, clientes, merchants, orders, payments, refunds, webhooks (+ reprocessar), ledger, audit logs.
- RBAC completo no frontend (guards) e backend (policies + abilities) para os 3 papéis + papéis internos do merchant.
- 2FA obrigatório para admins.

**Critérios de aceitação**

- Operator do merchant não consegue pedir reembolso (403) nem gerir utilizadores.
- Admin reprocessa webhook `failed` com sucesso.
- Matriz de autorização papel × endpoint coberta por testes.

**Documentos de referência**: 02 (§1.3, 1.13), 06 (§5.4–5.5), 08 (§3).

---

## Sprint 9 — Cloud

**Objectivo**: staging na AWS com deploy automatizado.

**Entregáveis**

- Imagens de produção (multi-stage) publicadas no ECR.
- Infra AWS (conforme [10-infraestrutura.md](10-infraestrutura.md) §6): S3+CloudFront (frontend), ECS Fargate (app/worker/scheduler), RDS, ElastiCache, Amazon MQ, Route 53 + ACM, Secrets Manager.
- `deploy.yml`: main verde → deploy staging → smoke test → rollback automático.
- CloudWatch: logs estruturados, alarmes (5xx, fila acumulada, falha de reconciliação).
- Runbooks: restore de BD, rotação de secrets.

**Critérios de aceitação**

- URL pública de staging com o fluxo demo completo funcional.
- Deploy de ponta a ponta sem intervenção manual; rollback testado.
- Nenhum secret em código/imagens; serviços de dados sem acesso público.

**Documentos de referência**: 10.

---

## Sprint 10 — AI / Risk

**Objectivo**: risk engine simulado e assistente com IA.

**Entregáveis**

- Migration `risk_assessments`; módulo `Risk` com scoring por regras ([05-dominio-financeiro.md](05-dominio-financeiro.md) §9).
- Integração no checkout: submit → assessment → approved/declined/manual_review; ecrã admin de risk.
- Simulação de detecção de fraude (regras: velocidade de compras, valores anómalos) com flags no backoffice.
- Assistente IA (LLM API) para clientes: perguntas sobre planos/prestações com RAG sobre os dados do próprio cliente (com guardrails: só leitura, só dados próprios).
- Rótulos claros de "simulação educativa" na UI.

**Critérios de aceitação**

- Score explicável: factores persistidos e visíveis no admin.
- Assistente nunca expõe dados de outro cliente (testes adversariais básicos).
- Decisões de risco auditadas.

**Documentos de referência**: 02 (§1.10), 04 (§6.1), 05 (§9).

---

## Definição de "pronto" global (todas as sprints)

1. CI verde (lint, análise estática, testes, cobertura, audit).
2. Documentação afectada actualizada (incl. novo ADR se houve decisão de arquitectura).
3. Seeders/demo actualizados para o novo comportamento.
4. README com instruções de execução actualizadas.
