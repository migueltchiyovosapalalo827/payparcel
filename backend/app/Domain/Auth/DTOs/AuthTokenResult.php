<?php

declare(strict_types=1);

namespace App\Domain\Auth\DTOs;

use App\Domain\Auth\Models\User;

final readonly class AuthTokenResult
{
    public function __construct(
        public User $user,
        public string $token,
    ) {}
}
