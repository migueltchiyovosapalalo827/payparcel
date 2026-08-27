<?php

declare(strict_types=1);

namespace App\Domain\Customers\Models;

use App\Domain\Auth\Models\User;
use App\Domain\Customers\Enums\CustomerStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Shared\Concerns\HasUuid;
use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $uuid
 * @property int $user_id
 * @property string $full_name
 * @property string|null $tax_number
 * @property string|null $phone
 * @property Carbon|null $date_of_birth
 * @property CustomerStatus $status
 * @property Carbon|null $created_at
 */
class Customer extends Model
{
    /** @use HasFactory<CustomerFactory> */
    use HasFactory, HasUuid;

    protected $fillable = [
        'user_id',
        'full_name',
        'tax_number',
        'phone',
        'date_of_birth',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'status' => CustomerStatus::class,
        ];
    }

    protected static function newFactory(): CustomerFactory
    {
        return CustomerFactory::new();
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<Order, $this> */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
