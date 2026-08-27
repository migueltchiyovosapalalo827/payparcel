# 09 — Padrões de Código

Convenções obrigatórias para todo o código do PayParcel — humano ou gerado por IA. Em caso de dúvida, este documento decide.

## 1. PHP / Laravel

### 1.1 Base

- **PHP 8.4+**, `declare(strict_types=1)` em todos os ficheiros.
- **PSR-12** via Laravel Pint (config default `laravel`).
- **PHPStan nível 8** (com Larastan) — CI falha abaixo disso.
- Nomes em inglês; comentários apenas quando explicam intenção não óbvia.

### 1.2 Estrutura por domínio

Ver [03-arquitetura.md](03-arquitetura.md). Regras adicionais:

- **Actions**: uma classe = um caso de uso, método único `handle()`, invocável a partir de controller, job ou teste.

```php
declare(strict_types=1);

namespace App\Domain\Installments\Actions;

final readonly class CreateInstallmentPlan
{
    public function __construct(
        private InstallmentScheduler $scheduler,
    ) {}

    public function handle(CreateInstallmentPlanData $data): InstallmentPlan
    {
        // ...
    }
}
```

- **DTOs**: `final readonly` com constructor promotion; criados a partir de Form Requests (`CreatePaymentData::fromRequest($request)`).
- **Enums**: enums backed (`string`) para todos os estados, com métodos de domínio:

```php
enum PaymentStatus: string
{
    case Pending = 'pending';
    case Authorized = 'authorized';
    case Captured = 'captured';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';

    public function canTransitionTo(self $target): bool { /* ... */ }
    public function isFinal(): bool { /* ... */ }
}
```

- **Money**: value object único em `Domain/Shared` (amount em cêntimos + currency); proibido aritmética monetária com int solto fora dele.
- **Models**: casts para enums/Money, relações, scopes. Sem lógica de negócio pesada.
- **Controllers**: máximo ~15 linhas por método — validar (Form Request), autorizar (Policy), chamar Action, devolver Resource.
- **Excepções de domínio**: específicas (`InvalidPaymentTransitionException`), convertidas para o formato de erro da API num handler central.

### 1.3 Transações e consistência

- Operações financeiras multi-tabela: sempre `DB::transaction()`.
- Eventos com efeitos externos (notificações) despachados **após** commit (`DB::afterCommit` / `ShouldDispatchAfterCommit`).
- Locks para concorrência: `lockForUpdate()` ao processar pagamentos da mesma prestação.

### 1.4 Proibições

- `env()` fora de ficheiros de config.
- Query raw com interpolação de strings.
- `$model->status = '...'` fora da state machine do domínio.
- Float para dinheiro, em qualquer circunstância.
- Lógica de negócio em controllers, middleware ou views.

## 2. TypeScript / Vue

- `strict: true` no `tsconfig.json`; proibido `any` (usar `unknown` + narrowing).
- Componentes: Composition API com `<script setup lang="ts">`; `defineProps`/`defineEmits` tipados.
- Nomes de componentes `PascalCase` multi-palavra (`InstallmentList.vue`).
- Estado partilhado só em stores Pinia; chamadas HTTP só em `src/api/` (nunca em componentes).
- Tipos das entidades espelham o contrato OpenAPI (idealmente gerados).
- ESLint (`@vue/eslint-config-typescript`) + Prettier; CI falha com warnings.
- Formatação de dinheiro/datas apenas via utils (`formatMoney`, `formatDate`).

## 3. Testes

### 3.1 Backend — Pest

| Tipo | Onde | O que cobre |
|------|------|-------------|
| Unit | `tests/Unit/Domain/...` | Actions, state machines, cálculo de prestações, Money |
| Feature | `tests/Feature/Api/...` | Endpoints completos com BD (RefreshDatabase) |
| Integração | `tests/Feature/...` | Webhooks de ponta a ponta, ledger, idempotência |

- Nomenclatura descritiva: `it('prevents duplicate webhook processing')`.
- Factories para todos os models; states para cenários (`Payment::factory()->captured()`).
- **Cobertura mínima**: 90% no núcleo financeiro (Payments, Installments, Ledger, Webhooks), 70% no resto — verificada na CI.
- Testes de autorização por endpoint (papel errado → 403/404).
- Testes de propriedade para invariantes: soma das prestações = total; débitos = créditos.

Suite mínima de referência (do plano do projecto):

```
✓ creates installment plan
✓ calculates installment amount with rounding on first installment
✓ processes payment and marks installment paid
✓ prevents duplicate webhook processing
✓ prevents duplicate payment via idempotency key
✓ creates balanced ledger entries on capture
✓ processes refund and reverses ledger
✓ rejects unauthorized access to other customer's data
```

### 3.2 Frontend

- **Vitest** para composables, utils e stores.
- **Playwright** para os fluxos E2E críticos: login → compra → escolher plano → pagamento (fake) → prestação visível como paga.

## 4. Git

### 4.1 Conventional Commits

```
feat(payments): add idempotency key to payment creation
fix(ledger): balance validation before commit
test(installments): property test for rounding invariant
docs(api): document webhook signature validation
chore(ci): add composer audit step
refactor(orders): extract state machine service
```

Âmbitos = módulos de domínio (`payments`, `ledger`, `orders`, ...) ou áreas (`api`, `pwa`, `ci`, `docker`).

### 4.2 Branches

- `main` — sempre verde (CI passa); protegida.
- `feat/<sprint>-<descricao>` (ex.: `feat/s4-payment-webhooks`) → PR para `main`.
- PRs pequenos (< ~400 linhas de diff quando possível), com descrição ligada ao requisito (`RF-PAY-4`).

### 4.3 Definition of Done (por PR)

1. Código segue este documento.
2. Testes novos/actualizados a passar; cobertura não desce.
3. Pint + PHPStan / ESLint sem erros.
4. Documentação afectada actualizada (este repo é documentation-first).
5. Sem secrets, sem `dd()`/`console.log` esquecidos.

## 5. Regras para desenvolvimento guiado por IA

Como o projecto será desenvolvido com assistência de IA, cada sessão/prompt de implementação deve:

1. Referenciar os documentos relevantes (`docs/0X-...md`) como contexto.
2. Respeitar o roadmap ([11-roadmap.md](11-roadmap.md)) — não implementar módulos de sprints futuras.
3. Nunca contornar as regras do domínio financeiro ([05-dominio-financeiro.md](05-dominio-financeiro.md)) por conveniência.
4. Actualizar a documentação quando uma decisão mudar (novo ADR se for decisão de arquitectura).
5. Terminar com testes a passar e lint limpo — nunca entregar código não testado no núcleo financeiro.
