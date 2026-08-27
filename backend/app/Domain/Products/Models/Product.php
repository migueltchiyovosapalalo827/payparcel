<?php

declare(strict_types=1);

namespace App\Domain\Products\Models;

use App\Domain\Merchants\Models\Merchant;
use App\Domain\Products\Enums\ProductStatus;
use App\Domain\Shared\Concerns\HasUuid;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $uuid
 * @property int $merchant_id
 * @property string $name
 * @property string|null $description
 * @property int $price
 * @property string $currency
 * @property ProductStatus $status
 */
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, HasUuid, SoftDeletes;

    protected $fillable = [
        'merchant_id',
        'name',
        'description',
        'price',
        'currency',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'status' => ProductStatus::class,
        ];
    }

    protected static function newFactory(): ProductFactory
    {
        return ProductFactory::new();
    }

    /** @return BelongsTo<Merchant, $this> */
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }
}
