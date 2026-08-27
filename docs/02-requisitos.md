# 02 — Requisitos

Requisitos funcionais organizados por módulo de domínio (ver [03-arquitetura.md](03-arquitetura.md)) e requisitos não-funcionais transversais.

Convenção de identificadores: `RF-<MÓDULO>-<n>` (funcional) e `RNF-<n>` (não-funcional).

## 1. Requisitos funcionais

### 1.1 Auth

| ID | Requisito | Critérios de aceitação |
|----|-----------|------------------------|
| RF-AUTH-1 | Registo de cliente com email e password | Email único; password com política mínima (8+ chars); conta criada em estado `pending_verification` |
| RF-AUTH-2 | Verificação de email | Link/código enviado; conta passa a `active` após verificação; login bloqueado sem verificação |
| RF-AUTH-3 | Login com emissão de token (Sanctum) | Token devolvido em caso de sucesso; erro genérico em caso de falha (sem revelar se o email existe) |
| RF-AUTH-4 | Logout / revogação de token | Token deixa de ser aceite imediatamente |
| RF-AUTH-5 | Recuperação de password | Fluxo por email com token de uso único e expiração |
| RF-AUTH-6 | 2FA opcional (TOTP) | Utilizador pode activar/desactivar; login exige código quando activo |
| RF-AUTH-7 | Rate limiting em endpoints de autenticação | Máx. 5 tentativas de login/minuto por IP+email; resposta 429 |

### 1.2 Customers

| ID | Requisito | Critérios de aceitação |
|----|-----------|------------------------|
| RF-CUST-1 | Perfil do cliente (nome, NIF, telefone, data de nascimento) | Cliente edita os próprios dados; NIF validado sintacticamente |
| RF-CUST-2 | Estados do cliente: `pending_verification`, `active`, `suspended`, `blocked` | Cliente `suspended`/`blocked` não pode criar novas orders |
| RF-CUST-3 | Cliente consulta o próprio dashboard | Mostra próximo pagamento, planos activos, total pago/em dívida |

### 1.3 Merchants

| ID | Requisito | Critérios de aceitação |
|----|-----------|------------------------|
| RF-MERC-1 | Admin da plataforma cria merchants | Merchant criado com dados legais (nome, denominação, NIF, contactos) |
| RF-MERC-2 | Merchant tem múltiplos utilizadores com papéis `admin`, `manager`, `operator` | Permissões diferenciadas (ver [08-seguranca.md](08-seguranca.md)) |
| RF-MERC-3 | Estados do merchant: `pending`, `active`, `suspended` | Merchant não-`active` não pode criar vendas |
| RF-MERC-4 | Dashboard do merchant | Totais de vendas, pagamentos recebidos, pendentes e reembolsos |

### 1.4 Products

| ID | Requisito | Critérios de aceitação |
|----|-----------|------------------------|
| RF-PROD-1 | Merchant gere o seu catálogo de produtos | CRUD restrito ao próprio merchant; preço em cêntimos |
| RF-PROD-2 | Produto tem estado `active`/`inactive` | Produtos inactivos não podem ser adicionados a orders |

### 1.5 Orders

| ID | Requisito | Critérios de aceitação |
|----|-----------|------------------------|
| RF-ORD-1 | Criação de order com um ou mais produtos | Total = soma dos itens − desconto; moeda EUR; referência única legível (`ORD-2026-00001`) |
| RF-ORD-2 | Estados: `draft`, `pending_approval`, `approved`, `declined`, `active`, `completed`, `cancelled` | Transições válidas garantidas por máquina de estados (ver [05-dominio-financeiro.md](05-dominio-financeiro.md)) |
| RF-ORD-3 | Order só avança para `approved` após risk assessment | Score registado em `risk_assessments`; decisão auditada |
| RF-ORD-4 | Order `completed` quando todas as prestações estão pagas | Automático, via evento do último pagamento |

