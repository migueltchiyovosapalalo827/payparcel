<?php

declare(strict_types=1);

namespace App\Domain\Merchants\Enums;

enum MerchantStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Suspended = 'suspended';

    public function canSell(): bool
    {
        return $this === self::Active;
    }
}
