<?php

declare(strict_types=1);

namespace App\Domain\Admin\Actions;

use App\Domain\Auth\Enums\UserRole;
use App\Domain\Auth\Models\User;
use App\Domain\Merchants\Enums\MerchantStatus;
use App\Domain\Merchants\Enums\MerchantUserRole;
use App\Domain\Merchants\Models\Merchant;
use App\Domain\Merchants\Models\MerchantUser;
use Illuminate\Support\Facades\DB;

final readonly class CreateMerchant
{
    /**
     * @param  array{name: string, legal_name: string, email: string, tax_number: string, admin_name: string, admin_email: string, admin_password: string}  $data
     */
    public function handle(array $data): Merchant
    {
        return DB::transaction(function () use ($data): Merchant {
            $merchant = Merchant::query()->create([
                'name' => $data['name'],
                'legal_name' => $data['legal_name'],
                'email' => $data['email'],
                'tax_number' => $data['tax_number'],
                'status' => MerchantStatus::Active,
            ]);

            $user = User::query()->create([
                'name' => $data['admin_name'],
                'email' => $data['admin_email'],
                'password' => $data['admin_password'],
                'role' => UserRole::MerchantUser,
                'email_verified_at' => now(),
            ]);

            MerchantUser::query()->create([
                'merchant_id' => $merchant->id,
                'user_id' => $user->id,
                'role' => MerchantUserRole::Admin,
            ]);

            return $merchant;
        });
    }
}
