<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\PaymentMethod;
use Illuminate\Support\Str;

it('captures payment and marks the installment paid for card 4242', function () {
    $customer = Customer::factory()->create();
    $order = approvedOrderWithPlan($customer);
    $method = PaymentMethod::factory()->for($customer, 'customer')->card('4242')->create();
    $installment = $order->installmentPlan?->installments->firstWhere('number', 1);
    $key = Str::uuid()->toString();

    $response = $this->withToken(tokenFor($customer->user))
        ->withHeader('Idempotency-Key', $key)
        ->postJson("/api/v1/customer/installments/{$installment?->uuid}/pay", [
            'payment_method_uuid' => $method->uuid,
        ]);

    $response->assertCreated()
        ->assertJsonPath('data.status', 'captured')
        ->assertJsonPath('data.amount', $installment?->amount);

    expect($installment?->refresh()->status->value)->toBe('paid')
        ->and($order->refresh()->status->value)->toBe('active');

    $this->assertDatabaseHas('payment_attempts', [
        'payment_id' => Payment::query()->where('idempotency_key', $key)->value('id'),
        'status' => 'succeeded',
    ]);
});

it('fails the payment and records the attempt for card 0002', function () {
    $customer = Customer::factory()->create();
    $order = approvedOrderWithPlan($customer);
    $method = PaymentMethod::factory()->for($customer, 'customer')->card('0002')->create();
    $installment = $order->installmentPlan?->installments->firstWhere('number', 1);

    $this->withToken(tokenFor($customer->user))
        ->withHeader('Idempotency-Key', Str::uuid()->toString())
        ->postJson("/api/v1/customer/installments/{$installment?->uuid}/pay", [
            'payment_method_uuid' => $method->uuid,
        ])
        ->assertCreated()
        ->assertJsonPath('data.status', 'failed')
        ->assertJsonPath('data.failure_reason', 'O cartão não tem fundos suficientes.');

    expect($installment?->refresh()->status->value)->toBe('pending');

    $this->assertDatabaseHas('payment_attempts', [
        'status' => 'failed',
        'error_code' => 'insufficient_funds',
    ]);
});

it('returns the same payment when the Idempotency-Key is replayed', function () {
    $customer = Customer::factory()->create();
    $order = approvedOrderWithPlan($customer);
    $method = PaymentMethod::factory()->for($customer, 'customer')->card('4242')->create();
    $installment = $order->installmentPlan?->installments->firstWhere('number', 1);
    $key = Str::uuid()->toString();

    $first = $this->withToken(tokenFor($customer->user))
        ->withHeader('Idempotency-Key', $key)
        ->postJson("/api/v1/customer/installments/{$installment?->uuid}/pay", [
            'payment_method_uuid' => $method->uuid,
        ]);

    $second = $this->withToken(tokenFor($customer->user))
        ->withHeader('Idempotency-Key', $key)
        ->postJson("/api/v1/customer/installments/{$installment?->uuid}/pay", [
            'payment_method_uuid' => $method->uuid,
        ]);

    $first->assertCreated();
    $second->assertOk()
        ->assertJsonPath('data.uuid', $first->json('data.uuid'));

    expect(Payment::query()->count())->toBe(1);
});

it('rejects pay without Idempotency-Key', function () {
    $customer = Customer::factory()->create();
    $order = approvedOrderWithPlan($customer);
    $installment = $order->installmentPlan?->installments->firstWhere('number', 1);

    $this->withToken(tokenFor($customer->user))
        ->postJson("/api/v1/customer/installments/{$installment?->uuid}/pay")
        ->assertUnprocessable()
        ->assertJsonPath('error.code', 'idempotency_key_required');
});

it('returns 404 when paying another customer installment', function () {
    $customer = Customer::factory()->create();
    $foreign = approvedOrderWithPlan(Customer::factory()->create());
    $installment = $foreign->installmentPlan?->installments->firstWhere('number', 1);

    $this->withToken(tokenFor($customer->user))
        ->withHeader('Idempotency-Key', Str::uuid()->toString())
        ->postJson("/api/v1/customer/installments/{$installment?->uuid}/pay")
        ->assertNotFound();
});
