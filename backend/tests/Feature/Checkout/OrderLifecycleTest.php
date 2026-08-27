<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Orders\Enums\OrderStatus;
use App\Domain\Orders\Models\Order;

it('submits a low-risk draft order and auto-approves via the risk engine', function () {
    $customer = Customer::factory()->create(['created_at' => now()->subYear()]);
    $order = Order::factory()->for($customer, 'customer')->create();

    $this->withToken(tokenFor($customer->user))
        ->postJson("/api/v1/checkout/orders/{$order->uuid}/submit")
        ->assertOk()
        ->assertJsonPath('data.status', 'approved');

    $this->assertDatabaseHas('audit_logs', ['action' => 'ORDER_SUBMITTED']);
    $this->assertDatabaseHas('audit_logs', ['action' => 'RISK_ASSESSED']);
});

it('rejects a double submit with 409', function () {
    $customer = Customer::factory()->create();
    $order = Order::factory()->pendingApproval()->for($customer, 'customer')->create();

    $this->withToken(tokenFor($customer->user))
        ->postJson("/api/v1/checkout/orders/{$order->uuid}/submit")
        ->assertConflict()
        ->assertJsonPath('error.code', 'invalid_state_transition');
});

it('cancels a draft order', function () {
    $customer = Customer::factory()->create();
    $order = Order::factory()->for($customer, 'customer')->create();

    $this->withToken(tokenFor($customer->user))
        ->postJson("/api/v1/checkout/orders/{$order->uuid}/cancel")
        ->assertOk()
        ->assertJsonPath('data.status', 'cancelled');
});

it('cannot cancel an order in a final state', function () {
    $customer = Customer::factory()->create();
    $order = Order::factory()->for($customer, 'customer')->create(['status' => OrderStatus::Declined]);

    $this->withToken(tokenFor($customer->user))
        ->postJson("/api/v1/checkout/orders/{$order->uuid}/cancel")
        ->assertConflict();
});

it('returns 404 when acting on another customer order', function () {
    $customer = Customer::factory()->create();
    $foreignOrder = Order::factory()->create();

    $this->withToken(tokenFor($customer->user))
        ->postJson("/api/v1/checkout/orders/{$foreignOrder->uuid}/submit")
        ->assertNotFound();
});
