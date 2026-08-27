<?php

declare(strict_types=1);

namespace App\Domain\Payments\Actions;

use App\Domain\Installments\Models\Installment;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\PaymentMethod;
use App\Domain\Payments\Providers\PaymentProviderInterface;
use App\Domain\Shared\Exceptions\BusinessRuleException;

final readonly class CreatePayment
{
    public function __construct(
        private PaymentProviderInterface $provider,
    ) {}

    /**
     * Cria um Payment pendente para uma prestação. Idempotente por
     * idempotency_key: repetição devolve o payment existente.
     */
    public function handle(Installment $installment, PaymentMethod $method, string $idempotencyKey): Payment
    {
        $existing = Payment::query()->where('idempotency_key', $idempotencyKey)->first();

        if ($existing !== null) {
            return $existing;
        }

        $order = $installment->plan?->order;

        if ($order === null) {
            throw new BusinessRuleException('installment_without_order', 'A prestação não tem compra associada.');
        }

        if ($method->customer_id !== $order->customer_id) {
            throw new BusinessRuleException('payment_method_not_available', 'O método de pagamento não pertence a este cliente.', 404);
        }

        if (! $method->status->isUsable()) {
            throw new BusinessRuleException('payment_method_not_available', 'O método de pagamento não está activo.');
        }

        return Payment::create([
            'customer_id' => $order->customer_id,
            'order_id' => $order->id,
            'installment_id' => $installment->id,
            'payment_method_id' => $method->id,
            'provider' => $this->provider->name(),
            'idempotency_key' => $idempotencyKey,
            'amount' => $installment->amount,
            'currency' => $order->currency,
            'status' => PaymentStatus::Pending,
        ]);
    }
}
