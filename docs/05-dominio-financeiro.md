# 05 — Domínio Financeiro

Este é o coração do PayParcel. Tudo o que aqui está documentado tem prioridade sobre conveniências de implementação.

## 1. Princípios

1. **Dinheiro em cêntimos (integer)** — nunca float. Value object `Money` (amount + currency) em `Domain/Shared`.
2. **Pagamento ≠ movimento financeiro** — um payment CAPTURED gera uma `ledger_transaction`; o saldo nunca é actualizado por atribuição (`balance -= x` é proibido).
3. **Ledger imutável de dupla entrada** — cada transação tem entradas de débito e crédito que somam o mesmo valor.
4. **A fonte de verdade é o provider** — o estado definitivo de um pagamento chega por webhook, não pela resposta síncrona.
5. **Idempotência em tudo o que toca dinheiro** — webhooks, criação de pagamentos e reembolsos.

## 2. Máquinas de estado

### 2.1 Payment

```mermaid
stateDiagram-v2
    [*] --> PENDING : criar pagamento
    PENDING --> AUTHORIZED : provider autoriza
    PENDING --> FAILED : provider recusa
    PENDING --> CANCELLED : cancelado antes de autorizar
    AUTHORIZED --> CAPTURED : captura confirmada
    AUTHORIZED --> CANCELLED : autorização expirada/cancelada
    CAPTURED --> REFUNDED : reembolso total completado
    FAILED --> [*]
    CANCELLED --> [*]
    REFUNDED --> [*]
```

Transições válidas (qualquer outra lança `InvalidPaymentTransitionException`):

| De | Para |
|----|------|
| pending | authorized, failed, cancelled |
| authorized | captured, cancelled |
| captured | refunded |
| failed / cancelled / refunded | — (terminais) |

### 2.2 Order

```mermaid
stateDiagram-v2
    [*] --> DRAFT
    DRAFT --> PENDING_APPROVAL : checkout
    PENDING_APPROVAL --> APPROVED : risk approved
    PENDING_APPROVAL --> DECLINED : risk declined
    APPROVED --> ACTIVE : 1.ª prestação paga
    ACTIVE --> COMPLETED : todas as prestações pagas
    DRAFT --> CANCELLED
    PENDING_APPROVAL --> CANCELLED
    APPROVED --> CANCELLED
```

### 2.3 Installment

```
pending → processing → paid
pending → processing → (falha) → pending → ... → overdue
pending/overdue → cancelled (reembolso total / cancelamento da order)
```

Implementação: Enums PHP com método `canTransitionTo()`, aplicados por um único serviço (`*StateMachine`) — nunca `$model->status = ...` fora dele.

## 3. Fluxo de pagamento de uma prestação

```mermaid
sequenceDiagram
    participant S as Scheduler
    participant A as ChargeInstallment (Action)
    participant P as PaymentProvider
    participant W as Webhook endpoint
    participant L as Ledger

    S->>A: prestação vence hoje
    A->>A: cria Payment (PENDING) com idempotency_key
    A->>P: authorize + capture (token do cartão)
    P-->>A: resposta síncrona (aceite p/ processamento)
    P->>W: webhook payment.succeeded (assinado)
    W->>W: valida assinatura + idempotência UNIQUE(provider, event_id)
    W->>W: guarda evento (status=received)
    W->>A: processa: Payment → CAPTURED, Installment → PAID
    A->>L: ledger_transaction + entries (mesma transação de BD)
    A->>A: dispara PaymentCaptured (notificações, recibo em fila)
```

Pontos críticos:

- A mudança `Payment → CAPTURED`, `Installment → PAID` e a escrita no ledger acontecem **na mesma transação de base de dados**.
- Se o processamento do webhook falhar depois de guardado, o evento fica `failed` e é reprocessável — o payload nunca se perde.

## 4. Idempotência

### 4.1 Webhooks

```
Webhook chega
   ↓
Assinatura válida?  ──não──► 401 (não guardar)
   ↓ sim
INSERT em webhooks (provider, event_id)
   ↓
Violação de UNIQUE? ──sim──► 200 OK (já processado — ignorar)
   ↓ não
Processar evento → status = processed
```

O mesmo evento entregue 3 vezes produz exactamente 1 efeito.

### 4.2 Criação de pagamentos e reembolsos

- O cliente da API envia header `Idempotency-Key: <uuid>`.
- A coluna `payments.idempotency_key` é UNIQUE: repetição da request devolve o payment existente (200) em vez de criar outro.
- Jobs de cobrança geram a chave deterministicamente: `uuid5(namespace, "installment:{id}:attempt:{n}")`.

## 5. Ledger de dupla entrada

### 5.1 Contas (accounts)

| Conta | owner | type | Significado |
|-------|-------|------|-------------|
| Customer Receivable | customer | receivable | O que o cliente deve à plataforma |
| Merchant Payable | merchant | payable | O que a plataforma deve ao merchant |
| Platform Revenue | platform | revenue | Comissões da plataforma |
| Platform Clearing | platform | clearing | Conta de passagem dos pagamentos |

