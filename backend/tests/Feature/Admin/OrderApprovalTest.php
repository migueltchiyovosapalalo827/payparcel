<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;
use App\Domain\Merchants\Models\MerchantUser;
use App\Domain\Orders\Models\Order;

it('approves a pending order', function () {
    $admin = User::factory()->admin()->create();
    $order = Order::factory()->pendingApproval()->create();

    $response = $this->withToken(tokenFor($admin))
        ->postJson("/api/v1/admin/orders/{$order->uuid}/approve");

    $response->assertOk()->assertJsonPath('data.status', 'approved');

    expect($response->json('data.approved_at'))->not->toBeNull();
    $this->assertDatabaseHas('audit_logs', ['action' => 'ORDER_APPROVED']);
});

it('declines a pending order', function () {
    $admin = User::factory()->admin()->create();
    $order = Order::factory()->pendingApproval()->create();

    $this->withToken(tokenFor($admin))
        ->postJson("/api/v1/admin/orders/{$order->uuid}/decline")
        ->assertOk()
        ->assertJsonPath('data.status', 'declined');

    $this->assertDatabaseHas('audit_logs', ['action' => 'ORDER_DECLINED']);
});

it('rejects approving a draft order with 409', function () {
    $admin = User::factory()->admin()->create();
    $order = Order::factory()->create();

    $this->withToken(tokenFor($admin))
        ->postJson("/api/v1/admin/orders/{$order->uuid}/approve")
        ->assertConflict()
        ->assertJsonPath('error.code', 'invalid_state_transition');
});

it('forbids non-admins from approving orders', function () {
    $merchantUser = MerchantUser::factory()->create();
    $order = Order::factory()->pendingApproval()->create();

    $this->withToken(tokenFor($merchantUser->user))
        ->postJson("/api/v1/admin/orders/{$order->uuid}/approve")
        ->assertForbidden();
});

it('lists orders filtered by status', function () {
    $admin = User::factory()->admin()->create();
    Order::factory()->pendingApproval()->count(2)->create();
    Order::factory()->create();

    $this->withToken(tokenFor($admin))
        ->getJson('/api/v1/admin/orders?status=pending_approval')
        ->assertOk()
        ->assertJsonCount(2, 'data');
});
