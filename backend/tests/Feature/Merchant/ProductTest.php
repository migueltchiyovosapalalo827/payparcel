<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Merchants\Models\MerchantUser;
use App\Domain\Products\Models\Product;

it('lets a merchant admin create a product', function () {
    $merchantUser = MerchantUser::factory()->admin()->create();

    $response = $this->withToken(tokenFor($merchantUser->user))
        ->postJson('/api/v1/merchant/products', [
            'name' => 'MacBook Air',
            'description' => 'Portátil Apple',
            'price' => 120000,
        ]);

    $response->assertCreated()
        ->assertJsonPath('data.name', 'MacBook Air')
        ->assertJsonPath('data.price', 120000)
        ->assertJsonPath('data.status', 'active');

    $this->assertDatabaseHas('products', [
        'merchant_id' => $merchantUser->merchant_id,
        'name' => 'MacBook Air',
    ]);
});

it('forbids an operator from managing products', function () {
    $merchantUser = MerchantUser::factory()->create(); // operator por omissão

    $this->withToken(tokenFor($merchantUser->user))
        ->postJson('/api/v1/merchant/products', [
            'name' => 'Produto',
            'price' => 1000,
        ])
        ->assertForbidden()
        ->assertJsonPath('error.code', 'forbidden');
});

it('forbids a customer from accessing merchant endpoints', function () {
    $customer = Customer::factory()->create();

    $this->withToken(tokenFor($customer->user))
        ->getJson('/api/v1/merchant/products')
        ->assertForbidden();
});

it('lists only the own merchant products', function () {
    $merchantUser = MerchantUser::factory()->admin()->create();
    Product::factory()->count(2)->for($merchantUser->merchant, 'merchant')->create();
    Product::factory()->create(); // outro merchant

    $this->withToken(tokenFor($merchantUser->user))
        ->getJson('/api/v1/merchant/products')
        ->assertOk()
        ->assertJsonCount(2, 'data');
});

it('returns 404 when updating a product of another merchant', function () {
    $merchantUser = MerchantUser::factory()->admin()->create();
    $foreignProduct = Product::factory()->create();

    $this->withToken(tokenFor($merchantUser->user))
        ->putJson("/api/v1/merchant/products/{$foreignProduct->uuid}", [
            'name' => 'Hack',
            'price' => 1,
        ])
        ->assertNotFound()
        ->assertJsonPath('error.code', 'not_found');
});

it('soft deletes a product', function () {
    $merchantUser = MerchantUser::factory()->admin()->create();
    $product = Product::factory()->for($merchantUser->merchant, 'merchant')->create();

    $this->withToken(tokenFor($merchantUser->user))
        ->deleteJson("/api/v1/merchant/products/{$product->uuid}")
        ->assertOk();

    $this->assertSoftDeleted('products', ['id' => $product->id]);
});
