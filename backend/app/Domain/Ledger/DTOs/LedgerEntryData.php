<?php

declare(strict_types=1);

namespace App\Domain\Ledger\DTOs;

use App\Domain\Ledger\Enums\EntryDirection;
use App\Domain\Ledger\Models\Account;

final readonly class LedgerEntryData
{
    public function __construct(
        public Account $account,
        public EntryDirection $direction,
        public int $amount,
        public string $currency = 'EUR',
    ) {}
}
