<?php

declare(strict_types=1);

namespace App\Domain\Refunds\Services;

use App\Domain\Refunds\Enums\RefundStatus;
use App\Domain\Refunds\Models\Refund;
use App\Domain\Shared\Exceptions\InvalidStateTransitionException;

final readonly class RefundStateMachine
{
    public function transition(Refund $refund, RefundStatus $target): Refund
    {
        if (! $refund->status->canTransitionTo($target)) {
            throw new InvalidStateTransitionException($refund->status->value, $target->value);
        }

        $refund->status = $target;

        if ($target === RefundStatus::Completed) {
            $refund->completed_at = now();
        }

        $refund->save();

        return $refund;
    }
}
