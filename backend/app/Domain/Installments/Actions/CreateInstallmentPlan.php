<?php

declare(strict_types=1);

namespace App\Domain\Installments\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Installments\Enums\InstallmentPlanStatus;
use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Models\InstallmentPlan;
use App\Domain\Installments\Services\InstallmentCalculator;
use App\Domain\Installments\Services\InstallmentScheduler;
use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Shared\Exceptions\BusinessRuleException;
use App\Domain\Shared\ValueObjects\Money;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

final readonly class CreateInstallmentPlan
{
    public function __construct(
        private InstallmentCalculator $calculator,
        private InstallmentScheduler $scheduler,
        private RecordAuditLog $recordAuditLog,
    ) {}

    public function handle(Order $order, int $numberOfInstallments, ?CarbonImmutable $firstPaymentAt = null): InstallmentPlan
    {
        if ($order->status !== OrderStatus::Approved) {
            throw new BusinessRuleException('order_not_approved', 'Só é possível criar um plano para uma compra aprovada.', 409);
        }

        if ($order->installmentPlan()->exists()) {
            throw new BusinessRuleException('plan_already_exists', 'Esta compra já tem um plano de prestações.', 409);
        }

        $firstPaymentAt ??= CarbonImmutable::today();
        $total = Money::fromCents($order->total, $order->currency);

        try {
            $amounts = $this->calculator->split($total, $numberOfInstallments);
        } catch (InvalidArgumentException $e) {
            throw new BusinessRuleException('invalid_installment_plan', $e->getMessage());
        }

        $dates = $this->scheduler->schedule($firstPaymentAt, $numberOfInstallments);

        return DB::transaction(function () use ($order, $numberOfInstallments, $firstPaymentAt, $total, $amounts, $dates): InstallmentPlan {
            $plan = InstallmentPlan::create([
                'order_id' => $order->id,
                'number_of_installments' => $numberOfInstallments,
                'installment_amount' => intdiv($total->amount, $numberOfInstallments),
                'interest_rate' => 0,
                'total_amount' => $total->amount,
                'first_payment_at' => $firstPaymentAt->toDateString(),
                'status' => InstallmentPlanStatus::Active,
            ]);

            foreach ($amounts as $index => $amount) {
                $plan->installments()->create([
                    'number' => $index + 1,
                    'amount' => $amount->amount,
                    'due_date' => $dates[$index]->toDateString(),
                    'status' => InstallmentStatus::Pending,
                ]);
            }

            $this->recordAuditLog->handle(
                action: AuditAction::InstallmentPlanCreated,
                actor: $order->customer?->user,
                entity: $plan,
                newValues: [
                    'order_reference' => $order->reference,
                    'number_of_installments' => $numberOfInstallments,
                    'total_amount' => $total->amount,
                ],
            );

            return $plan;
        });
    }
}
