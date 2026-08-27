<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Customers\Models\Customer;
use App\Domain\Payments\Enums\PaymentMethodStatus;
use App\Domain\Payments\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentMethod>
 */
class PaymentMethodFactory extends Factory
{
    protected $model = PaymentMethod::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'provider' => 'fake',
            'provider_token' => 'tok_fake_'.fake()->unique()->regexify('[a-z0-9]{16}').'4242',
            'brand' => 'visa',
            'last_four' => '4242',
            'expiry_month' => 12,
            'expiry_year' => (int) now()->addYears(3)->format('Y'),
            'is_default' => true,
            'status' => PaymentMethodStatus::Active,
        ];
    }

    public function card(string $lastFour): static
    {
        return $this->state(fn (array $attributes) => [
            'provider_token' => 'tok_fake_'.fake()->unique()->regexify('[a-z0-9]{16}').$lastFour,
            'last_four' => $lastFour,
        ]);
    }

    public function notDefault(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_default' => false,
        ]);
    }
}
