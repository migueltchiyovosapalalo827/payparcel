<?php

declare(strict_types=1);

namespace App\Domain\Auth\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Auth\DTOs\AuthTokenResult;
use App\Domain\Auth\Exceptions\InvalidTotpException;
use App\Domain\Auth\Models\User;
use App\Domain\Auth\Services\TotpService;
use Illuminate\Support\Facades\Cache;

final readonly class CompleteTwoFactorChallenge
{
    public function __construct(
        private TotpService $totp,
        private RecordAuditLog $recordAuditLog,
    ) {}

    public function handle(string $challengeId, string $code, ?string $ipAddress, ?string $userAgent): AuthTokenResult
    {
        /** @var array{user_id: int, setup: bool, secret: string}|null $payload */
        $payload = Cache::pull('2fa_challenge:'.$challengeId);

        if ($payload === null) {
            throw new InvalidTotpException;
        }

        $user = User::query()->find($payload['user_id']);

        if ($user === null || ! $this->totp->verify($payload['secret'], $code)) {
            throw new InvalidTotpException;
        }

        if ($payload['setup']) {
            $user->two_factor_secret = $payload['secret'];
            $user->two_factor_enabled = true;
            $user->save();

            $this->recordAuditLog->handle(
                action: AuditAction::TwoFactorEnabled,
                actor: $user,
                entity: $user,
                ipAddress: $ipAddress,
                userAgent: $userAgent,
            );
        }

        $token = $user->createToken('api', [$user->role->tokenAbility()])->plainTextToken;

        $this->recordAuditLog->handle(
            action: AuditAction::LoginSucceeded,
            actor: $user,
            entity: $user,
            ipAddress: $ipAddress,
            userAgent: $userAgent,
        );

        return new AuthTokenResult($user, $token);
    }
}