### 5.2 Exemplos de lançamentos

**Order aprovada de €600 (6x €100), comissão 3% (€18):**

| # | Conta | Débito | Crédito |
|---|-------|--------|---------|
| 1 | Customer Receivable | 60000 | |
| 2 | Merchant Payable | | 58200 |
| 3 | Platform Revenue | | 1800 |

**Prestação de €100 paga (payment CAPTURED):**

| # | Conta | Débito | Crédito |
|---|-------|--------|---------|
| 1 | Platform Clearing | 10000 | |
| 2 | Customer Receivable | | 10000 |

**Reembolso de €100:**

| # | Conta | Débito | Crédito |
|---|-------|--------|---------|
| 1 | Customer Receivable | 10000 | |
| 2 | Platform Clearing | | 10000 |

### 5.3 Regras

- `SUM(débitos) = SUM(créditos)` por transação — validado na Action `PostLedgerTransaction` antes do commit.
- Entradas **nunca** são alteradas ou apagadas. Erros corrigem-se com transação de tipo `reversal` que estorna a original.
- Saldo de uma conta = `SUM(credit) - SUM(debit)` (ou o inverso, consoante a natureza da conta) sobre `ledger_entries`.
- Trigger PostgreSQL bloqueia UPDATE/DELETE em `ledger_transactions` e `ledger_entries` (defesa em profundidade).

## 6. Cálculo de prestações

```
total          = order.total  (+ juros se interest_rate > 0)
base           = floor(total / n)
resto          = total - base * n
prestação[1]   = base + resto      ← arredondamento vai para a primeira
prestação[2..n] = base
```

Exemplo: €100,00 (10000) em 3x → 3334 + 3333 + 3333. Invariante: `SUM(prestações) = total` — coberto por testes de propriedade.

Datas: 1.ª prestação em `first_payment_at` (data da aprovação); seguintes em `first_payment_at + n meses` (mesmo dia; se o mês não tiver esse dia, último dia do mês).

## 7. Retentativas de pagamento falhado

| Tentativa | Quando | Registada em |
|-----------|--------|--------------|
| 1 | data de vencimento | payment_attempts #1 |
| 2 | D+1 | payment_attempts #2 |
| 3 | D+3 | payment_attempts #3 |
| esgotadas | D+5 | installment → `overdue`, notificação + incidente no backoffice |

Cada retentativa é um novo `payment_attempt` do mesmo `payment` (ou novo payment se o anterior for terminal `failed`).

## 8. PaymentProviderInterface

```php
namespace App\Domain\Payments\Providers;

interface PaymentProviderInterface
{
    public function authorize(AuthorizePaymentData $data): ProviderPaymentResult;
    public function capture(string $providerReference, Money $amount): ProviderPaymentResult;
    public function refund(string $providerReference, Money $amount): ProviderRefundResult;
    public function getPayment(string $providerReference): ProviderPaymentResult;
    public function verifyWebhookSignature(string $payload, string $signature): bool;
}
```

### FakePaymentProvider (MVP)

- Simula os resultados com base no cartão de teste usado (convenção tipo Stripe):

| last_four do token de teste | Comportamento |
|------------------------------|---------------|
| `4242` | Sucesso imediato |
| `0002` | Recusado (insufficient_funds) |
| `0341` | Autoriza mas falha na captura |
| `9995` | Fica pending, sucesso após 30s (webhook atrasado) |

- Emite webhooks reais contra `POST /api/v1/webhooks/payment-provider`, assinados com HMAC-SHA256 e um secret partilhado — o fluxo de produção é exercitado de ponta a ponta.
- Registado no container via config: `payparcel.payment_provider = fake|stripe`.

## 9. Risk Engine (simulado)

Score 0–100 calculado por regras pesadas e explicáveis:

| Factor | Peso | Exemplo |
|--------|------|---------|
| Prestações em atraso (histórico) | 35 | 2 atrasos → +30 |
| N.º de planos activos | 20 | 3 planos → +15 |
| Valor pedido vs histórico médio | 20 | 3× a média → +15 (ratio ≥ 3 → flag `amount_vs_average`) |
| Antiguidade da conta | 15 | < 30 dias → +12 |
| Compras concluídas com sucesso | −10 | 5 compras pagas → −8 |
| Velocidade de compras (24h) | 20 | ≥ 3 submits → +15 e flag `purchase_velocity` |

Decisão: `low (0–30) → approved`, `medium (31–70) → approved` com limite de valor, `high (71–100) → declined`. Factores persistidos em `risk_assessments.factors` (JSONB) para explicabilidade. **Rotulado na UI como simulação educativa** — não é decisão de crédito real.

## 10. Reconciliação

Job diário que verifica:

1. Todo o payment `captured` tem exactamente 1 `ledger_transaction` do tipo `payment_captured`.
2. Toda a transação do ledger está balanceada (débitos = créditos).
3. `SUM(installments paid)` por plano = soma dos payments captured desse plano.

Divergências geram registo de incidente (log + notificação admin). Este relatório é também um teste de integridade executado na CI.
