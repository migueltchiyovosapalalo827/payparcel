<?php

declare(strict_types=1);

namespace App\Domain\Admin\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Auth\Enums\UserStatus;
use App\Domain\Auth\Models\User;
use App\Domain\Customers\Enums\CustomerStatus;
use App\Domain\Customers\Models\Customer;
use Illuminate\Support\Facades\DB;

final readonly class UpdateCustomerStatus
{
    public function __construct(
        private RecordAuditLog $recordAuditLog,
    ) {}

    public function handle(Customer $customer, CustomerStatus $status, User $actor, ?string $ip, ?string $userAgent): Customer
    {
        $previous = $customer->status;

        return DB::transaction(function () use ($customer, $status, $actor, $ip, $userAgent, $previous): Customer {
            $customer->status = $status;
            $customer->save();

            $userStatus = match ($status) {
                CustomerStatus::Blocked => UserStatus::Blocked,
                CustomerStatus::Suspended => UserStatus::Suspended,
                default => UserStatus::Active,
            };

            $customer->user?->forceFill(['status' => $userStatus])->save();

            $this->recordAuditLog->handle(
                action: AuditAction::CustomerStatusChanged,
                actor: $actor,
                entity: $customer,
                oldValues: ['status' => $previous->value],
                newValues: ['status' => $status->value],
                ipAddress: $ip,
                userAgent: $userAgent,
            );

            return $customer->load('user');
        });
    }
}
