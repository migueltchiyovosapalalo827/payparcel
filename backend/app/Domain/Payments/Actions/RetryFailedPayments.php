<?php

declare(strict_types=1);

namespace App\Domain\Payments\Actions;

use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Models\Installment;
use App\Domain\Payments\Enums\PaymentMethodStatus;
use App\Domain\Payments\Models\PaymentMethod;
use Illuminate\Support\Facades\Log;
use Ramsey\Uuid\Uuid;
use Throwable;

/**
 * Retentativas de pagamento falhado (doc 05 §7): D+1 e D+3 após o vencimento.
 * D+5 esgota as tentativas — a prestação já está overdue via o job diário.
 * Cada retentativa cria um novo payment com chave determinística.
 */
final readonly class RetryFailedPayments
{
    /** @var list<int> */
    private const RETRY_OFFSETS_DAYS = [1, 3];

    private const MAX_PAYMENTS = 3;

    public function __construct(
        private ChargeInstallment $chargeInstallment,
    ) {}

    /**
     * @return array{retried: int, skipped: int}
     */
    public function handle(): array
    {
        $retried = 0;
        $skipped = 0;

        $installments = Installment::query()
            ->where('status', InstallmentStatus::Overdue)
            ->where(function ($query): void {
                foreach (self::RETRY_OFFSETS_DAYS as $offset) {
                    $query->orWhereDate('due_date', today()->subDays($offset));
                }
            })
            ->whereHas('payments', fn ($query) => $query->whereIn('status', ['failed', 'cancelled']))
            ->with('plan.order')
            ->orderBy('id')
            ->get();

        foreach ($installments as $installment) {
            if ($this->retry($installment)) {
                $retried++;
            } else {
                $skipped++;
            }
        }

        return ['retried' => $retried, 'skipped' => $skipped];
    }

    private function retry(Installment $installment): bool
    {
        $customerId = $installment->plan?->order?->customer_id;

        if ($customerId === null) {
            return false;
        }

        $method = PaymentMethod::query()
            ->where('customer_id', $customerId)
            ->where('status', PaymentMethodStatus::Active)
            ->where('is_default', true)
            ->first();

        if ($method === null) {
            return false;
        }

        $previous = $installment->payments()->count();

        if ($previous >= self::MAX_PAYMENTS) {
            return false;
        }

        $attemptNumber = $previous + 1;
        $key = Uuid::uuid5(Uuid::NAMESPACE_DNS, "installment:{$installment->id}:attempt:{$attemptNumber}")->toString();

        try {
            $this->chargeInstallment->handle($installment, $method, $key);

            return true;
        } catch (Throwable $e) {
            Log::warning('Retentativa de pagamento falhou', [
                'installment_id' => $installment->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
