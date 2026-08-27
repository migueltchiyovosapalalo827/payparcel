# 06 — API

## 1. Convenções gerais

- Base path: `/api/v1` (versionamento no path).
- JSON em pedidos e respostas; `Content-Type: application/json`.
- Recursos identificados por **UUID** (nunca IDs sequenciais).
- Nomes de recursos em inglês, plural, kebab-case: `/payment-methods`.
- Montantes sempre em **cêntimos** (integer) + campo `currency`.
- Datas em ISO 8601 UTC (`2026-09-01T10:00:00Z`); datas de negócio como `YYYY-MM-DD`.
- Paginação por cursor ou página: `?page=2&per_page=25` (máx. 100); resposta com meta `total`, `per_page`, `current_page`.
- Filtros: `?status=pending&due_before=2026-09-01`; ordenação: `?sort=-created_at`.
- Especificação **OpenAPI 3.1** gerada e mantida em `backend/openapi.yaml` (contrato para o frontend).

## 2. Autenticação

- **Laravel Sanctum** com tokens de API (ver [ADR-004](decisoes/ADR-004-sanctum.md)).
- Header: `Authorization: Bearer <token>`.
- Tokens com abilities por papel (`role:customer`, `role:merchant`, `role:admin`).
- Login com 2FA activo: `POST /auth/login` devolve `two_factor_required: true` → `POST /auth/two-factor` com o código TOTP devolve o token.

## 3. Formato de resposta

### Sucesso

```json
{
  "data": {
    "uuid": "9b2e...",
    "reference": "ORD-2026-00001",
    "total": 60000,
    "currency": "EUR",
    "status": "active"
  }
}
```

Colecções: `{ "data": [...], "meta": {...}, "links": {...} }`.

### Erro (formato único)

```json
{
  "error": {
    "code": "validation_failed",
    "message": "Os dados fornecidos são inválidos.",
    "details": {
      "amount": ["O valor deve ser superior a zero."]
    },
    "correlation_id": "req_8f3a..."
  }
}
```

| HTTP | code (exemplos) |
|------|-----------------|
| 400 | `bad_request` |
| 401 | `unauthenticated`, `invalid_webhook_signature` |
| 403 | `forbidden` |
| 404 | `not_found` (também para recursos de outros utilizadores — nunca 403 que confirme existência) |
| 409 | `invalid_state_transition`, `duplicate_request` |
| 422 | `validation_failed` |
| 429 | `too_many_requests` |
| 500 | `internal_error` (sem detalhes internos) |

## 4. Idempotência

Endpoints que criam pagamentos/reembolsos aceitam o header `Idempotency-Key: <uuid>`:

- Primeira chamada → processa e guarda a chave.
- Repetição com a mesma chave → devolve a resposta original (200), sem duplicar efeitos.

## 5. Catálogo de endpoints

### 5.1 Auth (`/auth`)

| Método | Path | Descrição | Acesso |
|--------|------|-----------|--------|
| POST | `/auth/register` | Registo de cliente | público |
| POST | `/auth/login` | Login → token | público |
| POST | `/auth/logout` | Revoga o token actual | autenticado |
| POST | `/auth/verify-email` | Confirma email com código | público |
| POST | `/auth/forgot-password` | Envia email de recuperação | público |
| POST | `/auth/reset-password` | Redefine password | público |
| POST | `/auth/two-factor` | Valida código TOTP no login | público (com challenge) |
| GET | `/auth/me` | Utilizador autenticado | autenticado |

### 5.2 Cliente (`role:customer`)

| Método | Path | Descrição |
|--------|------|-----------|
| GET | `/customer/dashboard` | Próximo pagamento, planos activos, totais |
| GET/PUT | `/customer/profile` | Perfil do cliente |
| GET | `/customer/orders` | Lista de compras |
| GET | `/customer/orders/{uuid}` | Detalhe da compra + plano + prestações |
| GET | `/customer/installments?status=pending` | Prestações (futuras/histórico) |
| POST | `/customer/installments/{uuid}/pay` | Paga prestação manualmente (Idempotency-Key) |
| GET | `/customer/payments` | Histórico de pagamentos |
| GET | `/customer/payments/{uuid}/receipt` | Recibo |
| GET/POST | `/customer/payment-methods` | Lista/adiciona cartão (via token do provider) |
| DELETE | `/customer/payment-methods/{uuid}` | Remove cartão |
| PUT | `/customer/payment-methods/{uuid}/default` | Define cartão por omissão |
| GET | `/customer/notifications` | Centro de notificações |
| PUT | `/customer/notifications/{uuid}/read` | Marca como lida |
| POST | `/customer/assistant` | Assistente (RAG só dos dados do cliente autenticado; simulação educativa) |

