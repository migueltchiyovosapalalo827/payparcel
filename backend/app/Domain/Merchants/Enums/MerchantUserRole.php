<?php

declare(strict_types=1);

namespace App\Domain\Merchants\Enums;

enum MerchantUserRole: string
{
    case Admin = 'admin';
    case Manager = 'manager';
    case Operator = 'operator';
}
