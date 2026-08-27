<?php

declare(strict_types=1);

namespace App\Domain\Auth\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Auth\DTOs\LoginResult;
use App\Domain\Auth\Enums\UserRole;
use App\Domain\Auth\Exceptions\AccountNotActiveException;
use App\Domain\Auth\Exceptions\EmailNotVerifiedException;
use App\Domain\Auth\Exceptions\InvalidCredentialsException;
use App\Domain\Auth\Models\User;
use App\Domain\Auth\Services\TotpService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

final readonly class LoginUser
{
    public function __construct(
        private RecordAuditLog $recordAuditLog,
        private TotpService $totp,
    ) {}

    public function handle(
        string $email,
        string $password,
        ?string $ipAddress = null,
        ?string $userAgent = null,
    ): LoginResult {
        $user = User::query()->where('email', $email)->first();

        if ($user === null || ! Hash::check($password, $user->password)) {
            $this->recordAuditLog->handle(
                action: AuditAction::LoginFailed,
                actor: $user,
                entity: $user,
                newValues: ['email' => $email],
                ipAddress: $ipAddress,
                userAgent: $userAgent,
            );

            throw new InvalidCredentialsException;
        }

        if (! $user->hasVerifiedEmail()) {
            throw new EmailNotVerifiedException;
        }

        if (! $user->status->canAuthenticate()) {
            throw new AccountNotActiveException;
        }

        $requiresSetup = $user->role === UserRole::Admin && ! $user->two_factor_enabled;

        if ($requiresSetup || $user->two_factor_enabled) {
            return $this->challenge($user, $requiresSetup);
        }

        return LoginResult::authenticated($user, $this->issueToken($user, $ipAddress, $userAgent));
    }

    private function challenge(User $user, bool $setup): LoginResult
    {
        $challengeId = (string) Str::uuid();
        $secret = $setup ? $this->totp->generateSecret() : (string) $user->two_factor_secret;

        Cache::put('2fa_challenge:'.$challengeId, [
            'user_id' => $user->id,
            'setup' => $setup,
            'secret' => $secret,
        ], now()->addMinutes(5));

        return new LoginResult(
            user: $user,
            twoFactorRequired: ! $setup,
            twoFactorSetupRequired: $setup,
            challengeId: $challengeId,
            otpauthUri: $setup ? $this->totp->otpauthUri($secret, $user->email) : null,
        );
    }

    private function issueToken(User $user, ?string $ipAddress, ?string $userAgent): string
    {
        $token = $user->createToken('api', [$user->role->tokenAbility()])->plainTextToken;

        $this->recordAuditLog->handle(
            action: AuditAction::LoginSucceeded,
            actor: $user,
            entity: $user,
            ipAddress: $ipAddress,
            userAgent: $userAgent,
        );

        return $token;
    }
}
