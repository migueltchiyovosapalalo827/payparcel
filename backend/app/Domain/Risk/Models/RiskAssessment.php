<?php

declare(strict_types=1);

namespace App\Domain\Risk\Models;

use App\Domain\Customers\Models\Customer;
use App\Domain\Orders\Models\Order;
use App\Domain\Risk\Enums\RiskDecision;
use App\Domain\Risk\Enums\RiskLevel;
use App\Domain\Shared\Concerns\HasUuid;
use Database\Factories\RiskAssessmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $uuid
 * @property int $order_id
 * @property int $customer_id
 * @property int $score
 * @property RiskLevel $level
 * @property RiskDecision $decision
 * @property array<int, array<string, mixed>> $factors
 * @property Carbon $created_at
 */
class RiskAssessment extends Model
{
    /** @use HasFactory<RiskAssessmentFactory> */
    use HasFactory, HasUuid;

    public const UPDATED_AT = null;

    protected $fillable = [
        'order_id',
        'customer_id',
        'score',
        'level',
        'decision',
        'factors',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'level' => RiskLevel::class,
            'decision' => RiskDecision::class,
            'factors' => 'array',
            'created_at' => 'datetime',
        ];
    }

    protected static function newFactory(): RiskAssessmentFactory
    {
        return RiskAssessmentFactory::new();
    }

    /** @return BelongsTo<Order, $this> */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
