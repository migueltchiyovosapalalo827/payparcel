<?php

declare(strict_types=1);

namespace App\Domain\Auth\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Auth\Exceptions\InvalidVerificationCodeException;
use App\Domain\Auth\Models\User;
use App\Domain\Customers\Enums\CustomerStatus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

final readonly class VerifyEmail
{
    public function __construct(
        private RecordAuditLog $recordAuditLog,
    ) {}

    public function handle(
        string $email,
        string $code,
        ?string $ipAddress = null,
        ?string $userAgent = null,
    ): User {
        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            throw new InvalidVerificationCodeException;
        }

        if ($user->hasVerifiedEmail()) {
            return $user;
        }

        $cacheKey = SendEmailVerificationCode::cacheKey($user);
        $hashedCode = Cache::get($cacheKey);

        if (! is_string($hashedCode) || ! Hash::check($code, $hashedCode)) {
            throw new InvalidVerificationCodeException;
        }

        DB::transaction(function () use ($user, $ipAddress, $userAgent): void {
            $user->forceFill(['email_verified_at' => now()])->save();

            $customer = $user->customer;

            if ($customer !== null && $customer->status === CustomerStatus::PendingVerification) {
                $customer->update(['status' => CustomerStatus::Active]);
            }

            $this->recordAuditLog->handle(
                action: AuditAction::EmailVerified,
                actor: $user,
                entity: $user,
                ipAddress: $ipAddress,
                userAgent: $userAgent,
            );
        });

        Cache::forget($cacheKey);

        return $user;
    }
}
