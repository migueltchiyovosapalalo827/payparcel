<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Enums;

enum AccountType: string
{
    case Receivable = 'receivable';
    case Payable = 'payable';
    case Revenue = 'revenue';
    case Clearing = 'clearing';
}
