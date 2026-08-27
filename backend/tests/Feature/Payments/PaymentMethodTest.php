<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Payments\Models\PaymentMethod;

it('lets a customer add a tokenized card without storing PAN', function () {
    $customer = Customer::factory()->create();

    $response = $this->withToken(tokenFor($customer->user))
        ->postJson('/api/v1/customer/payment-methods', [
            'provider_token' => 'tok_fake_success_4242',
            'brand' => 'visa',
            'last_four' => '4242',
            'expiry_month' => 12,
            'expiry_year' => now()->year + 3,
        ]);

    $response->assertCreated()
        ->assertJsonPath('data.last_four', '4242')
        ->assertJsonPath('data.is_default', true)
        ->assertJsonMissingPath('data.provider_token');

    $this->assertDatabaseHas('payment_methods', [
        'customer_id' => $customer->id,
        'last_four' => '4242',
        'provider_token' => 'tok_fake_success_4242',
    ]);

    $this->assertDatabaseHas('audit_logs', ['action' => 'PAYMENT_METHOD_ADDED']);
});

it('returns 404 when accessing another customer card', function () {
    $customer = Customer::factory()->create();
    $foreign = PaymentMethod::factory()->create();

    $this->withToken(tokenFor($customer->user))
        ->deleteJson("/api/v1/customer/payment-methods/{$foreign->uuid}")
        ->assertNotFound();
});

it('soft-removes a card and lists only active ones', function () {
    $customer = Customer::factory()->create();
    $method = PaymentMethod::factory()->for($customer, 'customer')->create();

    $this->withToken(tokenFor($customer->user))
        ->deleteJson("/api/v1/customer/payment-methods/{$method->uuid}")
        ->assertOk();

    $this->withToken(tokenFor($customer->user))
        ->getJson('/api/v1/customer/payment-methods')
        ->assertOk()
        ->assertJsonCount(0, 'data');
});
