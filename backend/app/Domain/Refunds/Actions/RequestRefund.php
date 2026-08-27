<?php

declare(strict_types=1);

namespace App\Domain\Refunds\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Auth\Models\User;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Providers\PaymentProviderInterface;
use App\Domain\Refunds\Enums\RefundStatus;
use App\Domain\Refunds\Models\Refund;
use App\Domain\Refunds\Services\RefundStateMachine;
use App\Domain\Shared\Exceptions\BusinessRuleException;
use App\Domain\Shared\ValueObjects\Money;
use Illuminate\Support\Facades\DB;

final readonly class RequestRefund
{
    public function __construct(
        private PaymentProviderInterface $provider,
        private RefundStateMachine $stateMachine,
        private RecordAuditLog $recordAuditLog,
    ) {}

    public function handle(Payment $payment, User $actor, int $amount, string $idempotencyKey, ?string $reason = null): Refund
    {
        $existing = Refund::query()->where('idempotency_key', $idempotencyKey)->first();

        if ($existing !== null) {
            return $existing;
        }

        if ($payment->status !== PaymentStatus::Captured) {
            throw new BusinessRuleException('payment_not_refundable', 'Só é possível reembolsar um pagamento capturado.', 409);
        }

        if ($amount > $this->refundableRemaining($payment)) {
            throw new BusinessRuleException('refund_exceeds_captured', 'O reembolso excede o valor capturado ainda disponível.');
        }

        if ($payment->provider_reference === null) {
            throw new BusinessRuleException('payment_not_refundable', 'O pagamento não tem referência no provider.', 409);
        }

        return DB::transaction(function () use ($payment, $actor, $amount, $idempotencyKey, $reason): Refund {
            $refund = Refund::create([
                'payment_id' => $payment->id,
                'requested_by' => $actor->id,
                'idempotency_key' => $idempotencyKey,
                'amount' => $amount,
                'currency' => $payment->currency,
                'reason' => $reason,
                'status' => RefundStatus::Pending,
            ]);

            $result = $this->provider->refund(
                $payment->provider_reference ?? '',
                Money::fromCents($amount, $payment->currency),
            );

            $refund->provider_reference = $result->providerReference;
            $refund->save();

            if (! $result->succeeded) {
                $this->stateMachine->transition($refund, RefundStatus::Failed);

                return $refund;
            }

            $this->stateMachine->transition($refund, RefundStatus::Processing);

            $this->recordAuditLog->handle(
                action: AuditAction::RefundRequested,
                actor: $actor,
                entity: $refund,
                newValues: [
                    'payment_uuid' => $payment->uuid,
                    'amount' => $amount,
                    'reason' => $reason,
                ],
            );

            return $refund;
        });
    }

    private function refundableRemaining(Payment $payment): int
    {
        $already = (int) $payment->refunds()
            ->whereIn('status', [RefundStatus::Completed, RefundStatus::Processing, RefundStatus::Pending])
            ->sum('amount');

        return $payment->amount - $already;
    }
}
