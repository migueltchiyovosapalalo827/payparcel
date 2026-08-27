# ADR-007 — RabbitMQ para filas, Redis para cache

- Estado: Aceite
- Data: 2026-08-27

## Contexto

O Laravel suporta filas em Redis, base de dados ou brokers dedicados. Redis já está no stack (cache, sessões, rate limiting). RabbitMQ é uma competência-alvo do autor e um broker dedicado com routing, acknowledgements e dead-letter queues.

## Decisão

**RabbitMQ** como broker de filas do Laravel Queue (jobs de notificações, recibos, cobranças); **Redis** exclusivamente para cache, sessões, rate limiting e locks distribuídos.

## Alternativas consideradas

- **Redis queues para tudo**: menos uma peça de infra, mas mistura responsabilidades e não oferece dead-lettering/routing nativos; menor valor de aprendizagem.
- **Amazon SQS desde já**: acoplaria o dev local à AWS; SQS fica como opção na fase Cloud (embora o plano preveja Amazon MQ para manter paridade).

## Consequências

- (+) Separação clara de responsabilidades; DLQs para jobs falhados; management UI para observar filas.
- (+) Paridade dev/prod (Amazon MQ na fase Cloud).
- (−) Mais um serviço no compose e mais um ponto de falha (aceite; healthchecks e retry configurados).
