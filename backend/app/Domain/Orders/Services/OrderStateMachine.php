<?php

declare(strict_types=1);

namespace App\Domain\Orders\Services;

use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Shared\Exceptions\InvalidStateTransitionException;

/**
 * Único ponto autorizado a alterar o estado de uma Order.
 */
final readonly class OrderStateMachine
{
    public function transition(Order $order, OrderStatus $target): Order
    {
        if (! $order->status->canTransitionTo($target)) {
            throw new InvalidStateTransitionException($order->status->value, $target->value);
        }

        $order->status = $target;

        if ($target === OrderStatus::Approved) {
            $order->approved_at = now();
        }

        $order->save();

        return $order;
    }
}
