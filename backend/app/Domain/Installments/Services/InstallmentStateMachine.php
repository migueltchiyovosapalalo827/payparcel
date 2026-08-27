<?php

declare(strict_types=1);

namespace App\Domain\Installments\Services;

use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Models\Installment;
use App\Domain\Shared\Exceptions\InvalidStateTransitionException;

/**
 * Único ponto autorizado a alterar o estado de uma Installment.
 */
final readonly class InstallmentStateMachine
{
    public function transition(Installment $installment, InstallmentStatus $target): Installment
    {
        if (! $installment->status->canTransitionTo($target)) {
            throw new InvalidStateTransitionException($installment->status->value, $target->value);
        }

        $installment->status = $target;

        if ($target === InstallmentStatus::Paid) {
            $installment->paid_at = now();
        }

        $installment->save();

        return $installment;
    }
}
