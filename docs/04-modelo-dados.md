# 04 — Modelo de Dados (ERD)

Base de dados: **PostgreSQL 16+** ([ADR-002](decisoes/ADR-002-postgresql.md)).

## Convenções globais

- PKs: `id BIGINT GENERATED ALWAYS AS IDENTITY`.
- Identificadores públicos: coluna `uuid UUID NOT NULL DEFAULT gen_random_uuid()` com `UNIQUE` — a API expõe UUIDs, nunca IDs sequenciais.
- Montantes: **cêntimos** em `BIGINT` (ex.: €600,00 = `60000`). Nunca float/decimal para dinheiro.
- Moeda: `currency CHAR(3) NOT NULL DEFAULT 'EUR'` (ISO 4217).
- Estados: `VARCHAR(30)` + `CHECK constraint` (espelhados em Enums PHP).
- Timestamps: `created_at` / `updated_at` `TIMESTAMPTZ NOT NULL`; datas de negócio em `DATE`.
- Soft deletes (`deleted_at TIMESTAMPTZ NULL`) apenas onde indicado — **nunca** em tabelas financeiras (payments, ledger, webhooks, audit).
- FKs sempre com índice; `ON DELETE RESTRICT` por omissão (dados financeiros nunca são apagados em cascata).

## Diagrama ERD

```mermaid
erDiagram
    users ||--o| customers : "1:0..1"
    users ||--o{ merchant_users : "1:N"
    merchants ||--o{ merchant_users : "1:N"
    merchants ||--o{ products : "1:N"
    customers ||--o{ orders : "1:N"
    merchants ||--o{ orders : "1:N"
    orders ||--|{ order_items : "1:N"
    products ||--o{ order_items : "1:N"
    orders ||--o| installment_plans : "1:0..1"
    installment_plans ||--|{ installments : "1:N"
    customers ||--o{ payment_methods : "1:N"
    installments ||--o{ payments : "1:N"
    payment_methods ||--o{ payments : "1:N"
    payments ||--o{ payment_attempts : "1:N"
    payments ||--o{ refunds : "1:N"
    accounts ||--o{ ledger_entries : "1:N"
    ledger_transactions ||--|{ ledger_entries : "1:N"
    orders ||--o{ risk_assessments : "1:N"
    users ||--o{ notifications : "1:N"
    users ||--o{ audit_logs : "actor"
```

---

## 1. Identidade e actores

### 1.1 `users` — autenticação

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| name | VARCHAR(150) | NOT NULL |
| email | VARCHAR(255) | UNIQUE, NOT NULL |
| password | VARCHAR(255) | NOT NULL (hash bcrypt/argon2) |
| role | VARCHAR(20) | NOT NULL, CHECK IN (`customer`, `merchant_user`, `admin`) |
| email_verified_at | TIMESTAMPTZ | NULL |
| two_factor_secret | TEXT | NULL (encriptado) |
| two_factor_enabled | BOOLEAN | NOT NULL DEFAULT false |
| status | VARCHAR(30) | NOT NULL DEFAULT `active`, CHECK IN (`active`, `suspended`, `blocked`) |
| created_at / updated_at | TIMESTAMPTZ | NOT NULL |
| deleted_at | TIMESTAMPTZ | NULL (soft delete) |

Índices: `UNIQUE(email)`, `INDEX(role)`.

### 1.2 `customers` — perfil de cliente

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| user_id | BIGINT | FK → users, UNIQUE, NOT NULL |
| full_name | VARCHAR(200) | NOT NULL |
| tax_number | VARCHAR(20) | UNIQUE, NULL (NIF) |
| phone | VARCHAR(30) | NULL |
| date_of_birth | DATE | NULL |
| status | VARCHAR(30) | NOT NULL DEFAULT `pending_verification`, CHECK IN (`pending_verification`, `active`, `suspended`, `blocked`) |
| created_at / updated_at | TIMESTAMPTZ | NOT NULL |

Índices: `UNIQUE(user_id)`, `UNIQUE(tax_number)`, `INDEX(status)`.

