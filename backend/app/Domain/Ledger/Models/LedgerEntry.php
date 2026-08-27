<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Models;

use App\Domain\Ledger\Concerns\Immutable;
use App\Domain\Ledger\Enums\EntryDirection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $ledger_transaction_id
 * @property int $account_id
 * @property EntryDirection $direction
 * @property int $amount
 * @property string $currency
 * @property Carbon $created_at
 */
class LedgerEntry extends Model
{
    use Immutable;

    public const UPDATED_AT = null;

    protected $fillable = [
        'ledger_transaction_id',
        'account_id',
        'direction',
        'amount',
        'currency',
    ];

    protected function casts(): array
    {
        return [
            'direction' => EntryDirection::class,
            'amount' => 'integer',
        ];
    }

    /** @return BelongsTo<LedgerTransaction, $this> */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(LedgerTransaction::class, 'ledger_transaction_id');
    }

    /** @return BelongsTo<Account, $this> */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
