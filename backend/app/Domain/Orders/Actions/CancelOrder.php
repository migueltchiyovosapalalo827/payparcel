<?php

declare(strict_types=1);

namespace App\Domain\Orders\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Auth\Models\User;
use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Orders\Services\OrderStateMachine;
use Illuminate\Support\Facades\DB;

final readonly class CancelOrder
{
    public function __construct(
        private OrderStateMachine $stateMachine,
        private RecordAuditLog $recordAuditLog,
    ) {}

    public function handle(Order $order, User $actor, ?string $ipAddress = null, ?string $userAgent = null): Order
    {
        return DB::transaction(function () use ($order, $actor, $ipAddress, $userAgent): Order {
            $previous = $order->status->value;

            $this->stateMachine->transition($order, OrderStatus::Cancelled);

            $this->recordAuditLog->handle(
                action: AuditAction::OrderCancelled,
                actor: $actor,
                entity: $order,
                oldValues: ['status' => $previous],
                newValues: ['status' => $order->status->value],
                ipAddress: $ipAddress,
                userAgent: $userAgent,
            );

            return $order;
        });
    }
}
