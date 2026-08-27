<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Installments\Enums\InstallmentPlanStatus;
use App\Domain\Installments\Models\InstallmentPlan;
use App\Domain\Orders\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InstallmentPlan>
 */
class InstallmentPlanFactory extends Factory
{
    protected $model = InstallmentPlan::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $total = 40000;
        $count = 4;

        return [
            'order_id' => Order::factory()->approved(),
            'number_of_installments' => $count,
            'installment_amount' => intdiv($total, $count),
            'interest_rate' => 0,
            'total_amount' => $total,
            'first_payment_at' => today(),
            'status' => InstallmentPlanStatus::Active,
        ];
    }
}
