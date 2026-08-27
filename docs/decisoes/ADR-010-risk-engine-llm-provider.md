# ADR-010 — Risk engine por regras e assistente com LlmProvider

- Estado: Aceite
- Data: 2026-08-27

## Contexto

O MVP precisa de um motor de risco no submit da order (RF-ORD-3) e de um assistente para o cliente perguntar sobre os próprios planos. Um modelo de ML treinado ou um LLM sem isolamento de dados não cabem no âmbito educativo: não há histórico real, e um leak entre clientes seria inaceitável. Ainda assim, o desenho tem de ser substituível (provider de LLM, regras vs modelo).

## Decisão

1. **Risk engine por regras explicáveis** (`RuleBasedRiskEngine`): score 0–100 com factores persistidos em `risk_assessments.factors` (JSONB). Decisão: `low` → `approved`; `medium` → `approved` até um limite de valor (`PAYPARCEL_RISK_MEDIUM_LIMIT`, default €1500) senão `manual_review`; `high` → `declined`. Flags de fraude (velocidade de compras, valor vs média) são sinalizadores educativos, não um classificador de fraude real. `PAYPARCEL_AUTO_APPROVE_ORDERS` continua a forçar aprovação **depois** do assessment, para a demo; a decisão calculada fica auditada (`RISK_ASSESSED`).

2. **Assistente atrás de `LlmProvider`**: implementação por omissão `SimulatorLlmProvider` (determinístico, sem rede). `OpenAiCompatibleLlmProvider` só se `PAYPARCEL_LLM_DRIVER=openai` com API key e **nunca** em `testing`. O contexto RAG é construído só com orders/planos/prestações do cliente autenticado. Guardrails recusam UUIDs/emails alheios e prompts adversariais; a resposta é sanitizada antes de sair. Auditoria `ASSISTANT_QUERIED` guarda `refused` e `question_length`, nunca o texto da pergunta.

## Alternativas consideradas

- **Score opaco / modelo treinado**: sem dados reais nem explicabilidade exigida pelo admin.
- **LLM sem interface / chamado directo no controller**: impede testes determinísticos e troca de provider.
- **RAG sobre a BD inteira com “o modelo promete não vazar”**: insuficiente; o isolamento tem de ser no código (allowlist de UUIDs).

## Consequências

- (+) Score reproduzível e visível no backoffice; testes de propriedade sobre os exemplos da documentação.
- (+) Assistente testável na CI sem chave externa; testes adversariais cobrem leak entre clientes.
- (−) O simulador não demonstra qualidade de um LLM real; o provider OpenAI-compatible fica opcional e continua sujeito aos mesmos guardrails.
