<?php

declare(strict_types=1);

namespace App\Domain\Payments\Models;

use App\Domain\Customers\Models\Customer;
use App\Domain\Payments\Enums\PaymentMethodStatus;
use App\Domain\Shared\Concerns\HasUuid;
use Database\Factories\PaymentMethodFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Cartão tokenizado — nunca guarda PAN/CVV, apenas o token do provider.
 *
 * @property int $id
 * @property string $uuid
 * @property int $customer_id
 * @property string $provider
 * @property string $provider_token
 * @property string $brand
 * @property string $last_four
 * @property int $expiry_month
 * @property int $expiry_year
 * @property bool $is_default
 * @property PaymentMethodStatus $status
 */
class PaymentMethod extends Model
{
    /** @use HasFactory<PaymentMethodFactory> */
    use HasFactory, HasUuid;

    protected $fillable = [
        'customer_id',
        'provider',
        'provider_token',
        'brand',
        'last_four',
        'expiry_month',
        'expiry_year',
        'is_default',
        'status',
    ];

    protected $hidden = ['provider_token'];

    protected function casts(): array
    {
        return [
            'expiry_month' => 'integer',
            'expiry_year' => 'integer',
            'is_default' => 'boolean',
            'status' => PaymentMethodStatus::class,
        ];
    }

    protected static function newFactory(): PaymentMethodFactory
    {
        return PaymentMethodFactory::new();
    }

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
