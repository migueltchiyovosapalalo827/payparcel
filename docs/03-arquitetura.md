# 03 — Arquitectura

## 1. Visão geral do sistema

```mermaid
flowchart TB
    subgraph clients [Clientes]
        PWA["PWA — Vue 3 + TypeScript<br/>(cliente / merchant / admin)"]
    end

    PWA -->|HTTPS / REST| NGINX[Nginx]
    NGINX --> API["Laravel API<br/>PHP 8.4+ — Modular Monolith"]

    API --> PG[("PostgreSQL<br/>dados + ledger")]
    API --> REDIS[("Redis<br/>cache, sessões, rate limit")]
    API --> MQ["RabbitMQ<br/>filas de eventos"]

    MQ --> WORKER["Workers<br/>(jobs assíncronos)"]
    SCHED["Scheduler<br/>(cron Laravel)"] --> API

    PSP["Payment Provider<br/>(Fake no MVP)"] -->|webhooks assinados| NGINX
    API -->|authorize / capture / refund| PSP

    WORKER --> PG
    WORKER --> NOTIF["Email / Push"]
```

## 2. Decisão estrutural: Modular Monolith

Escolhemos um **Modular Monolith** em vez de microservices ([ADR-001](decisoes/ADR-001-modular-monolith.md)):

- Uma equipa de 1 pessoa não beneficia do overhead operacional de microservices (deploys múltiplos, observabilidade distribuída, contratos entre serviços).
- Transações financeiras exigem consistência forte — muito mais simples numa única base de dados.
- Os módulos de domínio têm fronteiras claras; se um dia for necessário extrair um serviço (ex.: Payments), a fronteira já existe.

### Regras entre módulos

1. Um módulo **não acede a Models de outro módulo directamente** — comunica via Actions/Services públicos ou Events.
2. Efeitos secundários entre domínios são feitos por **eventos** (ex.: `PaymentCaptured` → listener do Ledger cria a transação).
3. Enums e DTOs partilhados vivem no módulo `Shared`.

## 3. Estrutura de directórios (backend)

```
app/
├── Domain/
│   ├── Shared/            # Value objects (Money), enums e contratos partilhados
│   ├── Auth/
│   ├── Customers/
│   ├── Merchants/
│   ├── Products/
│   ├── Orders/
│   ├── Installments/
│   ├── Payments/
│   ├── Refunds/
│   ├── Ledger/
│   ├── Risk/
│   ├── Notifications/
│   ├── Webhooks/
│   └── Audit/
│
├── Http/
│   ├── Controllers/Api/V1/   # Controllers finos: validam, delegam a Actions, respondem
│   ├── Requests/             # Form Requests por endpoint
│   ├── Resources/            # API Resources (serialização)
│   └── Middleware/
│
└── Providers/
```

Estrutura interna de cada módulo (exemplo `Payments`):

```
app/Domain/Payments/
├── Actions/
│   ├── CreatePayment.php
│   ├── CapturePayment.php
│   ├── RefundPayment.php
│   └── CancelPayment.php
├── DTOs/
│   └── CreatePaymentData.php
├── Enums/
│   └── PaymentStatus.php
├── Events/
│   ├── PaymentCaptured.php
│   └── PaymentFailed.php
├── Jobs/
│   └── ChargeInstallmentJob.php
├── Listeners/
├── Models/
│   ├── Payment.php
│   ├── PaymentAttempt.php
│   └── PaymentMethod.php
├── Providers/               # Integração com PSPs
│   ├── PaymentProviderInterface.php
│   └── FakePaymentProvider.php
├── Services/
│   └── PaymentStateMachine.php
└── Exceptions/
```

### Responsabilidades por camada

| Camada | Responsabilidade | Não faz |
|--------|------------------|---------|
| Controller | Autorizar, validar (Form Request), chamar Action, devolver Resource | Lógica de negócio |
| Action | Um caso de uso, uma classe, um método `handle()` | Acesso a HTTP |
| Service | Lógica reutilizada por várias Actions (ex.: state machine) | Orquestrar casos de uso |
| Model | Persistência, relações, casts, scopes | Regras de negócio complexas |
| Job | Trabalho assíncrono; chama Actions | Lógica própria |
| Event/Listener | Comunicação entre módulos | Lógica síncrona crítica |

