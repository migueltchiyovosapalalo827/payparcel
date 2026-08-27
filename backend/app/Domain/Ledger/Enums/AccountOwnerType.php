<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Enums;

enum AccountOwnerType: string
{
    case Customer = 'customer';
    case Merchant = 'merchant';
    case Platform = 'platform';
}
