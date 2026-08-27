<?php

declare(strict_types=1);

namespace App\Domain\Payments\Services;

use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Shared\Exceptions\InvalidStateTransitionException;

/**
 * Único ponto autorizado a alterar o estado de um Payment.
 */
final readonly class PaymentStateMachine
{
    public function transition(Payment $payment, PaymentStatus $target): Payment
    {
        if (! $payment->status->canTransitionTo($target)) {
            throw new InvalidStateTransitionException($payment->status->value, $target->value);
        }

        $payment->status = $target;

        if ($target === PaymentStatus::Captured) {
            $payment->paid_at = now();
        }

        $payment->save();

        return $payment;
    }
}
