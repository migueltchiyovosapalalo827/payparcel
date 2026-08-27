<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Merchants\Enums\MerchantStatus;
use App\Domain\Merchants\Models\Merchant;
use App\Domain\Products\Models\Product;

it('creates a draft order with computed totals and product snapshot', function () {
    $customer = Customer::factory()->create();
    $merchant = Merchant::factory()->create();
    $laptop = Product::factory()->for($merchant, 'merchant')->create(['name' => 'Portátil', 'price' => 100000]);
    $mouse = Product::factory()->for($merchant, 'merchant')->create(['name' => 'Rato', 'price' => 2500]);

    $response = $this->withToken(tokenFor($customer->user))
        ->postJson('/api/v1/checkout/orders', [
            'merchant_uuid' => $merchant->uuid,
            'items' => [
                ['product_uuid' => $laptop->uuid, 'quantity' => 1],
                ['product_uuid' => $mouse->uuid, 'quantity' => 2],
            ],
        ]);

    $response->assertCreated()
        ->assertJsonPath('data.status', 'draft')
        ->assertJsonPath('data.subtotal', 105000)
        ->assertJsonPath('data.discount', 0)
        ->assertJsonPath('data.total', 105000)
        ->assertJsonCount(2, 'data.items');

    expect($response->json('data.reference'))->toMatch('/^ORD-\d{4}-\d{5}$/');

    $this->assertDatabaseHas('order_items', [
        'product_name' => 'Rato',
        'unit_price' => 2500,
        'quantity' => 2,
        'line_total' => 5000,
    ]);

    $this->assertDatabaseHas('audit_logs', ['action' => 'ORDER_CREATED']);
});

it('generates sequential references per year', function () {
    $customer = Customer::factory()->create();
    $merchant = Merchant::factory()->create();
    $product = Product::factory()->for($merchant, 'merchant')->create();

    $payload = [
        'merchant_uuid' => $merchant->uuid,
        'items' => [['product_uuid' => $product->uuid, 'quantity' => 1]],
    ];

    $token = tokenFor($customer->user);
    $first = $this->withToken($token)->postJson('/api/v1/checkout/orders', $payload);
    $second = $this->withToken($token)->postJson('/api/v1/checkout/orders', $payload);

    $year = now()->year;
    expect($first->json('data.reference'))->toBe("ORD-{$year}-00001")
        ->and($second->json('data.reference'))->toBe("ORD-{$year}-00002");
});

it('keeps the snapshot when the product changes afterwards', function () {
    $customer = Customer::factory()->create();
    $merchant = Merchant::factory()->create();
    $product = Product::factory()->for($merchant, 'merchant')->create(['name' => 'Antigo', 'price' => 5000]);

    $this->withToken(tokenFor($customer->user))
        ->postJson('/api/v1/checkout/orders', [
            'merchant_uuid' => $merchant->uuid,
            'items' => [['product_uuid' => $product->uuid, 'quantity' => 1]],
        ])
        ->assertCreated();

    $product->update(['name' => 'Novo', 'price' => 9000]);

    $this->assertDatabaseHas('order_items', [
        'product_id' => $product->id,
        'product_name' => 'Antigo',
        'unit_price' => 5000,
    ]);
});

it('rejects inactive products', function () {
    $customer = Customer::factory()->create();
    $merchant = Merchant::factory()->create();
    $product = Product::factory()->inactive()->for($merchant, 'merchant')->create();

    $this->withToken(tokenFor($customer->user))
        ->postJson('/api/v1/checkout/orders', [
            'merchant_uuid' => $merchant->uuid,
            'items' => [['product_uuid' => $product->uuid, 'quantity' => 1]],
        ])
        ->assertUnprocessable()
        ->assertJsonPath('error.code', 'product_not_available');
});

it('rejects products from another merchant', function () {
    $customer = Customer::factory()->create();
    $merchant = Merchant::factory()->create();
    $foreignProduct = Product::factory()->create();

    $this->withToken(tokenFor($customer->user))
        ->postJson('/api/v1/checkout/orders', [
            'merchant_uuid' => $merchant->uuid,
            'items' => [['product_uuid' => $foreignProduct->uuid, 'quantity' => 1]],
        ])
        ->assertUnprocessable()
        ->assertJsonPath('error.code', 'product_not_available');
});

it('rejects a merchant that cannot sell', function () {
    $customer = Customer::factory()->create();
    $merchant = Merchant::factory()->create(['status' => MerchantStatus::Pending]);
    $product = Product::factory()->for($merchant, 'merchant')->create();

    $this->withToken(tokenFor($customer->user))
        ->postJson('/api/v1/checkout/orders', [
            'merchant_uuid' => $merchant->uuid,
            'items' => [['product_uuid' => $product->uuid, 'quantity' => 1]],
        ])
        ->assertUnprocessable()
        ->assertJsonPath('error.code', 'merchant_not_available');
});

it('rejects a customer that is not eligible to order', function () {
    $customer = Customer::factory()->pendingVerification()->create();
    $merchant = Merchant::factory()->create();
    $product = Product::factory()->for($merchant, 'merchant')->create();

    $this->withToken(tokenFor($customer->user))
        ->postJson('/api/v1/checkout/orders', [
            'merchant_uuid' => $merchant->uuid,
            'items' => [['product_uuid' => $product->uuid, 'quantity' => 1]],
        ])
        ->assertForbidden()
        ->assertJsonPath('error.code', 'customer_not_eligible');
});

it('validates the payload', function () {
    $customer = Customer::factory()->create();

    $this->withToken(tokenFor($customer->user))
        ->postJson('/api/v1/checkout/orders', ['merchant_uuid' => 'not-a-uuid', 'items' => []])
        ->assertUnprocessable()
        ->assertJsonPath('error.code', 'validation_failed');
});
