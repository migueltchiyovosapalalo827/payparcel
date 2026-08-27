<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Models;

use App\Domain\Ledger\Concerns\Immutable;
use App\Domain\Ledger\Enums\LedgerTransactionType;
use App\Domain\Shared\Concerns\HasUuid;
use Database\Factories\LedgerTransactionFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $uuid
 * @property LedgerTransactionType $type
 * @property string $reference_type
 * @property int $reference_id
 * @property string|null $description
 * @property Carbon $created_at
 * @property-read Collection<int, LedgerEntry> $entries
 */
class LedgerTransaction extends Model
{
    /** @use HasFactory<LedgerTransactionFactory> */
    use HasFactory, HasUuid, Immutable;

    public const UPDATED_AT = null;

    protected $fillable = [
        'type',
        'reference_type',
        'reference_id',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'type' => LedgerTransactionType::class,
            'reference_id' => 'integer',
        ];
    }

    protected static function newFactory(): LedgerTransactionFactory
    {
        return LedgerTransactionFactory::new();
    }

    /** @return HasMany<LedgerEntry, $this> */
    public function entries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class);
    }
}
