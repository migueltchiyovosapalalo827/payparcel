# ADR-001 — Modular Monolith em vez de microservices

- Estado: Aceite
- Data: 2026-08-27

## Contexto

O PayParcel tem múltiplos domínios com fronteiras claras (payments, ledger, orders, installments...). Sistemas FinTech reais usam frequentemente microservices, e o projecto serve também para demonstrar competências de arquitectura. Porém, é desenvolvido por 1 pessoa, e transações financeiras exigem consistência forte entre payments, installments e ledger.

## Decisão

Um único deployable Laravel (**Modular Monolith**) com módulos por domínio em `app/Domain/<Modulo>/`, comunicando entre si por Actions públicas e Events — nunca por acesso directo a Models de outro módulo.

## Alternativas consideradas

- **Microservices**: overhead operacional (deploys múltiplos, observabilidade distribuída, sagas para consistência) desproporcional para uma equipa de 1; a consistência financeira entre serviços exigiria padrões complexos (outbox, sagas) logo no MVP.
- **Monólito clássico (pastas por tipo técnico)**: não demonstra arquitectura e degrada-se rapidamente com 13 domínios.

## Consequências

- (+) Transações de BD atómicas entre payment, installment e ledger.
- (+) Um único deploy, uma pipeline, um compose.
- (+) Fronteiras de módulo preparam uma eventual extração futura (ex.: Payments como serviço).
- (−) Exige disciplina nas fronteiras (garantida por convenção e review — ver [09-padroes-codigo.md](../09-padroes-codigo.md)).
