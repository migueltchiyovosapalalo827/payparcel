<?php

declare(strict_types=1);

namespace App\Domain\Payments\Models;

use App\Domain\Payments\Enums\PaymentAttemptStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $payment_id
 * @property int $attempt_number
 * @property PaymentAttemptStatus $status
 * @property array<string, mixed>|null $provider_response
 * @property string|null $error_code
 * @property string|null $error_message
 * @property Carbon $attempted_at
 */
class PaymentAttempt extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'payment_id',
        'attempt_number',
        'status',
        'provider_response',
        'error_code',
        'error_message',
        'attempted_at',
    ];

    protected function casts(): array
    {
        return [
            'attempt_number' => 'integer',
            'status' => PaymentAttemptStatus::class,
            'provider_response' => 'array',
            'attempted_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Payment, $this> */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