### 1.3 `merchants` — lojas/parceiros

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| name | VARCHAR(150) | NOT NULL (nome comercial) |
| legal_name | VARCHAR(255) | NOT NULL |
| tax_number | VARCHAR(20) | UNIQUE, NOT NULL |
| email | VARCHAR(255) | NOT NULL |
| phone | VARCHAR(30) | NULL |
| status | VARCHAR(30) | NOT NULL DEFAULT `pending`, CHECK IN (`pending`, `active`, `suspended`) |
| commission_rate | NUMERIC(5,4) | NOT NULL DEFAULT 0 (ex.: 0.0350 = 3,5%) |
| created_at / updated_at | TIMESTAMPTZ | NOT NULL |
| deleted_at | TIMESTAMPTZ | NULL |

### 1.4 `merchant_users` — utilizadores de cada merchant

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| merchant_id | BIGINT | FK → merchants, NOT NULL |
| user_id | BIGINT | FK → users, NOT NULL |
| role | VARCHAR(20) | NOT NULL, CHECK IN (`admin`, `manager`, `operator`) |
| created_at / updated_at | TIMESTAMPTZ | NOT NULL |

Índices: `UNIQUE(merchant_id, user_id)`.

---

## 2. Comércio

### 2.1 `products`

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| merchant_id | BIGINT | FK → merchants, NOT NULL |
| name | VARCHAR(200) | NOT NULL |
| description | TEXT | NULL |
| price | BIGINT | NOT NULL, CHECK (price > 0) — cêntimos |
| currency | CHAR(3) | NOT NULL DEFAULT `EUR` |
| status | VARCHAR(30) | NOT NULL DEFAULT `active`, CHECK IN (`active`, `inactive`) |
| created_at / updated_at | TIMESTAMPTZ | NOT NULL |
| deleted_at | TIMESTAMPTZ | NULL |

Índices: `INDEX(merchant_id, status)`.

### 2.2 `orders`

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| reference | VARCHAR(30) | UNIQUE, NOT NULL (ex.: `ORD-2026-00001`) |
| customer_id | BIGINT | FK → customers, NOT NULL |
| merchant_id | BIGINT | FK → merchants, NOT NULL |
| subtotal | BIGINT | NOT NULL, CHECK (subtotal >= 0) |
| discount | BIGINT | NOT NULL DEFAULT 0, CHECK (discount >= 0) |
| total | BIGINT | NOT NULL, CHECK (total >= 0 AND total = subtotal - discount) |
| currency | CHAR(3) | NOT NULL DEFAULT `EUR` |
| status | VARCHAR(30) | NOT NULL DEFAULT `draft`, CHECK IN (`draft`, `pending_approval`, `approved`, `declined`, `active`, `completed`, `cancelled`) |
| approved_at | TIMESTAMPTZ | NULL |
| created_at / updated_at | TIMESTAMPTZ | NOT NULL |

Índices: `UNIQUE(reference)`, `INDEX(customer_id, status)`, `INDEX(merchant_id, status)`, `INDEX(created_at)`.

### 2.3 `order_items`

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| order_id | BIGINT | FK → orders, NOT NULL |
| product_id | BIGINT | FK → products, NOT NULL |
| product_name | VARCHAR(200) | NOT NULL (snapshot do nome à data) |
| unit_price | BIGINT | NOT NULL, CHECK (unit_price > 0) (snapshot do preço) |
| quantity | INTEGER | NOT NULL, CHECK (quantity > 0) |
| line_total | BIGINT | NOT NULL, CHECK (line_total = unit_price * quantity) |
| created_at / updated_at | TIMESTAMPTZ | NOT NULL |

Índices: `INDEX(order_id)`.

---

## 3. Parcelamento

