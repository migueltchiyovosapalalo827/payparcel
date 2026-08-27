<?php

declare(strict_types=1);

namespace App\Domain\Refunds\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Refunds\Enums\RefundStatus;
use App\Domain\Refunds\Models\Refund;
use App\Domain\Refunds\Services\RefundStateMachine;

final readonly class FailRefund
{
    public function __construct(
        private RefundStateMachine $stateMachine,
        private RecordAuditLog $recordAuditLog,
    ) {}

    public function handle(Refund $refund, ?string $errorMessage = null): Refund
    {
        $this->stateMachine->transition($refund, RefundStatus::Failed);

        $this->recordAuditLog->handle(
            action: AuditAction::RefundFailed,
            actor: $refund->requester,
            entity: $refund,
            newValues: ['error' => $errorMessage],
        );

        return $refund;
    }
}
