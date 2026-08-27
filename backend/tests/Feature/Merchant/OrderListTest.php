<?php

declare(strict_types=1);

use App\Domain\Merchants\Models\MerchantUser;
use App\Domain\Orders\Models\Order;

it('lists only orders of the own merchant', function () {
    $merchantUser = MerchantUser::factory()->create();
    Order::factory()->count(3)->for($merchantUser->merchant, 'merchant')->create();
    Order::factory()->create(); // de outro merchant

    $this->withToken(tokenFor($merchantUser->user))
        ->getJson('/api/v1/merchant/orders')
        ->assertOk()
        ->assertJsonCount(3, 'data');
});

it('returns 404 for an order of another merchant', function () {
    $merchantUser = MerchantUser::factory()->create();
    $foreignOrder = Order::factory()->create();

    $this->withToken(tokenFor($merchantUser->user))
        ->getJson("/api/v1/merchant/orders/{$foreignOrder->uuid}")
        ->assertNotFound();
});
