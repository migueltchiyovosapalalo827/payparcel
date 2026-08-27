<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Ledger\Enums\LedgerTransactionType;
use App\Domain\Ledger\Models\LedgerTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LedgerTransaction>
 */
class LedgerTransactionFactory extends Factory
{
    protected $model = LedgerTransaction::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'type' => LedgerTransactionType::Adjustment,
            'reference_type' => 'test',
            'reference_id' => fake()->unique()->numberBetween(1, 1_000_000),
            'description' => 'factory',
        ];
    }
}
