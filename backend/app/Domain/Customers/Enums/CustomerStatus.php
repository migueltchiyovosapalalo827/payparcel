<?php

declare(strict_types=1);

namespace App\Domain\Customers\Enums;

enum CustomerStatus: string
{
    case PendingVerification = 'pending_verification';
    case Active = 'active';
    case Suspended = 'suspended';
    case Blocked = 'blocked';

    public function canCreateOrders(): bool
    {
        return $this === self::Active;
    }
}