### 3.1 `installment_plans`

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| order_id | BIGINT | FK → orders, UNIQUE, NOT NULL (1 plano por order) |
| number_of_installments | INTEGER | NOT NULL, CHECK IN (3, 4, 6, 12) |
| installment_amount | BIGINT | NOT NULL, CHECK (> 0) — valor base da prestação |
| interest_rate | NUMERIC(5,4) | NOT NULL DEFAULT 0 |
| total_amount | BIGINT | NOT NULL, CHECK (> 0) — total com juros |
| first_payment_at | DATE | NOT NULL |
| status | VARCHAR(30) | NOT NULL DEFAULT `active`, CHECK IN (`active`, `completed`, `cancelled`, `defaulted`) |
| created_at / updated_at | TIMESTAMPTZ | NOT NULL |

### 3.2 `installments`

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| installment_plan_id | BIGINT | FK → installment_plans, NOT NULL |
| number | INTEGER | NOT NULL, CHECK (number > 0) |
| amount | BIGINT | NOT NULL, CHECK (amount > 0) |
| due_date | DATE | NOT NULL |
| paid_at | TIMESTAMPTZ | NULL |
| status | VARCHAR(30) | NOT NULL DEFAULT `pending`, CHECK IN (`pending`, `processing`, `paid`, `overdue`, `cancelled`) |
| created_at / updated_at | TIMESTAMPTZ | NOT NULL |

Índices: `UNIQUE(installment_plan_id, number)`, `INDEX(due_date, status)` (para o scheduler), `INDEX(status)`.

Regra de integridade: `SUM(installments.amount) = installment_plans.total_amount` (validada na Action de criação e por teste).

---

## 4. Pagamentos

### 4.1 `payment_methods` — cartões tokenizados

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| customer_id | BIGINT | FK → customers, NOT NULL |
| provider | VARCHAR(50) | NOT NULL (ex.: `fake`, `stripe`) |
| provider_token | VARCHAR(255) | NOT NULL — token do PSP, **nunca** o PAN |
| brand | VARCHAR(20) | NOT NULL (ex.: `visa`, `mastercard`) |
| last_four | CHAR(4) | NOT NULL |
| expiry_month | SMALLINT | NOT NULL, CHECK (1–12) |
| expiry_year | SMALLINT | NOT NULL |
| is_default | BOOLEAN | NOT NULL DEFAULT false |
| status | VARCHAR(30) | NOT NULL DEFAULT `active`, CHECK IN (`active`, `expired`, `removed`) |
| created_at / updated_at | TIMESTAMPTZ | NOT NULL |

Índices: `INDEX(customer_id, status)`, `UNIQUE(provider, provider_token)`.
Índice parcial: apenas um default por cliente — `UNIQUE(customer_id) WHERE is_default = true`.

### 4.2 `payments`

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| customer_id | BIGINT | FK → customers, NOT NULL |
| order_id | BIGINT | FK → orders, NOT NULL |
| installment_id | BIGINT | FK → installments, NULL (NULL = pagamento avulso/entrada) |
| payment_method_id | BIGINT | FK → payment_methods, NOT NULL |
| provider | VARCHAR(50) | NOT NULL |
| provider_reference | VARCHAR(100) | NULL — id do pagamento no PSP |
| idempotency_key | UUID | UNIQUE, NOT NULL |
| amount | BIGINT | NOT NULL, CHECK (amount > 0) |
| currency | CHAR(3) | NOT NULL DEFAULT `EUR` |
| status | VARCHAR(30) | NOT NULL DEFAULT `pending`, CHECK IN (`pending`, `authorized`, `captured`, `failed`, `cancelled`, `refunded`) |
| failure_reason | VARCHAR(255) | NULL |
| paid_at | TIMESTAMPTZ | NULL |
| created_at / updated_at | TIMESTAMPTZ | NOT NULL |

Índices: `UNIQUE(idempotency_key)`, `UNIQUE(provider, provider_reference)`, `INDEX(installment_id)`, `INDEX(customer_id, status)`, `INDEX(order_id)`.

### 4.3 `payment_attempts`

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| payment_id | BIGINT | FK → payments, NOT NULL |
| attempt_number | INTEGER | NOT NULL, CHECK (> 0) |
| status | VARCHAR(30) | NOT NULL, CHECK IN (`succeeded`, `failed`) |
| provider_response | JSONB | NULL — resposta bruta do PSP |
| error_code | VARCHAR(50) | NULL |
| error_message | VARCHAR(255) | NULL |
| attempted_at | TIMESTAMPTZ | NOT NULL |
| created_at | TIMESTAMPTZ | NOT NULL |

