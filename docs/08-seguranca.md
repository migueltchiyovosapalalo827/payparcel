# 08 — Segurança

Segurança é requisito de primeira classe desde o primeiro commit — não uma fase final.

## 1. Dados de cartão (regra absoluta)

| Proibido armazenar/transportar | Permitido armazenar |
|--------------------------------|---------------------|
| PAN completo (`4532 1234 1234 1234`) | `provider_token` (token do PSP) |
| CVV/CVC | `brand` (visa/mastercard) |
| Track data / magstripe | `last_four` |
| | `expiry_month` / `expiry_year` |

- A tokenização acontece **no provider** (no MVP, o FakePaymentProvider simula o fluxo): o frontend troca os dados do cartão directamente com o provider e a nossa API só recebe o token.
- Logs, audit logs e `provider_response` (JSONB) passam por **scrubbing** de campos sensíveis antes de persistir.
- Isto mantém a aplicação fora do âmbito pesado de PCI DSS (SAQ-A conceptualmente).

## 2. Autenticação

- Passwords: hash **argon2id** (config Laravel), política mínima de 8+ caracteres verificada contra listas de passwords comuns.
- **Sanctum** com Bearer tokens; expiração configurada; revogação no logout e em alteração de password.
- Verificação de email obrigatória antes do primeiro login efectivo.
- **2FA TOTP** opcional (obrigatório para contas `admin`).
- Mensagens de erro genéricas no login (não revelar se o email existe).
- Bloqueio progressivo após tentativas falhadas (rate limiting + lockout temporário).

## 3. Autorização (RBAC)

### Papéis

| Papel | Âmbito |
|-------|--------|
| `customer` | Apenas os próprios dados (orders, prestações, pagamentos, cartões) |
| `merchant_user` `admin` | Tudo do seu merchant + gestão de utilizadores do merchant |
| `merchant_user` `manager` | Vendas, pagamentos, reembolsos, relatórios do seu merchant |
| `merchant_user` `operator` | Consulta de vendas e pagamentos do seu merchant (read-only + criar venda) |
| `admin` (plataforma) | Backoffice completo |

### Implementação

- **Policies Laravel** por model — toda a query de listagem é scoped (`whereBelongsTo($customer)` / `where('merchant_id', ...)`) — nunca filtrar só no frontend.
- Recurso de outro utilizador → **404** (não 403, para não confirmar existência).
- Abilities no token Sanctum como segunda camada (`role:customer` etc.).
- Testes de autorização obrigatórios por endpoint (matriz papel × recurso).

## 4. Webhooks

- Assinatura **HMAC-SHA256** do payload com secret partilhado; header `X-Provider-Signature`.
- Comparação com `hash_equals` (timing-safe).
- Assinatura inválida → 401 e o evento **não é guardado**.
- Idempotência por `UNIQUE(provider, event_id)` (ver [05-dominio-financeiro.md](05-dominio-financeiro.md)).
- Tolerância de timestamp (rejeitar eventos com mais de 5 minutos — anti-replay).

## 5. OWASP Top 10 — medidas concretas

| Risco | Medida |
|-------|--------|
| A01 Broken Access Control | Policies + scoping por dono + testes de autorização; UUIDs públicos (anti-enumeração) |
| A02 Cryptographic Failures | TLS obrigatório; argon2id; `two_factor_secret` encriptado (Laravel encrypted cast); secrets fora do código |
| A03 Injection | Eloquent/query builder com bindings; nunca concatenar SQL; validação estrita de input (Form Requests) |
| A04 Insecure Design | Máquinas de estado, idempotência, ledger imutável — desenho documentado antes do código |
| A05 Security Misconfiguration | `APP_DEBUG=false` fora de local; headers de segurança (CSP, HSTS, X-Content-Type-Options); CORS restrito à origem da PWA |
| A06 Vulnerable Components | `composer audit` + `npm audit` na CI; Dependabot |
| A07 Auth Failures | Rate limiting, lockout, 2FA, sessões revogáveis |
| A08 Integrity Failures | Webhooks assinados; CI com lockfiles (`composer.lock`, `package-lock.json`) |
| A09 Logging Failures | Logs estruturados com correlation id; audit logs imutáveis; alertas em falhas de webhook/reconciliação |
| A10 SSRF | Nenhum fetch de URLs fornecidas por utilizadores no MVP |

## 6. Rate limiting

| Alvo | Limite | Armazenamento |
|------|--------|---------------|
| Login/registo/reset | 5/min por IP+email | Redis |
| API autenticada | 60/min por token | Redis |
| Webhooks | 300/min por IP | Redis |
| Pagamento manual (`/installments/{uuid}/pay`) | 3/min por utilizador | Redis |

## 7. Audit logs

Operações que **obrigatoriamente** geram registo em `audit_logs`:

- Login (sucesso/falha), alteração de password, activação/desactivação de 2FA.
- Criação/alteração de estado de orders, payments, refunds.
- Alterações de dados de clientes/merchants por admins.
- Suspensão/bloqueio de contas.
- Reprocessamento manual de webhooks.
- Acessos a extractos do ledger no backoffice.

Formato: actor (`user_id` ou sistema), acção, entidade, `old_values`/`new_values` (com scrubbing), IP, user agent, timestamp. Imutáveis (sem update/delete).

## 8. Gestão de secrets

- Local: `.env` (nunca commitado; `.env.example` sem valores reais).
- CI: GitHub Actions Secrets.
- Futuro (AWS): SSM Parameter Store / Secrets Manager.
- Rotação documentada para: `APP_KEY`, secret de webhooks, credenciais de BD.

## 9. RGPD (dados pessoais)

- Minimização: só recolhemos o necessário (nome, email, NIF, telefone, data de nascimento).
- Direito ao apagamento: anonimização do cliente (scrubbing de PII) preservando integridade financeira do ledger — registos financeiros não são apagados, são desassociados de PII.
- Dados de cartão: inexistentes por desenho.
- Exportação de dados do próprio utilizador (fase pós-MVP).

## 10. Segurança de infraestrutura

- Containers non-root; imagens oficiais mínimas (alpine/slim); sem secrets em imagens.
- PostgreSQL/Redis/RabbitMQ **não expostos** publicamente — apenas na rede Docker interna.
- Dependências actualizadas via CI (audit) — build falha com vulnerabilidades critical/high.