### 5.3 Checkout (fluxo de compra)

| Método | Path | Descrição |
|--------|------|-----------|
| GET | `/checkout/simulate?total=60000` | Simula planos disponíveis (3x/4x/6x/12x com valores) |
| POST | `/checkout/orders` | Cria order (draft) com itens |
| POST | `/checkout/orders/{uuid}/submit` | Submete → risk assessment → approved/declined |
| POST | `/checkout/orders/{uuid}/confirm` | Confirma plano escolhido + método de pagamento; cobra a 1.ª prestação (Idempotency-Key) |

### 5.4 Merchant (`role:merchant`, scoped ao próprio merchant)

| Método | Path | Descrição |
|--------|------|-----------|
| GET | `/merchant/dashboard` | Vendas, pagamentos, pendentes, reembolsos |
| GET/POST | `/merchant/products` | Catálogo |
| PUT/DELETE | `/merchant/products/{uuid}` | Actualiza/remove produto |
| GET | `/merchant/orders` | Vendas do merchant |
| GET | `/merchant/orders/{uuid}` | Detalhe com plano e pagamentos |
| GET | `/merchant/payments` | Pagamentos recebidos |
| POST | `/merchant/refunds` | Pede reembolso (Idempotency-Key) |
| GET | `/merchant/refunds` | Lista de reembolsos |
| GET | `/merchant/reports/sales?from=&to=` | Relatório de vendas |
| GET/POST | `/merchant/users` | Gestão de utilizadores do merchant (só `admin`) |

### 5.5 Admin (`role:admin`)

| Método | Path | Descrição |
|--------|------|-----------|
| GET | `/admin/dashboard` | Métricas globais |
| GET/PUT | `/admin/customers`, `/admin/customers/{uuid}` | Gestão de clientes (suspender/bloquear) |
| GET/POST/PUT | `/admin/merchants`, `/admin/merchants/{uuid}` | Gestão de merchants |
| GET | `/admin/orders`, `/admin/orders/{uuid}` | Todas as orders |
| GET | `/admin/payments`, `/admin/payments/{uuid}` | Todos os pagamentos + attempts |
| GET/POST | `/admin/refunds` | Reembolsos (pode iniciar) |
| GET | `/admin/risk-assessments` | Avaliações de risco (`?level=`, `?decision=`) |
| GET | `/admin/webhooks` | Eventos recebidos + estado |
| POST | `/admin/webhooks/{id}/reprocess` | Reprocessa evento `failed` |
| GET | `/admin/ledger/accounts/{uuid}/entries` | Extracto de conta |
| GET | `/admin/ledger/reconciliation` | Relatório de reconciliação |
| GET | `/admin/audit-logs` | Auditoria com filtros |

### 5.6 Webhooks (sem autenticação de utilizador)

| Método | Path | Descrição |
|--------|------|-----------|
| POST | `/webhooks/payment-provider` | Recebe eventos do PSP; valida assinatura HMAC; idempotente |

### 5.7 Sistema

| Método | Path | Descrição |
|--------|------|-----------|
| GET | `/health` | Estado de BD, Redis, RabbitMQ |

## 6. Rate limiting

| Grupo | Limite |
|-------|--------|
| `/auth/*` | 5/min por IP+email |
| Endpoints autenticados | 60/min por token |
| `POST /customer/assistant` | 10/min por utilizador |
| `/webhooks/*` | 300/min por IP (providers enviam rajadas) |

## 7. Exemplo de payload de webhook

```json
POST /api/v1/webhooks/payment-provider
X-Provider-Signature: sha256=ab12...

{
  "event_id": "evt_9f3c2a",
  "event_type": "payment.succeeded",
  "created_at": "2026-09-01T10:00:00Z",
  "data": {
    "payment_reference": "pay_123",
    "amount": 10000,
    "currency": "EUR"
  }
}
```

Resposta: sempre `200 {"received": true}` quando a assinatura é válida (mesmo se duplicado), para o provider não reenviar indefinidamente.
