# 07 — Frontend PWA

Uma única aplicação **Vue 3 + TypeScript** servida como **Progressive Web App**, com três áreas (cliente, merchant, admin) separadas por rotas e permissões. Decisão PWA vs app nativa: [ADR-003](decisoes/ADR-003-pwa-antes-de-flutter.md).

## 1. Stack

| Peça | Escolha |
|------|---------|
| Framework | Vue 3 (Composition API + `<script setup>`) |
| Linguagem | TypeScript (`strict: true`) |
| Build | Vite |
| Estado | Pinia |
| Routing | Vue Router 4 |
| Estilos | Tailwind CSS |
| PWA | `vite-plugin-pwa` (Workbox) |
| HTTP | Axios com interceptors (token, erros, correlation id) |
| Validação de formulários | VeeValidate + Zod |
| Testes | Vitest (unit) + Playwright (E2E) |

## 2. Estrutura de pastas

```
frontend/
├── src/
│   ├── api/               # Cliente HTTP + funções por recurso (tipadas pelo contrato OpenAPI)
│   ├── components/        # Componentes partilhados (ui/, layout/)
│   ├── composables/       # useAuth, useMoney, useNotifications...
│   ├── router/            # Rotas + guards por papel
│   ├── stores/            # Pinia stores
│   ├── types/             # Interfaces das entidades (espelham a API)
│   ├── utils/             # formatMoney, formatDate...
│   └── views/
│       ├── auth/
│       ├── customer/
│       ├── merchant/
│       └── admin/
├── public/
└── vite.config.ts
```

## 3. Rotas

### Área do cliente (`/`)

```
/login, /register, /verify-email, /forgot-password
/                     → Dashboard (próximo pagamento, planos activos)
/orders               → Minhas compras
/orders/:uuid         → Detalhe: plano, prestações, pagamentos
/installments         → Próximas prestações + histórico
/payments             → Histórico de pagamentos + recibos
/payment-methods      → Cartões (adicionar/remover/default)
/notifications        → Centro de notificações
/profile              → Perfil + segurança (password, 2FA)
/assistant            → Assistente (perguntas sobre planos/prestações; RAG só dos dados próprios)
/shop                 → Loja de demonstração
```

### Área do merchant (`/merchant`)

```
/merchant             → Dashboard (vendas, pagamentos, pendentes, reembolsos)
/merchant/products    → Catálogo
/merchant/orders      → Vendas
/merchant/orders/:uuid
/merchant/payments    → Pagamentos recebidos
/merchant/refunds     → Reembolsos (lista + pedir)
/merchant/reports     → Relatórios
/merchant/users       → Utilizadores do merchant (só admin do merchant)
```

### Área de administração (`/admin`)

```
/admin                → Dashboard global
/admin/customers      /admin/customers/:uuid
/admin/merchants      /admin/merchants/:uuid
/admin/orders         /admin/payments
/admin/refunds        /admin/risk
/admin/webhooks       /admin/ledger
/admin/audit-logs
```

### Guards

- `requiresAuth` + `requiresRole(customer|merchant|admin)` por meta de rota.
- Utilizador autenticado com papel errado → redirect para a home da sua área.
- Sessão expirada (401 do interceptor) → limpa store, redirect `/login` com `returnUrl`.

## 4. Stores (Pinia)

| Store | Estado | Responsabilidade |
|-------|--------|------------------|
| `useAuthStore` | user, token, role | Login/logout, refresh do perfil, persistência do token |
| `useDashboardStore` | resumo por papel | Carrega dados do dashboard |
| `useOrdersStore` | orders, paginação | Listagem e detalhe |
| `useInstallmentsStore` | prestações | Próximas, histórico, pagar |
| `usePaymentMethodsStore` | cartões | CRUD de cartões tokenizados |
| `useNotificationsStore` | notificações, unreadCount | Lista, marcar lida, badge |
| `useAssistantStore` | mensagens do chat | Perguntas ao assistente (só dados do cliente) |
| `useAdminStore` | dashboards, listagens, risk | Área admin, incluindo `/admin/risk` |