Índices: `UNIQUE(payment_id, attempt_number)`.

### 4.4 `refunds`

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| payment_id | BIGINT | FK → payments, NOT NULL |
| requested_by | BIGINT | FK → users, NOT NULL |
| provider_reference | VARCHAR(100) | NULL |
| idempotency_key | UUID | UNIQUE, NOT NULL |
| amount | BIGINT | NOT NULL, CHECK (amount > 0) |
| currency | CHAR(3) | NOT NULL DEFAULT `EUR` |
| reason | VARCHAR(255) | NULL |
| status | VARCHAR(30) | NOT NULL DEFAULT `pending`, CHECK IN (`pending`, `processing`, `completed`, `failed`) |
| completed_at | TIMESTAMPTZ | NULL |
| created_at / updated_at | TIMESTAMPTZ | NOT NULL |

Índices: `INDEX(payment_id)`.
Regra: `SUM(refunds.amount WHERE status = completed) <= payment.amount` (validada na Action).

---

## 5. Núcleo financeiro (ledger)

Ver racional em [05-dominio-financeiro.md](05-dominio-financeiro.md) e [ADR-005](decisoes/ADR-005-ledger-dupla-entrada.md).

### 5.1 `accounts` — contas financeiras

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| owner_type | VARCHAR(30) | NOT NULL, CHECK IN (`customer`, `merchant`, `platform`) |
| owner_id | BIGINT | NULL (NULL para contas da plataforma) |
| type | VARCHAR(30) | NOT NULL, CHECK IN (`receivable`, `payable`, `revenue`, `clearing`) |
| currency | CHAR(3) | NOT NULL DEFAULT `EUR` |
| created_at / updated_at | TIMESTAMPTZ | NOT NULL |

Índices: `UNIQUE(owner_type, owner_id, type, currency)`.

### 5.2 `ledger_transactions` — transações financeiras

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| type | VARCHAR(40) | NOT NULL, CHECK IN (`payment_captured`, `refund_completed`, `fee_charged`, `adjustment`, `reversal`) |
| reference_type | VARCHAR(40) | NOT NULL (ex.: `payment`, `refund`) |
| reference_id | BIGINT | NOT NULL |
| description | VARCHAR(255) | NULL |
| created_at | TIMESTAMPTZ | NOT NULL — **sem updated_at: imutável** |

Índices: `INDEX(reference_type, reference_id)`, `UNIQUE(type, reference_type, reference_id)` (uma transação por evento financeiro).

### 5.3 `ledger_entries` — débitos e créditos

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| ledger_transaction_id | BIGINT | FK → ledger_transactions, NOT NULL |
| account_id | BIGINT | FK → accounts, NOT NULL |
| direction | VARCHAR(6) | NOT NULL, CHECK IN (`debit`, `credit`) |
| amount | BIGINT | NOT NULL, CHECK (amount > 0) |
| currency | CHAR(3) | NOT NULL DEFAULT `EUR` |
| created_at | TIMESTAMPTZ | NOT NULL — **sem updated_at: imutável** |

Índices: `INDEX(account_id, created_at)`, `INDEX(ledger_transaction_id)`.

Invariante (por transação): `SUM(debit.amount) = SUM(credit.amount)` — garantida na Action `PostLedgerTransaction` e verificada pelo relatório de reconciliação.

Imutabilidade: sem UPDATE/DELETE nestas duas tabelas (regra de aplicação + trigger PostgreSQL `BEFORE UPDATE OR DELETE ... RAISE EXCEPTION` como defesa em profundidade).

---

## 6. Suporte

