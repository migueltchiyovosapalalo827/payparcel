<?php

declare(strict_types=1);

namespace App\Domain\Payments\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Services\InstallmentStateMachine;
use App\Domain\Payments\Enums\PaymentAttemptStatus;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Events\PaymentFailed;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Services\PaymentStateMachine;
use Illuminate\Support\Facades\DB;

/**
 * Regista a falha de um pagamento: attempt falhado, payment → failed
 * (ou authorized → cancelled) e prestação de volta a pending.
 */
final readonly class FailPayment
{
    public function __construct(
        private PaymentStateMachine $paymentStateMachine,
        private InstallmentStateMachine $installmentStateMachine,
        private RecordAuditLog $recordAuditLog,
    ) {}

    /**
     * @param  array<string, mixed>  $providerResponse
     */
    public function handle(Payment $payment, ?string $errorCode, ?string $errorMessage, array $providerResponse = []): Payment
    {
        return DB::transaction(function () use ($payment, $errorCode, $errorMessage, $providerResponse): Payment {
            $payment->attempts()->create([
                'attempt_number' => $payment->attempts()->count() + 1,
                'status' => PaymentAttemptStatus::Failed,
                'provider_response' => $providerResponse !== [] ? $providerResponse : null,
                'error_code' => $errorCode,
                'error_message' => $errorMessage,
                'attempted_at' => now(),
            ]);

            $payment->failure_reason = $errorMessage ?? $errorCode;

            $this->paymentStateMachine->transition(
                $payment,
                $payment->status === PaymentStatus::Authorized ? PaymentStatus::Cancelled : PaymentStatus::Failed,
            );

            $installment = $payment->installment;

            if ($installment !== null && $installment->status === InstallmentStatus::Processing) {
                $this->installmentStateMachine->transition($installment, InstallmentStatus::Pending);
            }

            $this->recordAuditLog->handle(
                action: AuditAction::PaymentFailed,
                actor: $payment->customer?->user,
                entity: $payment,
                newValues: ['error_code' => $errorCode, 'error_message' => $errorMessage],
            );

            PaymentFailed::dispatch($payment);

            return $payment;
        });
    }
}
