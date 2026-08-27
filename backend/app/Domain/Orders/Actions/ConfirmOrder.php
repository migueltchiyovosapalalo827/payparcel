<?php

declare(strict_types=1);

namespace App\Domain\Orders\Actions;

use App\Domain\Installments\Actions\CreateInstallmentPlan;
use App\Domain\Orders\Models\Order;
use App\Domain\Payments\Actions\ChargeInstallment;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\PaymentMethod;
use App\Domain\Shared\Exceptions\BusinessRuleException;

/**
 * Confirma o checkout de uma order aprovada: cria o plano de prestações
 * escolhido e cobra a 1.ª prestação (entrada). Idempotente pela
 * Idempotency-Key do pagamento.
 */
final readonly class ConfirmOrder
{
    public function __construct(
        private CreateInstallmentPlan $createInstallmentPlan,
        private ChargeInstallment $chargeInstallment,
    ) {}

    public function handle(Order $order, int $numberOfInstallments, PaymentMethod $method, string $idempotencyKey): Payment
    {
        $existing = Payment::query()->where('idempotency_key', $idempotencyKey)->first();

        if ($existing !== null) {
            return $existing;
        }

        $plan = $order->installmentPlan ?? $this->createInstallmentPlan->handle($order, $numberOfInstallments);

        $firstInstallment = $plan->installments()->where('number', 1)->first();

        if ($firstInstallment === null) {
            throw new BusinessRuleException('plan_without_installments', 'O plano não tem prestações.', 500);
        }

        return $this->chargeInstallment->handle($firstInstallment, $method, $idempotencyKey);
    }
}