### 1.6 Installments

| ID | Requisito | Critérios de aceitação |
|----|-----------|------------------------|
| RF-INST-1 | Criação do plano com 3, 4, 6 ou 12 prestações | Soma das prestações = total do plano (regra de arredondamento na 1.ª prestação) |
| RF-INST-2 | Agendamento de datas de vencimento mensais | 1.ª prestação na data de aprovação (entrada); seguintes em intervalos de 1 mês |
| RF-INST-3 | Estados da prestação: `pending`, `processing`, `paid`, `overdue`, `cancelled` | Prestação vencida e não paga passa a `overdue` via job agendado |
| RF-INST-4 | Cliente consulta prestações futuras e histórico | Ordenadas por vencimento, com estado e valor |

### 1.7 Payments

| ID | Requisito | Critérios de aceitação |
|----|-----------|------------------------|
| RF-PAY-1 | Cobrança de prestação via provider com cartão tokenizado | Nunca transita PAN/CVV pela nossa API |
| RF-PAY-2 | Estados: `pending`, `authorized`, `captured`, `failed`, `cancelled`, `refunded` | Transições válidas por máquina de estados; estado final imutável |
| RF-PAY-3 | Registo de todas as tentativas em `payment_attempts` | Cada tentativa guarda resposta do provider e motivo de falha |
| RF-PAY-4 | Idempotência na criação de pagamentos | Header `Idempotency-Key`; repetição devolve o mesmo resultado sem duplicar cobrança |
| RF-PAY-5 | Retentativa automática de pagamentos falhados | Máx. 3 tentativas com backoff (D+1, D+3, D+5); depois prestação fica `overdue` |
| RF-PAY-6 | Gestão de métodos de pagamento (cartões tokenizados) | Adicionar/remover cartão; definir cartão por omissão; guardar apenas token, brand, last4, expiração |

### 1.8 Refunds

| ID | Requisito | Critérios de aceitação |
|----|-----------|------------------------|
| RF-REF-1 | Reembolso total ou parcial de um pagamento `captured` | Valor ≤ valor capturado − reembolsos anteriores |
| RF-REF-2 | Estados: `pending`, `processing`, `completed`, `failed` | Confirmação chega por webhook do provider |
| RF-REF-3 | Reembolso gera entradas no ledger | Crédito ao cliente, débito ao merchant (conceptual) |
| RF-REF-4 | Reembolso auditado | Quem pediu, quando, valores antigos/novos em `audit_logs` |

### 1.9 Ledger

| ID | Requisito | Critérios de aceitação |
|----|-----------|------------------------|
| RF-LED-1 | Toda a operação financeira gera uma `ledger_transaction` com entradas de débito/crédito | Soma dos débitos = soma dos créditos por transação (dupla entrada) |
| RF-LED-2 | Entradas do ledger são imutáveis | Sem UPDATE/DELETE; correcções fazem-se com transações de estorno |
| RF-LED-3 | Saldo de uma conta é derivado das entradas | Endpoint de saldo calcula (ou lê snapshot materializado) a partir de `ledger_entries` |
| RF-LED-4 | Reconciliação | Relatório que cruza payments `captured` com transações do ledger e sinaliza divergências |

### 1.10 Risk

| ID | Requisito | Critérios de aceitação |
|----|-----------|------------------------|
| RF-RISK-1 | Avaliação de risco na criação da order | Score 0–100 com base em: histórico de pagamentos, atrasos, n.º de planos activos, valor pedido |
| RF-RISK-2 | Faixas: LOW (0–30), MEDIUM (31–70), HIGH (71–100) | LOW → aprovação automática; MEDIUM → aprovação com limite; HIGH → recusa |
| RF-RISK-3 | Resultado persistido em `risk_assessments` com factores explicáveis | JSON com contribuição de cada factor |
| RF-RISK-4 | Rotulado como simulação | UI e documentação indicam que não é decisão de crédito real |

