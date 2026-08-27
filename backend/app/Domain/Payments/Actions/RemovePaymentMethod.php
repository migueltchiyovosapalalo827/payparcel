<?php

declare(strict_types=1);

namespace App\Domain\Payments\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Payments\Enums\PaymentMethodStatus;
use App\Domain\Payments\Models\PaymentMethod;
use Illuminate\Support\Facades\DB;

final readonly class RemovePaymentMethod
{
    public function __construct(
        private RecordAuditLog $recordAuditLog,
    ) {}

    public function handle(PaymentMethod $method): void
    {
        DB::transaction(function () use ($method): void {
            $method->is_default = false;
            $method->status = PaymentMethodStatus::Removed;
            $method->save();

            $this->recordAuditLog->handle(
                action: AuditAction::PaymentMethodRemoved,
                actor: $method->customer?->user,
                entity: $method,
                oldValues: ['brand' => $method->brand, 'last_four' => $method->last_four],
            );
        });
    }
}
