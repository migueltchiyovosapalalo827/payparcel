<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Orders\Models\Order;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\PaymentMethod;
use Illuminate\Support\Str;

it('confirms an approved order, creates the plan and charges the first installment', function () {
    $customer = Customer::factory()->create();
    $order = Order::factory()->approved()->for($customer, 'customer')->create([
        'subtotal' => 60000,
        'discount' => 0,
        'total' => 60000,
    ]);
    $method = PaymentMethod::factory()->for($customer, 'customer')->card('4242')->create();
    $key = Str::uuid()->toString();

    $this->withToken(tokenFor($customer->user))
        ->withHeader('Idempotency-Key', $key)
        ->postJson("/api/v1/checkout/orders/{$order->uuid}/confirm", [
            'number_of_installments' => 3,
            'payment_method_uuid' => $method->uuid,
        ])
        ->assertCreated()
        ->assertJsonPath('data.status', 'captured');

    $order->refresh();
    expect($order->status->value)->toBe('active')
        ->and($order->installmentPlan?->number_of_installments)->toBe(3)
        ->and($order->installmentPlan?->installments->firstWhere('number', 1)?->status->value)->toBe('paid');
});

it('does not duplicate the payment when confirm is replayed with the same key', function () {
    $customer = Customer::factory()->create();
    $order = Order::factory()->approved()->for($customer, 'customer')->create([
        'subtotal' => 30000,
        'discount' => 0,
        'total' => 30000,
    ]);
    $method = PaymentMethod::factory()->for($customer, 'customer')->card('4242')->create();
    $key = Str::uuid()->toString();
    $payload = [
        'number_of_installments' => 3,
        'payment_method_uuid' => $method->uuid,
    ];

    $first = $this->withToken(tokenFor($customer->user))
        ->withHeader('Idempotency-Key', $key)
        ->postJson("/api/v1/checkout/orders/{$order->uuid}/confirm", $payload);

    $second = $this->withToken(tokenFor($customer->user))
        ->withHeader('Idempotency-Key', $key)
        ->postJson("/api/v1/checkout/orders/{$order->uuid}/confirm", $payload);

    $first->assertCreated();
    $second->assertOk()->assertJsonPath('data.uuid', $first->json('data.uuid'));
    expect(Payment::query()->count())->toBe(1);
});