### 6.1 `risk_assessments`

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| order_id | BIGINT | FK → orders, NOT NULL |
| customer_id | BIGINT | FK → customers, NOT NULL |
| score | SMALLINT | NOT NULL, CHECK (0–100) |
| level | VARCHAR(10) | NOT NULL, CHECK IN (`low`, `medium`, `high`) |
| decision | VARCHAR(20) | NOT NULL, CHECK IN (`approved`, `declined`, `manual_review`) |
| factors | JSONB | NOT NULL — contribuição de cada factor (explicabilidade) |
| created_at | TIMESTAMPTZ | NOT NULL |

Índices: `INDEX(order_id)`, `INDEX(customer_id, created_at)`.

### 6.2 `webhooks` — eventos recebidos dos PSPs

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| provider | VARCHAR(50) | NOT NULL |
| event_id | VARCHAR(100) | NOT NULL — id do evento no PSP |
| event_type | VARCHAR(60) | NOT NULL (ex.: `payment.succeeded`) |
| payload | JSONB | NOT NULL |
| signature | VARCHAR(255) | NOT NULL |
| status | VARCHAR(30) | NOT NULL DEFAULT `received`, CHECK IN (`received`, `processed`, `failed`, `ignored`) |
| processed_at | TIMESTAMPTZ | NULL |
| error_message | TEXT | NULL |
| created_at | TIMESTAMPTZ | NOT NULL |

Índices: **`UNIQUE(provider, event_id)`** ← chave da idempotência; `INDEX(status, created_at)` (reprocessamento).

### 6.3 `notifications`

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| uuid | UUID | UNIQUE, NOT NULL |
| user_id | BIGINT | FK → users, NOT NULL |
| type | VARCHAR(60) | NOT NULL (ex.: `installment.due_soon`, `payment.captured`) |
| channel | VARCHAR(20) | NOT NULL, CHECK IN (`in_app`, `email`, `push`) |
| title | VARCHAR(150) | NOT NULL |
| body | TEXT | NOT NULL |
| data | JSONB | NULL (deep-link, ids) |
| read_at | TIMESTAMPTZ | NULL |
| sent_at | TIMESTAMPTZ | NULL |
| created_at | TIMESTAMPTZ | NOT NULL |

Índices: `INDEX(user_id, read_at)`.

### 6.4 `audit_logs`

| Coluna | Tipo | Constraints |
|--------|------|-------------|
| id | BIGINT | PK |
| user_id | BIGINT | FK → users, NULL (NULL = sistema) |
| action | VARCHAR(60) | NOT NULL (ex.: `PAYMENT_REFUNDED`) |
| entity_type | VARCHAR(60) | NOT NULL |
| entity_id | BIGINT | NOT NULL |
| old_values | JSONB | NULL |
| new_values | JSONB | NULL |
| ip_address | INET | NULL |
| user_agent | VARCHAR(255) | NULL |
| created_at | TIMESTAMPTZ | NOT NULL — imutável |

Índices: `INDEX(entity_type, entity_id)`, `INDEX(user_id, created_at)`, `INDEX(action)`.

---

## 7. Enums de estado (resumo)

| Entidade | Estados |
|----------|---------|
| Customer | `pending_verification`, `active`, `suspended`, `blocked` |
| Merchant | `pending`, `active`, `suspended` |
| Order | `draft`, `pending_approval`, `approved`, `declined`, `active`, `completed`, `cancelled` |
| InstallmentPlan | `active`, `completed`, `cancelled`, `defaulted` |
| Installment | `pending`, `processing`, `paid`, `overdue`, `cancelled` |
| Payment | `pending`, `authorized`, `captured`, `failed`, `cancelled`, `refunded` |
| Refund | `pending`, `processing`, `completed`, `failed` |
| Webhook | `received`, `processed`, `failed`, `ignored` |
| RiskLevel | `low`, `medium`, `high` |

## 8. Ordem das migrations (Sprint 1+)

1. `users`
2. `customers`, `merchants`, `merchant_users`
3. `products`
4. `orders`, `order_items`
5. `installment_plans`, `installments`
6. `payment_methods`, `payments`, `payment_attempts`
7. `refunds`
8. `accounts`, `ledger_transactions`, `ledger_entries` (+ trigger de imutabilidade)
9. `risk_assessments`
10. `webhooks`, `notifications`, `audit_logs`
