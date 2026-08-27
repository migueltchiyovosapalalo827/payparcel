<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Orders\Models\Order;
use App\Domain\Products\Models\Product;

it('returns dashboard totals and next payment', function () {
    $customer = Customer::factory()->create();
    $order = approvedOrderWithPlan($customer, 40000);
    $installment = $order->installmentPlan?->installments->firstWhere('number', 1);

    $this->withToken(tokenFor($customer->user))
        ->getJson('/api/v1/customer/dashboard')
        ->assertOk()
        ->assertJsonPath('data.active_plans', 1)
        ->assertJsonPath('data.totals.remaining', 40000)
        ->assertJsonPath('data.next_payment.uuid', $installment?->uuid);
});

it('shows and updates the customer profile', function () {
    $customer = Customer::factory()->create(['full_name' => 'Nome Antigo']);

    $this->withToken(tokenFor($customer->user))
        ->getJson('/api/v1/customer/profile')
        ->assertOk()
        ->assertJsonPath('data.full_name', 'Nome Antigo');

    $this->withToken(tokenFor($customer->user))
        ->putJson('/api/v1/customer/profile', [
            'full_name' => 'Nome Novo',
            'phone' => '+351910000000',
        ])
        ->assertOk()
        ->assertJsonPath('data.full_name', 'Nome Novo')
        ->assertJsonPath('data.phone', '+351910000000');
});

it('lists the checkout catalog with merchant uuid', function () {
    $product = Product::factory()->create();

    $this->withToken(tokenFor(Customer::factory()->create()->user))
        ->getJson('/api/v1/checkout/catalog')
        ->assertOk()
        ->assertJsonFragment(['uuid' => $product->uuid]);
});

it('auto-approves submitted orders when the sandbox flag is on', function () {
    config(['payparcel.auto_approve_orders' => true]);

    $customer = Customer::factory()->create();
    $order = Order::factory()->for($customer, 'customer')->create();

    $this->withToken(tokenFor($customer->user))
        ->postJson("/api/v1/checkout/orders/{$order->uuid}/submit")
        ->assertOk()
        ->assertJsonPath('data.status', 'approved');

    $this->assertDatabaseHas('risk_assessments', ['order_id' => $order->id]);
});

it('stores a push subscription', function () {
    $customer = Customer::factory()->create();

    $this->withToken(tokenFor($customer->user))
        ->postJson('/api/v1/customer/push/subscriptions', [
            'endpoint' => 'https://push.example.test/abc',
            'keys' => [
                'p256dh' => str_repeat('A', 32),
                'auth' => str_repeat('B', 16),
            ],
        ])
        ->assertCreated()
        ->assertJsonPath('data.subscribed', true);

    $this->assertDatabaseHas('push_subscriptions', [
        'user_id' => $customer->user_id,
        'endpoint' => 'https://push.example.test/abc',
    ]);
});
