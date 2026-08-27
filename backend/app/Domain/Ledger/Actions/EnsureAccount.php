<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Actions;

use App\Domain\Ledger\Enums\AccountOwnerType;
use App\Domain\Ledger\Enums\AccountType;
use App\Domain\Ledger\Models\Account;

final readonly class EnsureAccount
{
    public function handle(AccountOwnerType $ownerType, AccountType $type, ?int $ownerId = null, string $currency = 'EUR'): Account
    {
        $query = Account::query()
            ->where('owner_type', $ownerType)
            ->where('type', $type)
            ->where('currency', $currency);

        if ($ownerId === null) {
            $query->whereNull('owner_id');
        } else {
            $query->where('owner_id', $ownerId);
        }

        $existing = $query->first();

        if ($existing !== null) {
            return $existing;
        }

        return Account::create([
            'owner_type' => $ownerType,
            'owner_id' => $ownerId,
            'type' => $type,
            'currency' => $currency,
        ]);
    }
}
