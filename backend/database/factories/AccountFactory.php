<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Ledger\Enums\AccountOwnerType;
use App\Domain\Ledger\Enums\AccountType;
use App\Domain\Ledger\Models\Account;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Account>
 */
class AccountFactory extends Factory
{
    protected $model = Account::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'owner_type' => AccountOwnerType::Customer,
            'owner_id' => fake()->unique()->numberBetween(1, 1_000_000),
            'type' => AccountType::Receivable,
            'currency' => 'EUR',
        ];
    }

    public function platformClearing(): static
    {
        return $this->state(fn (array $attributes) => [
            'owner_type' => AccountOwnerType::Platform,
            'owner_id' => null,
            'type' => AccountType::Clearing,
        ]);
    }
}
