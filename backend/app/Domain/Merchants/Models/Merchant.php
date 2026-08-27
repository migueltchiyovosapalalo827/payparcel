<?php

declare(strict_types=1);

namespace App\Domain\Merchants\Models;

use App\Domain\Merchants\Enums\MerchantStatus;
use App\Domain\Products\Models\Product;
use App\Domain\Shared\Concerns\HasUuid;
use Database\Factories\MerchantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $uuid
 * @property string $name
 * @property string $legal_name
 * @property string $tax_number
 * @property string $email
 * @property string|null $phone
 * @property MerchantStatus $status
 * @property string $commission_rate
 */
class Merchant extends Model
{
    /** @use HasFactory<MerchantFactory> */
    use HasFactory, HasUuid, SoftDeletes;

    protected $fillable = [
        'name',
        'legal_name',
        'tax_number',
        'email',
        'phone',
        'status',
        'commission_rate',
    ];

    protected function casts(): array
    {
        return [
            'status' => MerchantStatus::class,
            'commission_rate' => 'decimal:4',
        ];
    }

    protected static function newFactory(): MerchantFactory
    {
        return MerchantFactory::new();
    }

    /** @return HasMany<MerchantUser, $this> */
    public function merchantUsers(): HasMany
    {
        return $this->hasMany(MerchantUser::class);
    }

    /** @return HasMany<Product, $this> */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
