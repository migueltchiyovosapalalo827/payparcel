<?php

declare(strict_types=1);

namespace App\Domain\Merchants\Models;

use App\Domain\Auth\Models\User;
use App\Domain\Merchants\Enums\MerchantUserRole;
use Database\Factories\MerchantUserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $merchant_id
 * @property int $user_id
 * @property MerchantUserRole $role
 */
class MerchantUser extends Model
{
    /** @use HasFactory<MerchantUserFactory> */
    use HasFactory;

    protected $fillable = [
        'merchant_id',
        'user_id',
        'role',
    ];

    protected function casts(): array
    {
        return [
            'role' => MerchantUserRole::class,
        ];
    }

    protected static function newFactory(): MerchantUserFactory
    {
        return MerchantUserFactory::new();
    }

    /** @return BelongsTo<Merchant, $this> */
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