### 1.11 Notifications

| ID | Requisito | Critérios de aceitação |
|----|-----------|------------------------|
| RF-NOT-1 | Notificações por email e push (PWA) | Prestação a vencer (D-3 e D-1), pagamento confirmado, pagamento falhado, reembolso |
| RF-NOT-2 | Processamento assíncrono via fila | Envio nunca bloqueia a request HTTP |
| RF-NOT-3 | Centro de notificações in-app | Lista com estado lido/não lido |

### 1.12 Webhooks

| ID | Requisito | Critérios de aceitação |
|----|-----------|------------------------|
| RF-WH-1 | Endpoint de recepção de webhooks do payment provider | `POST /api/v1/webhooks/payment-provider` |
| RF-WH-2 | Validação de assinatura | Requests com assinatura inválida → 401, evento não processado |
| RF-WH-3 | Idempotência por `UNIQUE(provider, event_id)` | Evento repetido → 200 sem reprocessamento |
| RF-WH-4 | Evento guardado antes de processado | Payload persiste mesmo que o processamento falhe; reprocessável |

### 1.13 Audit

| ID | Requisito | Critérios de aceitação |
|----|-----------|------------------------|
| RF-AUD-1 | Registo de operações sensíveis (pagamentos, reembolsos, alterações de estado, acessos admin) | `audit_logs` com actor, acção, entidade, valores antigos/novos, IP, user agent |
| RF-AUD-2 | Audit logs imutáveis e consultáveis no backoffice | Filtros por actor, entidade, período |

## 2. Requisitos não-funcionais

| ID | Categoria | Requisito |
|----|-----------|-----------|
| RNF-1 | Consistência financeira | Operações que envolvem dinheiro correm em transações de BD; dupla entrada no ledger sempre balanceada; valores monetários em **cêntimos (integer)**, nunca float |
| RNF-2 | Idempotência | Webhooks e criação de pagamentos são idempotentes por desenho |
| RNF-3 | Auditabilidade | Toda a mudança de estado financeiro é rastreável (audit log + ledger) |
| RNF-4 | Segurança | Ver [08-seguranca.md](08-seguranca.md); nunca armazenar PAN/CVV; OWASP Top 10; RBAC |
| RNF-5 | Performance | p95 < 300ms nos endpoints de leitura; trabalho pesado em jobs assíncronos |
| RNF-6 | Disponibilidade (MVP) | Ambiente único Docker; sem HA no MVP — planeada para fase Cloud |
| RNF-7 | Testabilidade | Núcleo financeiro (ledger, payments, installments, webhooks) com cobertura ≥ 90%; restante ≥ 70% |
| RNF-8 | Observabilidade | Logs estruturados (JSON) com correlation id; health check endpoint |
| RNF-9 | Internacionalização | Conteúdo em PT; datas ISO 8601 e moeda EUR no MVP |
| RNF-10 | RGPD | Dados pessoais mínimos; direito ao apagamento via anonimização (soft delete + scrubbing); dados de cartão nunca presentes |

## 3. Regras de negócio críticas

1. **Dinheiro em cêntimos**: todos os montantes são `integer` (cêntimos). €600 = `60000`.
2. **Arredondamento de prestações**: `prestação = floor(total / n)`; a diferença acumulada soma-se à **primeira** prestação. Ex.: €100 em 3x → 1.ª €33,34 + 2× €33,33.
3. **Um plano por order**: cada order tem exactamente um installment plan activo.
4. **Pagamento ≠ movimento financeiro**: um `payment` CAPTURED gera uma `ledger_transaction` — o saldo nunca é actualizado directamente.
5. **Estados finais**: `captured`, `failed`, `cancelled` e `refunded` (payments) são terminais excepto `captured → refunded`.
6. **Webhook antes de tudo**: a fonte de verdade do estado de um pagamento é o provider (via webhook), não a resposta síncrona.
