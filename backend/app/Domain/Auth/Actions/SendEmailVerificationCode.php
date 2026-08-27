<?php

declare(strict_types=1);

namespace App\Domain\Auth\Actions;

use App\Domain\Auth\Models\User;
use App\Domain\Auth\Notifications\EmailVerificationCodeNotification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

final readonly class SendEmailVerificationCode
{
    private const int TTL_MINUTES = 30;

    public function handle(User $user): void
    {
        $code = (string) random_int(100000, 999999);

        Cache::put(
            self::cacheKey($user),
            Hash::make($code),
            now()->addMinutes(self::TTL_MINUTES),
        );

        $user->notify(new EmailVerificationCodeNotification($code));
    }

    public static function cacheKey(User $user): string
    {
        return "email_verification:{$user->id}";
    }
}
