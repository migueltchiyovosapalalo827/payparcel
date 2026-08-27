<?php

declare(strict_types=1);

namespace App\Domain\Installments\Models;

use App\Domain\Installments\Enums\InstallmentPlanStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Shared\Concerns\HasUuid;
use Database\Factories\InstallmentPlanFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $uuid
 * @property int $order_id
 * @property int $number_of_installments
 * @property int $installment_amount
 * @property string $interest_rate
 * @property int $total_amount
 * @property Carbon $first_payment_at
 * @property InstallmentPlanStatus $status
 * @property-read Collection<int, Installment> $installments
 */
class InstallmentPlan extends Model
{
    /** @use HasFactory<InstallmentPlanFactory> */
    use HasFactory, HasUuid;

    protected $fillable = [
        'order_id',
        'number_of_installments',
        'installment_amount',
        'interest_rate',
        'total_amount',
        'first_payment_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'number_of_installments' => 'integer',
            'installment_amount' => 'integer',
            'total_amount' => 'integer',
            'first_payment_at' => 'date',
            'status' => InstallmentPlanStatus::class,
        ];
    }

    protected static function newFactory(): InstallmentPlanFactory
    {
        return InstallmentPlanFactory::new();
    }

    /** @return BelongsTo<Order, $this> */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** @return HasMany<Installment, $this> */
    public function installments(): HasMany
    {
        return $this->hasMany(Installment::class);
    }
}
