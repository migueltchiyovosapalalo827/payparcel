# ADR-006 — FakePaymentProvider atrás de PaymentProviderInterface

- Estado: Aceite
- Data: 2026-08-27

## Contexto

O MVP é um ambiente de demonstração sem dinheiro real. Integrar um PSP real (Stripe, Adyen...) desde o início cria dependência externa, exige contas/sandboxes e desvia o foco da arquitectura. Porém, queremos exercitar o fluxo completo de produção: tokenização, authorize/capture, webhooks assinados, falhas.

## Decisão

Definir **`PaymentProviderInterface`** no domínio Payments e implementar um **`FakePaymentProvider`** que: simula resultados determinísticos por cartão de teste (convenção tipo Stripe: `4242` sucesso, `0002` recusado...), e **emite webhooks reais assinados (HMAC)** contra o próprio endpoint da aplicação. O provider é seleccionado por configuração (`PAYPARCEL_PAYMENT_PROVIDER`).

## Alternativas consideradas

- **Sandbox de PSP real desde o início**: dependência externa na CI, rate limits, setup de conta; adiciona pouco valor arquitectural face ao fake.
- **Mocks apenas nos testes**: não exercita o fluxo de webhooks/idempotência em execução real (demo).

## Consequências

- (+) Todo o pipeline de pagamentos (incluindo webhooks e idempotência) funciona de ponta a ponta offline e na CI.
- (+) Demonstra Dependency Inversion + Adapter/Strategy; adicionar `StripeProvider` no futuro não toca no domínio.
- (−) O fake pode divergir de comportamentos reais de PSPs (mitigado documentando os cenários simulados).
