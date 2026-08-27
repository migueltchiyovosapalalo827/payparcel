<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Customers\Models\Customer;
use App\Domain\Merchants\Models\Merchant;
use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(5000, 200000);

        return [
            'reference' => sprintf('ORD-%d-%05d', now()->year, fake()->unique()->numberBetween(1, 99999)),
            'customer_id' => Customer::factory(),
            'merchant_id' => Merchant::factory(),
            'subtotal' => $subtotal,
            'discount' => 0,
            'total' => $subtotal,
            'currency' => 'EUR',
            'status' => OrderStatus::Draft,
        ];
    }

    public function pendingApproval(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::PendingApproval,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Approved,
            'approved_at' => now(),
        ]);
    }
}
