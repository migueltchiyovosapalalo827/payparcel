# ADR-008 — Montantes em cêntimos (integer)

- Estado: Aceite
- Data: 2026-08-27

## Contexto

Aritmética de vírgula flutuante produz erros de arredondamento inaceitáveis em dinheiro (`0.1 + 0.2 !== 0.3`). Mesmo `DECIMAL` na BD não impede floats acidentais na camada aplicacional.

## Decisão

Todos os montantes são **inteiros em cêntimos** (`BIGINT` na BD, `int` em PHP, `number` inteiro em TS): €600,00 = `60000`. Na aplicação, o dinheiro circula num value object **`Money`** (amount + currency) em `Domain/Shared`; aritmética monetária fora dele é proibida. Formatação para humanos acontece apenas na fronteira (API Resources / frontend `formatMoney`).

## Alternativas consideradas

- **DECIMAL/NUMERIC + strings**: seguro na BD mas frágil na aplicação (casts implícitos para float).
- **Bibliotecas moneyphp**: válido; adiado — o value object próprio é suficiente e pedagógico; migração é localizada se necessário.

## Consequências

- (+) Sem erros de arredondamento; comparações exactas; regra de arredondamento das prestações trivial de garantir (`floor` + resto na 1.ª).
- (+) Convenção idêntica à dos PSPs reais (Stripe usa minor units).
- (−) Valores lidos em bruto na BD são pouco legíveis para humanos (mitigado por views/formatadores em relatórios).
