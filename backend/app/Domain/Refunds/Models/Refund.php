<?php

declare(strict_types=1);

namespace App\Domain\Refunds\Models;

use App\Domain\Auth\Models\User;
use App\Domain\Payments\Models\Payment;
use App\Domain\Refunds\Enums\RefundStatus;
use App\Domain\Shared\Concerns\HasUuid;
use Database\Factories\RefundFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $uuid
 * @property int $payment_id
 * @property int $requested_by
 * @property string|null $provider_reference
 * @property string $idempotency_key
 * @property int $amount
 * @property string $currency
 * @property string|null $reason
 * @property RefundStatus $status
 * @property Carbon|null $completed_at
 */
class Refund extends Model
{
    /** @use HasFactory<RefundFactory> */
    use HasFactory, HasUuid;

    protected $fillable = [
        'payment_id',
        'requested_by',
        'provider_reference',
        'idempotency_key',
        'amount',
        'currency',
        'reason',
        'status',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'status' => RefundStatus::class,
            'completed_at' => 'datetime',
        ];
    }

    protected static function newFactory(): RefundFactory
    {
        return RefundFactory::new();
    }

    /** @return BelongsTo<Payment, $this> */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    /** @return BelongsTo<User, $this> */
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
}
