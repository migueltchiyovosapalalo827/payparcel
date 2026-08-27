<?php

declare(strict_types=1);

namespace App\Domain\Auth\Enums;

enum UserStatus: string
{
    case Active = 'active';
    case Suspended = 'suspended';
    case Blocked = 'blocked';

    public function canAuthenticate(): bool
    {
        return $this === self::Active;
    }
}
