<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Orders\Models\Order;

it('lists only the own orders', function () {
    $customer = Customer::factory()->create();
    Order::factory()->count(2)->for($customer, 'customer')->create();
    Order::factory()->create(); // de outro cliente

    $this->withToken(tokenFor($customer->user))
        ->getJson('/api/v1/customer/orders')
        ->assertOk()
        ->assertJsonCount(2, 'data');
});

it('shows an own order with items', function () {
    $customer = Customer::factory()->create();
    $order = Order::factory()->for($customer, 'customer')->create();

    $this->withToken(tokenFor($customer->user))
        ->getJson("/api/v1/customer/orders/{$order->uuid}")
        ->assertOk()
        ->assertJsonPath('data.reference', $order->reference);
});

it('returns 404 for an order of another customer', function () {
    $customerA = Customer::factory()->create();
    $orderB = Order::factory()->create();

    $this->withToken(tokenFor($customerA->user))
        ->getJson("/api/v1/customer/orders/{$orderB->uuid}")
        ->assertNotFound()
        ->assertJsonPath('error.code', 'not_found');
});
