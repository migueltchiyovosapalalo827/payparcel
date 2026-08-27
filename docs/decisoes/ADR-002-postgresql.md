# ADR-002 — PostgreSQL em vez de MySQL

- Estado: Aceite
- Data: 2026-08-27

## Contexto

O autor tem experiência prévia com MySQL. O projecto tem requisitos fortes de integridade (constraints financeiras), usa JSONB (webhooks, risk factors, audit) e serve também como veículo de aprendizagem de PostgreSQL, muito pedido em vagas backend modernas.

## Decisão

**PostgreSQL 16+** como única base de dados do projecto.

## Alternativas consideradas

- **MySQL**: familiar, mas CHECK constraints historicamente mais fracas, JSONB inferior (JSON sem indexação equivalente a GIN), sem índices parciais (usados p.ex. em "um cartão default por cliente").

## Consequências

- (+) CHECK constraints, índices parciais, JSONB com indexação, triggers robustos (imutabilidade do ledger), window functions/CTEs para relatórios.
- (+) Valor de aprendizagem alinhado com o objectivo de carreira.
- (−) Curva de aprendizagem em tuning/EXPLAIN — aceite como objectivo, não como custo.
