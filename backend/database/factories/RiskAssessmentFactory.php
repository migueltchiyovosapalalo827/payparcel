<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Customers\Models\Customer;
use App\Domain\Orders\Models\Order;
use App\Domain\Risk\Enums\RiskDecision;
use App\Domain\Risk\Enums\RiskLevel;
use App\Domain\Risk\Models\RiskAssessment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RiskAssessment>
 */
class RiskAssessmentFactory extends Factory
{
    protected $model = RiskAssessment::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'customer_id' => Customer::factory(),
            'score' => 12,
            'level' => RiskLevel::Low,
            'decision' => RiskDecision::Approved,
            'factors' => [
                [
                    'code' => 'account_age',
                    'label' => 'Antiguidade da conta',
                    'weight' => 15,
                    'contribution' => 12,
                    'input' => 10,
                    'fraud_flag' => false,
                ],
            ],
        ];
    }
}
