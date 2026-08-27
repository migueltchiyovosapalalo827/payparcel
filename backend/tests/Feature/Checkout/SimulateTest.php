<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;

it('simulates the 3x/4x/6x/12x plans for a total', function () {
    $customer = Customer::factory()->create();

    $response = $this->withToken(tokenFor($customer->user))
        ->getJson('/api/v1/checkout/simulate?total=60000');

    $response->assertOk()
        ->assertJsonPath('data.total', 60000)
        ->assertJsonCount(4, 'data.plans')
        ->assertJsonPath('data.plans.0.number_of_installments', 3)
        ->assertJsonPath('data.plans.0.installment_amount', 20000)
        ->assertJsonPath('data.plans.0.first_installment_amount', 20000)
        ->assertJsonPath('data.plans.3.number_of_installments', 12)
        ->assertJsonPath('data.plans.3.installment_amount', 5000);
});

it('puts the rounding difference on the first installment', function () {
    $customer = Customer::factory()->create();

    $response = $this->withToken(tokenFor($customer->user))
        ->getJson('/api/v1/checkout/simulate?total=10000');

    $response->assertOk()
        ->assertJsonPath('data.plans.0.number_of_installments', 3)
        ->assertJsonPath('data.plans.0.installment_amount', 3333)
        ->assertJsonPath('data.plans.0.first_installment_amount', 3334);
});

it('validates the total parameter', function () {
    $customer = Customer::factory()->create();

    $this->withToken(tokenFor($customer->user))
        ->getJson('/api/v1/checkout/simulate')
        ->assertUnprocessable()
        ->assertJsonPath('error.code', 'validation_failed');
});

it('requires authentication', function () {
    $this->getJson('/api/v1/checkout/simulate?total=60000')
        ->assertUnauthorized();
});
