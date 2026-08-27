<?php

declare(strict_types=1);

namespace App\Domain\Auth\DTOs;

use App\Domain\Auth\Models\User;

final readonly class LoginResult
{
    public function __construct(
        public User $user,
        public ?string $token = null,
        public bool $twoFactorRequired = false,
        public bool $twoFactorSetupRequired = false,
        public ?string $challengeId = null,
        public ?string $otpauthUri = null,
    ) {}

    public static function authenticated(User $user, string $token): self
    {
        return new self(user: $user, token: $token);
    }
}
