<?php

declare(strict_types=1);

namespace App\Domain\Admin\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Auth\Models\User;
use App\Domain\Merchants\Enums\MerchantStatus;
use App\Domain\Merchants\Models\Merchant;

final readonly class UpdateMerchant
{
    public function __construct(
        private RecordAuditLog $recordAuditLog,
    ) {}

    /**
     * @param  array{name?: string, status?: MerchantStatus, legal_name?: string}  $data
     */
    public function handle(Merchant $merchant, array $data, User $actor, ?string $ip, ?string $userAgent): Merchant
    {
        $old = ['name' => $merchant->name, 'status' => $merchant->status->value];

        if (isset($data['name'])) {
            $merchant->name = $data['name'];
        }
        if (isset($data['legal_name'])) {
            $merchant->legal_name = $data['legal_name'];
        }
        if (isset($data['status'])) {
            $merchant->status = $data['status'];
        }

        $merchant->save();

        $this->recordAuditLog->handle(
            action: AuditAction::MerchantStatusChanged,
            actor: $actor,
            entity: $merchant,
            oldValues: $old,
            newValues: ['name' => $merchant->name, 'status' => $merchant->status->value],
            ipAddress: $ip,
            userAgent: $userAgent,
        );

        return $merchant;
    }
}
