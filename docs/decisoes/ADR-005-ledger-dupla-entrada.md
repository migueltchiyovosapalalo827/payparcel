# ADR-005 — Ledger imutável de dupla entrada

- Estado: Aceite
- Data: 2026-08-27

## Contexto

Numa plataforma de pagamentos, manter apenas um campo `balance` actualizado por atribuição (`balance -= x`) perde o histórico, impede auditoria e permite estados inconsistentes em caso de bugs ou concorrência.

## Decisão

Todo o movimento financeiro é registado como uma **`ledger_transaction`** com **entradas de débito e crédito** (`ledger_entries`) que somam o mesmo valor. As entradas são **imutáveis** (sem UPDATE/DELETE, com trigger PostgreSQL como defesa em profundidade). Correcções fazem-se por transações de estorno (`reversal`). Saldos são derivados das entradas.

## Alternativas consideradas

- **Campo balance mutável**: simples mas sem histórico, sem auditoria, propenso a race conditions.
- **Event sourcing completo**: poderoso mas complexidade elevada (projections, replays) desnecessária — o ledger dá as garantias financeiras pretendidas com muito menos custo.

## Consequências

- (+) Auditoria completa, reconciliação possível, semântica de sistemas financeiros reais (objectivo de aprendizagem central do projecto).
- (+) Erros corrigem-se com rasto (estornos), nunca com edições silenciosas.
- (−) Consultar saldos exige agregação (aceitável; snapshot materializado se vier a ser preciso).
