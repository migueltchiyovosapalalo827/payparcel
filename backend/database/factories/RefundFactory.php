<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Auth\Models\User;
use App\Domain\Payments\Models\Payment;
use App\Domain\Refunds\Enums\RefundStatus;
use App\Domain\Refunds\Models\Refund;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Refund>
 */
class RefundFactory extends Factory
{
    protected $model = Refund::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'payment_id' => Payment::factory()->captured(),
            'requested_by' => User::factory()->admin(),
            'idempotency_key' => Str::uuid()->toString(),
            'amount' => 1000,
            'currency' => 'EUR',
            'status' => RefundStatus::Processing,
        ];
    }
}
