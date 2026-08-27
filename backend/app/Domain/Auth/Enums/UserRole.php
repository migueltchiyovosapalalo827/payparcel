<?php

declare(strict_types=1);

namespace App\Domain\Auth\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case MerchantUser = 'merchant_user';
    case Admin = 'admin';

    public function tokenAbility(): string
    {
        return 'role:'.$this->value;
    }
}
