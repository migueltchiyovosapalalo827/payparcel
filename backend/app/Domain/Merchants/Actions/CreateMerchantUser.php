<?php

declare(strict_types=1);

namespace App\Domain\Merchants\Actions;

use App\Domain\Auth\Enums\UserRole;
use App\Domain\Auth\Models\User;
use App\Domain\Merchants\Enums\MerchantUserRole;
use App\Domain\Merchants\Models\Merchant;
use App\Domain\Merchants\Models\MerchantUser;
use Illuminate\Support\Facades\DB;

final readonly class CreateMerchantUser
{
    public function handle(
        Merchant $merchant,
        string $name,
        string $email,
        string $password,
        MerchantUserRole $role,
    ): MerchantUser {
        return DB::transaction(function () use ($merchant, $name, $email, $password, $role): MerchantUser {
            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => UserRole::MerchantUser,
                'email_verified_at' => now(),
            ]);

            return MerchantUser::query()->create([
                'merchant_id' => $merchant->id,
                'user_id' => $user->id,
                'role' => $role,
            ]);
        });
    }
}
