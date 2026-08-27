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
 * Cobra automaticamente as prestações que vencem hoje, com o cartão por
 * omissão do cliente. Chave de idempotência determinística por tentativa
 * (doc 05 §4.2): uuid5("installment:{id}:attempt:{n}").
 */
final readonly class ChargeDueInstallments
{
    public function __construct(
        private ChargeInstallment $chargeInstallment,
    ) {}

    /**
     * @return array{charged: int, skipped: int}
     */
    public function handle(): array
    {
        $charged = 0;
        $skipped = 0;

        $installments = Installment::query()
            ->where('status', InstallmentStatus::Pending)
            ->whereDate('due_date', today())
            ->with('plan.order')
            ->orderBy('id')
            ->get();

        foreach ($installments as $installment) {
            if ($this->charge($installment)) {
                $charged++;
            } else {
                $skipped++;
            }
        }

        return ['charged' => $charged, 'skipped' => $skipped];
    }

    private function charge(Installment $installment): bool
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

        $attemptNumber = $installment->payments()->count() + 1;
        $key = Uuid::uuid5(Uuid::NAMESPACE_DNS, "installment:{$installment->id}:attempt:{$attemptNumber}")->toString();

        try {
            $this->chargeInstallment->handle($installment, $method, $key);

            return true;
        } catch (Throwable $e) {
            Log::warning('Cobrança automática falhou', [
                'installment_id' => $installment->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
