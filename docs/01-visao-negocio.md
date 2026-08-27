# 01 — Visão de Negócio

## 1. O problema

Consumidores querem adquirir produtos e serviços de valor médio/alto (€200–€2.000) sem pagar o valor total de imediato. Comerciantes querem vender mais, reduzindo a barreira do preço, sem assumir eles próprios o risco e a gestão operacional do parcelamento.

O modelo **Buy Now, Pay Later (BNPL)** resolve este problema: uma plataforma intermediária paga (conceptualmente) o comerciante e cobra o cliente em prestações no cartão.

## 2. Proposta de valor

| Para quem | Valor |
|-----------|-------|
| **Cliente** | Compra hoje e paga em 3, 4, 6 ou 12 prestações no cartão, com total transparência do plano de pagamento |
| **Merchant** | Aumenta conversão e ticket médio; recebe visibilidade completa de vendas, pagamentos e reembolsos num dashboard |
| **Operador da plataforma (admin)** | Gere clientes, merchants, transações e incidentes com auditoria completa e avaliação de risco |

## 3. Exemplo canónico

> Compra de **€600** numa loja aderente.

O cliente escolhe um dos planos:

```
3x  → €200/mês
4x  → €150/mês
6x  → €100/mês
12x → €50/mês
```

O sistema:

1. Cria a **Order** (compra) associada ao cliente e ao merchant.
2. Cria o **Installment Plan** com as prestações agendadas.
3. Processa o pagamento de cada prestação na data de vencimento (via provider com tokenização do cartão).
4. Regista cada movimento no **ledger financeiro imutável**.
5. Notifica o cliente (prestação próxima, pagamento confirmado, falha).

## 4. Personas

### 4.1 Cliente (Customer)

- Pessoa singular que compra em lojas aderentes.
- Necessidades: registar-se, adicionar cartão (tokenizado), acompanhar compras e prestações, pagar, ver histórico e recibos.
- Acede via **PWA** (área `/`).

### 4.2 Comerciante (Merchant)

- Loja/parceiro que vende através da plataforma.
- Um merchant tem vários utilizadores com papéis distintos: **Admin**, **Manager**, **Operator**.
- Necessidades: criar vendas, acompanhar pagamentos e parcelamentos, pedir reembolsos, consultar relatórios.
- Acede via PWA (área `/merchant`).

### 4.3 Administrador da plataforma (Admin)

- Equipa interna que opera a plataforma.
- Necessidades: gerir clientes e merchants, monitorizar transações, tratar incidentes e reembolsos, consultar risk assessments, webhooks e audit logs.
- Acede via PWA (área `/admin`).

## 5. Fluxo de negócio principal

```mermaid
flowchart TD
    A[Cliente escolhe produto no merchant] --> B["Cliente escolhe plano (ex.: 6x)"]
    B --> C[Sistema cria Order]
    C --> D[Risk Engine avalia o pedido]
    D -->|aprovado| E[Sistema cria Installment Plan + prestações]
    D -->|recusado| X[Order recusada + notificação]
    E --> F[Pagamento da entrada / 1.ª prestação via provider]
    F --> G[Webhook do provider confirma pagamento]
    G --> H[Payment = CAPTURED, Installment = PAID]
    H --> I[Registo no Ledger]
    I --> J[Notificação ao cliente e merchant]
    J --> K[Prestações seguintes cobradas nas datas de vencimento]
```

## 6. Fluxos secundários

- **Reembolso**: merchant ou admin inicia; o provider processa; webhook confirma; ledger regista o crédito; prestações futuras são canceladas ou ajustadas.
- **Falha de pagamento**: prestação passa a `OVERDUE`; sistema faz retentativas (payment attempts); cliente é notificado; casos persistentes ficam visíveis no backoffice como incidentes.
- **Onboarding de merchant**: admin cria o merchant e o utilizador admin do merchant; merchant configura produtos.

## 7. Âmbito do MVP

O MVP é um **ambiente de demonstração** — nenhum dinheiro real é movimentado.

### Dentro do âmbito

- Registo e autenticação de clientes, merchant users e admins (com verificação de email).
- Gestão de cartões **tokenizados** (nunca guardamos PAN/CVV — ver [08-seguranca.md](08-seguranca.md)).
- Criação de orders com produtos e escolha de plano de parcelamento.
- Geração automática do plano de prestações com datas de vencimento.
- Processamento de pagamentos via **FakePaymentProvider** (simula SUCCESS, FAILED, PENDING, REFUNDED).
- Webhooks assinados e idempotentes.
- Ledger financeiro de dupla entrada, imutável.
- Reembolsos.
- Risk scoring **simulado** (0–100) baseado em regras simples.
- Dashboards: cliente, merchant e admin.
- Auditoria de todas as operações relevantes.

### Fora do âmbito (explicitamente)

- Integração com PSP/banco real (a arquitectura prevê-a via `PaymentProviderInterface`, mas o MVP usa o provider fake).
- Motor de decisão de crédito real — em Portugal/UE isto entra em terreno regulatório (DL 133/2009, supervisão do Banco de Portugal, RGPD para decisões automatizadas). O risk engine é apresentado como **simulador educativo**.
- Cobrança judicial, recuperação de crédito, reporting a centrais de risco.
- App nativa (Flutter/React Native) — fica para depois da PWA (ver [ADR-003](decisoes/ADR-003-pwa-antes-de-flutter.md)).
- Multi-moeda (MVP é apenas EUR).

## 8. Modelo de receita (conceptual)

Documentado apenas para dar realismo ao domínio; não implementado como faturação real no MVP:

- Comissão do merchant por transação (ex.: 2–6% consoante o plano).
- Juros/encargos ao cliente em planos longos (ex.: 12x) — no MVP o campo `interest_rate` existe no plano, com valor 0 por omissão.

## 9. Métricas de sucesso do projecto (enquanto portfólio)

- Núcleo financeiro com cobertura de testes alta (ledger, idempotência, estados de pagamento).
- Arquitectura documentada e coerente com o código.
- CI/CD funcional com pipeline verde.
- Demo utilizável de ponta a ponta: registo → compra → plano → pagamento simulado → ledger → notificação.
