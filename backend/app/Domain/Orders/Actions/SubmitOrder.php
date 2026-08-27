<?php

declare(strict_types=1);

namespace App\Domain\Orders\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Auth\Models\User;
use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Orders\Services\OrderStateMachine;
use App\Domain\Risk\Actions\AssessOrderRisk;
use App\Domain\Risk\Enums\RiskDecision;
use Illuminate\Support\Facades\DB;

final readonly class SubmitOrder
{
    public function __construct(
        private OrderStateMachine $stateMachine,
        private RecordAuditLog $recordAuditLog,
        private AssessOrderRisk $assessOrderRisk,
        private ApproveOrder $approveOrder,
        private DeclineOrder $declineOrder,
    ) {}

    public function handle(Order $order, User $actor, ?string $ipAddress = null, ?string $userAgent = null): Order
    {
        return DB::transaction(function () use ($order, $actor, $ipAddress, $userAgent): Order {
            $previous = $order->status->value;

            $this->stateMachine->transition($order, OrderStatus::PendingApproval);

            $this->recordAuditLog->handle(
                action: AuditAction::OrderSubmitted,
                actor: $actor,
                entity: $order,
                oldValues: ['status' => $previous],
                newValues: ['status' => $order->status->value],
                ipAddress: $ipAddress,
                userAgent: $userAgent,
            );

            $assessment = $this->assessOrderRisk->handle($order);

            $this->recordAuditLog->handle(
                action: AuditAction::RiskAssessed,
                actor: $actor,
                entity: $assessment,
                oldValues: [],
                newValues: [
                    'order_uuid' => $order->uuid,
                    'score' => $assessment->score,
                    'level' => $assessment->level->value,
                    'decision' => $assessment->decision->value,
                    'simulation' => true,
                ],
                ipAddress: $ipAddress,
                userAgent: $userAgent,
            );

            $decision = $assessment->decision;
            if (config('payparcel.auto_approve_orders') === true) {
                $decision = RiskDecision::Approved;
            }

            return match ($decision) {
                RiskDecision::Approved => $this->approveOrder->handle($order, $actor, $ipAddress, $userAgent),
                RiskDecision::Declined => $this->declineOrder->handle($order, $actor, $ipAddress, $userAgent),
                RiskDecision::ManualReview => $order,
            };
        });
    }
}
