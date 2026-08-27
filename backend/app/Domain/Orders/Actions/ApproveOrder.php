<?php

declare(strict_types=1);

namespace App\Domain\Orders\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Auth\Models\User;
use App\Domain\Ledger\Actions\RecordSaleInLedger;
use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Orders\Services\OrderStateMachine;
use Illuminate\Support\Facades\DB;

final readonly class ApproveOrder
{
    public function __construct(
        private OrderStateMachine $stateMachine,
        private RecordAuditLog $recordAuditLog,
        private RecordSaleInLedger $recordSaleInLedger,
    ) {}

    public function handle(Order $order, User $actor, ?string $ipAddress = null, ?string $userAgent = null): Order
    {
        return DB::transaction(function () use ($order, $actor, $ipAddress, $userAgent): Order {
            $previous = $order->status->value;

            $this->stateMachine->transition($order, OrderStatus::Approved);
            $this->recordSaleInLedger->handle($order);

            $this->recordAuditLog->handle(
                action: AuditAction::OrderApproved,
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
