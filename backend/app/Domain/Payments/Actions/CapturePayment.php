<?php

declare(strict_types=1);

namespace App\Domain\Payments\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Installments\Enums\InstallmentPlanStatus;
use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Services\InstallmentStateMachine;
use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Services\OrderStateMachine;
use App\Domain\Payments\Enums\PaymentAttemptStatus;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Events\PaymentCaptured;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Services\PaymentStateMachine;
use Illuminate\Support\Facades\DB;

/**
 * Confirma a captura de um pagamento: payment → captured, prestação → paid,
 * e progressão da order/plano — tudo na mesma transação de BD (doc 05 §3).
 */
final readonly class CapturePayment
{
    public function __construct(
        private PaymentStateMachine $paymentStateMachine,
        private InstallmentStateMachine $installmentStateMachine,
        private OrderStateMachine $orderStateMachine,
        private RecordAuditLog $recordAuditLog,
    ) {}

    /**
     * @param  array<string, mixed>  $providerResponse
     */
    public function handle(Payment $payment, array $providerResponse = []): Payment
    {
        return DB::transaction(function () use ($payment, $providerResponse): Payment {
            $payment->attempts()->create([
                'attempt_number' => $payment->attempts()->count() + 1,
                'status' => PaymentAttemptStatus::Succeeded,
                'provider_response' => $providerResponse !== [] ? $providerResponse : null,
                'attempted_at' => now(),
            ]);

            if ($payment->status === PaymentStatus::Pending) {
                $this->paymentStateMachine->transition($payment, PaymentStatus::Authorized);
            }

            $this->paymentStateMachine->transition($payment, PaymentStatus::Captured);

            $this->settleInstallment($payment);

            PaymentCaptured::dispatch($payment);

            $this->recordAuditLog->handle(
                action: AuditAction::PaymentCaptured,
                actor: $payment->customer?->user,
                entity: $payment,
                newValues: ['amount' => $payment->amount, 'provider_reference' => $payment->provider_reference],
            );

            return $payment;
        });
    }

    private function settleInstallment(Payment $payment): void
    {
        $installment = $payment->installment;

        if ($installment === null) {
            return;
        }

        if ($installment->status !== InstallmentStatus::Processing) {
            $this->installmentStateMachine->transition($installment, InstallmentStatus::Processing);
        }

        $this->installmentStateMachine->transition($installment, InstallmentStatus::Paid);

        $plan = $installment->plan;
        $order = $plan?->order;

        if ($plan === null || $order === null) {
            return;
        }

        if ($order->status === OrderStatus::Approved) {
            $this->orderStateMachine->transition($order, OrderStatus::Active);
        }

        $allPaid = $plan->installments()
            ->where('status', '!=', InstallmentStatus::Paid)
            ->doesntExist();

        if ($allPaid) {
            $plan->status = InstallmentPlanStatus::Completed;
            $plan->save();

            if ($order->status === OrderStatus::Active) {
                $this->orderStateMachine->transition($order, OrderStatus::Completed);
            }
        }
    }
}
