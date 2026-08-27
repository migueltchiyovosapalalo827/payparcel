<?php

declare(strict_types=1);

namespace App\Domain\Auth\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Auth\Models\User;
use Laravel\Sanctum\PersonalAccessToken;

final readonly class LogoutUser
{
    public function __construct(
        private RecordAuditLog $recordAuditLog,
    ) {}

    public function handle(
        User $user,
        ?string $ipAddress = null,
        ?string $userAgent = null,
    ): void {
        $token = $user->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        $this->recordAuditLog->handle(
            action: AuditAction::LoggedOut,
            actor: $user,
            entity: $user,
            ipAddress: $ipAddress,
            userAgent: $userAgent,
        );
    }
}
