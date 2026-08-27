<?php

declare(strict_types=1);

namespace App\Domain\Payments\Actions;

use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Models\Installment;
use App\Domain\Installments\Services\InstallmentStateMachine;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\PaymentMethod;
use App\Domain\Payments\Providers\AuthorizePaymentData;
use App\Domain\Payments\Providers\PaymentProviderInterface;
use App\Domain\Payments\Providers\ProviderPaymentResult;
use App\Domain\Payments\Providers\ProviderPaymentStatus;
use App\Domain\Payments\Services\PaymentStateMachine;
use App\Domain\Shared\ValueObjects\Money;

/**
 * Orquestra a cobrança de uma prestação: cria o payment (idempotente),
 * chama o provider e aplica o resultado (captured / failed / pending-webhook).
 */
final readonly class ChargeInstallment
{
    public function __construct(
        private PaymentProviderInterface $provider,
        private CreatePayment $createPayment,
        private CapturePayment $capturePayment,
        private FailPayment $failPayment,
        private InstallmentStateMachine $installmentStateMachine,
        private PaymentStateMachine $paymentStateMachine,
    ) {}

    public function handle(Installment $installment, PaymentMethod $method, string $idempotencyKey): Payment
    {
        $existing = Payment::query()->where('idempotency_key', $idempotencyKey)->first();

        if ($existing !== null) {
            return $existing; // replay da mesma Idempotency-Key: sem nova cobrança
        }

        $payment = $this->createPayment->handle($installment, $method, $idempotencyKey);

        // Lança 409 se a prestação não for cobrável (paid/cancelled/processing).
        $this->installmentStateMachine->transition($installment, InstallmentStatus::Processing);

        $amount = Money::fromCents($payment->amount, $payment->currency);

        $result = $this->provider->authorize(new AuthorizePaymentData(
            providerToken: $method->provider_token,
            amount: $amount,
            reference: $payment->uuid,
        ));

        if ($result->providerReference !== null) {
            $payment->provider_reference = $result->providerReference;
            $payment->save();
        }

        if ($result->status === ProviderPaymentStatus::Authorized) {
            // Autorizado de forma síncrona: tentar capturar já.
            $this->paymentStateMachine->transition($payment, PaymentStatus::Authorized);

            $result = $this->provider->capture($result->providerReference ?? '', $amount);
        }

        return $this->applyResult($payment, $result);
    }

    private function applyResult(Payment $payment, ProviderPaymentResult $result): Payment
    {
        return match ($result->status) {
            ProviderPaymentStatus::Captured => $this->capturePayment->handle($payment, $result->raw),
            ProviderPaymentStatus::Failed => $this->failPayment->handle($payment, $result->errorCode, $result->errorMessage, $result->raw),
            // Pending: o desfecho chega por webhook; prestação fica processing.
            ProviderPaymentStatus::Pending, ProviderPaymentStatus::Authorized => $payment,
        };
    }
}