Regras: componentes não chamam a API directamente — passam pelas stores ou por composables; nada de estado global fora do Pinia.

## 5. Tipagem das entidades

Os tipos espelham o contrato OpenAPI do backend (idealmente gerados com `openapi-typescript`):

```typescript
type InstallmentStatus = 'pending' | 'processing' | 'paid' | 'overdue' | 'cancelled'

interface Installment {
  uuid: string
  number: number
  amount: number        // cêntimos
  currency: 'EUR'
  dueDate: string       // YYYY-MM-DD
  paidAt: string | null
  status: InstallmentStatus
}

interface Money {
  amount: number        // cêntimos
  currency: string
}
```

Formatação de dinheiro num único sítio: `formatMoney(10000) → "€100,00"` (`Intl.NumberFormat('pt-PT')`).

## 6. PWA

### Manifest

```json
{
  "name": "PayParcel",
  "short_name": "PayParcel",
  "start_url": "/",
  "display": "standalone",
  "theme_color": "#0F172A",
  "background_color": "#FFFFFF",
  "icons": ["192x192", "512x512", "maskable"]
}
```

### Estratégia offline (Workbox)

| Conteúdo | Estratégia |
|----------|------------|
| Shell da app (JS/CSS/fonts) | Precache (cache-first) |
| GET de dados já vistos (perfil, planos, histórico) | Stale-while-revalidate |
| Operações críticas (pagar, alterar cartão, reembolso) | **Network-only** — sem rede, mostrar erro claro |

Página offline dedicada; banner "Sem ligação — a mostrar dados guardados" quando aplicável. **Nunca** enfileirar operações financeiras para retry automático em background (risco de dupla cobrança percebida).

### Push notifications

- Web Push (VAPID) com permissão pedida em contexto (não no primeiro load).
- Eventos: prestação a vencer (D-3, D-1), pagamento confirmado, pagamento falhado, reembolso concluído.
- Clique na notificação → deep-link para a rota respectiva (`data.url`).

## 7. Wireframes de referência (mobile)

### Dashboard do cliente

```
┌─────────────────────────┐
│       PayParcel         │
├─────────────────────────┤
│ Olá, Miguel             │
│                         │
│ Próximo pagamento       │
│      €150,00            │
│      01 Set             │
│ ┌─────────────────────┐ │
│ │     Pagar agora     │ │
│ └─────────────────────┘ │
│ ─────────────────────── │
│ Minhas compras          │
│ 💻 MacBook              │
│ 3/6 prestações          │
│ €450 / €900             │
├─────────────────────────┤
│ Início Compras Pagar Eu │  ← bottom nav
└─────────────────────────┘
```

### Dashboard desktop (sidebar)

```
┌───────────┬──────────────────────────────────┐
│ Dashboard │  €450      €150       3          │
│ Compras   │  Pago      Próximo    Planos     │
│ Pagamentos│  ──────────────────────────────  │
│ Cartões   │  Próximos pagamentos             │
│ Perfil    │  01 Set  €150  MacBook   [Pagar] │
│           │  01 Out  €150  MacBook           │
└───────────┴──────────────────────────────────┘
```

### Detalhe do plano

```
Plano #1001 — MacBook — €900 em 6x
1  €150  01/09  ✓ PAGO
2  €150  01/10  ✓ PAGO
3  €150  01/11  ✓ PAGO
4  €150  01/12  ● PENDENTE   [Pagar agora]
5  €150  01/01  ○
6  €150  01/02  ○
```

## 8. UX e acessibilidade

- Mobile-first; breakpoints Tailwind (`sm/md/lg`).
- Estados de loading com skeletons; erros com mensagem accionável + retry.
- Valores monetários sempre com moeda visível; estados coloridos com ícone (não só cor).
- Formulários com validação inline; botões de submissão desactivados durante o envio (dupla submissão).
- Contraste AA; navegação por teclado nas tabelas do backoffice.