## 4. Fluxo assíncrono (eventos e filas)

```mermaid
flowchart LR
    A["CapturePayment (Action)"] -->|dispara| E["Event: PaymentCaptured"]
    E --> L1["Listener: CreateLedgerTransaction"]
    E --> L2["Job: SendPaymentNotification"]
    E --> L3["Job: GenerateReceipt"]
    E --> L4["Job: MarkInstallmentPaid"]
    L2 --> MQ[RabbitMQ]
    L3 --> MQ
    MQ --> W[Workers]
```

- **Síncrono (mesma transação de BD)**: mudança de estado do payment + entrada no ledger + estado da prestação — consistência financeira não pode depender de filas.
- **Assíncrono (fila)**: notificações, recibos, analytics, e tudo o que pode falhar e ser reprocessado sem corromper dinheiro.
- Fila: RabbitMQ como broker do Laravel Queue; Redis como cache/sessões/locks ([ADR-007](decisoes/ADR-007-rabbitmq.md)).

## 5. Scheduler (tarefas agendadas)

| Tarefa | Frequência | Descrição |
|--------|------------|-----------|
| `charge-due-installments` | diária (06:00) | Encontra prestações `pending` vencidas hoje e despacha `ChargeInstallmentJob` |
| `mark-overdue-installments` | diária (07:00) | Prestações vencidas sem pagamento → `overdue` |
| `retry-failed-payments` | diária (08:00) | Retentativas conforme política D+1/D+3/D+5 |
| `send-due-reminders` | diária (09:00) | Notificações D-3 e D-1 de vencimento |
| `reconciliation-report` | diária (23:00) | Cruza payments vs ledger e regista divergências |

## 6. Máquinas de estado

Estados e transições são implementados como **Enums PHP + serviço de transição** que valida cada mudança (ver detalhe em [05-dominio-financeiro.md](05-dominio-financeiro.md)). Nenhum estado é alterado por atribuição directa ao model fora do serviço.

## 7. Fronteira com o payment provider

Toda a comunicação com PSPs passa pela interface do módulo Payments:

```php
interface PaymentProviderInterface
{
    public function authorize(AuthorizePaymentData $data): ProviderPaymentResult;
    public function capture(string $providerReference, Money $amount): ProviderPaymentResult;
    public function refund(string $providerReference, Money $amount): ProviderRefundResult;
    public function getPayment(string $providerReference): ProviderPaymentResult;
    public function verifyWebhookSignature(string $payload, string $signature): bool;
}
```

- MVP: `FakePaymentProvider` (simula SUCCESS/FAILED/PENDING/REFUNDED, emite webhooks assinados contra a própria app) — [ADR-006](decisoes/ADR-006-fake-payment-provider.md).
- Futuro: `StripeProvider` ou outro, sem alterar o domínio (Dependency Inversion + Adapter).

## 8. Frontend

SPA/PWA separada do backend, comunicando exclusivamente via REST API com tokens Sanctum. Detalhe em [07-frontend-pwa.md](07-frontend-pwa.md).

```
payparcel/
├── backend/    # Laravel
└── frontend/   # Vue 3 + Vite (PWA)
```

## 9. Ambientes

| Ambiente | Infra | Provider de pagamentos |
|----------|-------|------------------------|
| local | Docker Compose | Fake |
| ci | GitHub Actions (serviços efémeros) | Fake |
| staging (futuro) | AWS | Fake ou sandbox de PSP real |
| production (futuro) | AWS | PSP real |

## 10. Observabilidade (MVP)

- Logs estruturados JSON (canal `stderr` para Docker), com `correlation_id` por request (middleware).
- `GET /api/health` — verifica BD, Redis e RabbitMQ.
- Métricas e APM ficam para a fase Cloud (CloudWatch).
