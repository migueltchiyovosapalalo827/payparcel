<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Customers\Models\Customer;
use App\Domain\Orders\Models\Order;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'order_id' => Order::factory(),
            'installment_id' => null,
            'payment_method_id' => PaymentMethod::factory(),
            'provider' => 'fake',
            'provider_reference' => 'pay_fake_4242_'.Str::uuid()->toString(),
            'idempotency_key' => Str::uuid()->toString(),
            'amount' => 10000,
            'currency' => 'EUR',
            'status' => PaymentStatus::Pending,
        ];
    }

    public function captured(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PaymentStatus::Captured,
            'paid_at' => now(),
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PaymentStatus::Failed,
            'failure_reason' => 'insufficient_funds',
        ]);
    }
}
