<?php

declare(strict_types=1);

namespace App\Domain\Installments\Models;

use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Shared\Concerns\HasUuid;
use Database\Factories\InstallmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $uuid
 * @property int $installment_plan_id
 * @property int $number
 * @property int $amount
 * @property Carbon $due_date
 * @property Carbon|null $paid_at
 * @property InstallmentStatus $status
 */
class Installment extends Model
{
    /** @use HasFactory<InstallmentFactory> */
    use HasFactory, HasUuid;

    protected $fillable = [
        'installment_plan_id',
        'number',
        'amount',
        'due_date',
        'paid_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'amount' => 'integer',
            'due_date' => 'date',
            'paid_at' => 'datetime',
            'status' => InstallmentStatus::class,
        ];
    }

    protected static function newFactory(): InstallmentFactory
    {
        return InstallmentFactory::new();
    }

    /** @return BelongsTo<InstallmentPlan, $this> */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(InstallmentPlan::class, 'installment_plan_id');
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
