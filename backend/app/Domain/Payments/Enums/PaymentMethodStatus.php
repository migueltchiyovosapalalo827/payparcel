<?php

declare(strict_types=1);

namespace App\Domain\Payments\Enums;

enum PaymentMethodStatus: string
{
    case Active = 'active';
    case Expired = 'expired';
    case Removed = 'removed';

    public function isUsable(): bool
    {
        return $this === self::Active;
    }
}
