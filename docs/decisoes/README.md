# Architecture Decision Records (ADRs)

Registo das decisões de arquitectura do PayParcel. Cada ADR é imutável depois de aceite — se a decisão mudar, cria-se um novo ADR que substitui o anterior (`superseded by`).

## Índice

| ADR | Decisão | Estado |
|-----|---------|--------|
| [ADR-001](ADR-001-modular-monolith.md) | Modular Monolith em vez de microservices | Aceite |
| [ADR-002](ADR-002-postgresql.md) | PostgreSQL em vez de MySQL | Aceite |
| [ADR-003](ADR-003-pwa-antes-de-flutter.md) | PWA antes de app nativa Flutter | Aceite |
| [ADR-004](ADR-004-sanctum.md) | Laravel Sanctum para autenticação da API | Aceite |
| [ADR-005](ADR-005-ledger-dupla-entrada.md) | Ledger imutável de dupla entrada | Aceite |
| [ADR-006](ADR-006-fake-payment-provider.md) | FakePaymentProvider atrás de PaymentProviderInterface | Aceite |
| [ADR-007](ADR-007-rabbitmq.md) | RabbitMQ para filas, Redis para cache | Aceite |
| [ADR-008](ADR-008-dinheiro-em-centimos.md) | Montantes em cêntimos (integer) | Aceite |
| [ADR-009](ADR-009-aws-ecs-cloudfront.md) | Staging AWS: ECS Fargate + CloudFront | Aceite |
| [ADR-010](ADR-010-risk-engine-llm-provider.md) | Risk engine por regras + LlmProvider no assistente | Aceite |

## Template

```markdown
# ADR-NNN — Título

- Estado: Proposto | Aceite | Substituído por ADR-XXX
- Data: YYYY-MM-DD

## Contexto
(o problema e as forças em jogo)

## Decisão
(o que foi decidido)

## Alternativas consideradas
(e porque foram rejeitadas)

## Consequências
(positivas e negativas)
```
