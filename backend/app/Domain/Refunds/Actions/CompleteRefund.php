<?php

declare(strict_types=1);

namespace App\Domain\Refunds\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Ledger\Actions\RecordRefundInLedger;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Services\PaymentStateMachine;
use App\Domain\Refunds\Enums\RefundStatus;
use App\Domain\Refunds\Events\RefundCompleted;
use App\Domain\Refunds\Models\Refund;
use App\Domain\Refunds\Services\RefundStateMachine;
use Illuminate\Support\Facades\DB;

final readonly class CompleteRefund
{
    public function __construct(
        private RefundStateMachine $refundStateMachine,
        private PaymentStateMachine $paymentStateMachine,
        private RecordRefundInLedger $recordRefundInLedger,
        private RecordAuditLog $recordAuditLog,
    ) {}

    public function handle(Refund $refund): Refund
    {
        return DB::transaction(function () use ($refund): Refund {
            $this->refundStateMachine->transition($refund, RefundStatus::Completed);
            $this->recordRefundInLedger->handle($refund);

            $payment = $refund->payment;

            if ($payment !== null) {
                $completed = (int) $payment->refunds()
                    ->where('status', RefundStatus::Completed)
                    ->sum('amount');

                if ($completed >= $payment->amount && $payment->status === PaymentStatus::Captured) {
                    $this->paymentStateMachine->transition($payment, PaymentStatus::Refunded);
                }
            }

            $this->recordAuditLog->handle(
                action: AuditAction::RefundCompleted,
                actor: $refund->requester,
                entity: $refund,
                newValues: ['amount' => $refund->amount],
            );

            RefundCompleted::dispatch($refund);

            return $refund;
        });
    }
}
