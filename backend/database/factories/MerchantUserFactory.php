<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Auth\Models\User;
use App\Domain\Merchants\Enums\MerchantUserRole;
use App\Domain\Merchants\Models\Merchant;
use App\Domain\Merchants\Models\MerchantUser;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MerchantUser>
 */
class MerchantUserFactory extends Factory
{
    protected $model = MerchantUser::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'merchant_id' => Merchant::factory(),
            'user_id' => User::factory()->merchantUser(),
            'role' => MerchantUserRole::Operator,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => MerchantUserRole::Admin,
        ]);
    }

    public function manager(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => MerchantUserRole::Manager,
        ]);
    }
}
