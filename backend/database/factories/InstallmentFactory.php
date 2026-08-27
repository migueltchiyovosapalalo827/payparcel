<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Models\Installment;
use App\Domain\Installments\Models\InstallmentPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Installment>
 */
class InstallmentFactory extends Factory
{
    protected $model = Installment::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'installment_plan_id' => InstallmentPlan::factory(),
            'number' => 1,
            'amount' => 10000,
            'due_date' => today()->addMonth(),
            'paid_at' => null,
            'status' => InstallmentStatus::Pending,
        ];
    }

    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'due_date' => today()->subDays(5),
            'status' => InstallmentStatus::Overdue,
        ]);
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'paid_at' => now(),
            'status' => InstallmentStatus::Paid,
        ]);
    }
}
