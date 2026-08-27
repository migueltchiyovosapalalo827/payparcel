<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Installments\Actions\CreateInstallmentPlan;
use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\PaymentMethod;
use App\Domain\Payments\Models\Webhook;
use App\Domain\Payments\Providers\FakePaymentProvider;
use App\Domain\Payments\Providers\PaymentProviderInterface;

it('processes a signed webhook and captures the payment', function () {
    $customer = Customer::factory()->create();
    $order = Order::factory()->approved()->for($customer, 'customer')->create();
    $plan = app(CreateInstallmentPlan::class)->handle($order, 3);
    $installment = $plan->installments()->where('number', 1)->firstOrFail();
    $installment->status = InstallmentStatus::Processing;
    $installment->save();

    $payment = Payment::factory()
        ->for($customer, 'customer')
        ->for($order, 'order')
        ->for($installment, 'installment')
        ->for(PaymentMethod::factory()->for($customer, 'customer'), 'paymentMethod')
        ->create();

    /** @var FakePaymentProvider $provider */
    $provider = app(PaymentProviderInterface::class);
    $event = $provider->buildWebhookEvent('payment.succeeded', [
        'provider_reference' => $payment->provider_reference,
        'amount' => $payment->amount,
        'currency' => $payment->currency,
    ]);

    postSignedWebhook($event['payload'], $event['signature'])
        ->assertOk()
        ->assertJsonPath('data.received', true)
        ->assertJsonPath('data.duplicate', false);

    expect($payment->refresh()->status->value)->toBe('captured')
        ->and($installment->refresh()->status->value)->toBe('paid');
});

it('applies a duplicate webhook only once', function () {
    $customer = Customer::factory()->create();
    $order = Order::factory()->approved()->for($customer, 'customer')->create();
    $plan = app(CreateInstallmentPlan::class)->handle($order, 3);
    $installment = $plan->installments()->where('number', 1)->firstOrFail();
    $installment->status = InstallmentStatus::Processing;
    $installment->save();

    $payment = Payment::factory()
        ->for($customer, 'customer')
        ->for($order, 'order')
        ->for($installment, 'installment')
        ->for(PaymentMethod::factory()->for($customer, 'customer'), 'paymentMethod')
        ->create();

    /** @var FakePaymentProvider $provider */
    $provider = app(PaymentProviderInterface::class);
    $event = $provider->buildWebhookEvent('payment.succeeded', [
        'provider_reference' => $payment->provider_reference,
        'amount' => $payment->amount,
    ], eventId: 'evt_duplicate_test');

    postSignedWebhook($event['payload'], $event['signature'])->assertOk();
    postSignedWebhook($event['payload'], $event['signature'])
        ->assertOk()
        ->assertJsonPath('data.duplicate', true);
    postSignedWebhook($event['payload'], $event['signature'])
        ->assertOk()
        ->assertJsonPath('data.duplicate', true);

    expect(Webhook::query()->count())->toBe(1)
        ->and($payment->refresh()->status->value)->toBe('captured')
        ->and($payment->attempts()->count())->toBe(1);
});

it('rejects an invalid signature with 401 and does not persist the event', function () {
    /** @var FakePaymentProvider $provider */
    $provider = app(PaymentProviderInterface::class);
    $event = $provider->buildWebhookEvent('payment.succeeded', [
        'provider_reference' => 'pay_fake_unknown',
    ]);

    postSignedWebhook($event['payload'], 'deadbeef')
        ->assertUnauthorized()
        ->assertJsonPath('error.code', 'invalid_webhook_signature');

    expect(Webhook::query()->count())->toBe(0);
});

it('rejects a stale webhook as replay', function () {
    /** @var FakePaymentProvider $provider */
    $provider = app(PaymentProviderInterface::class);
    $event = $provider->buildWebhookEvent(
        'payment.succeeded',
        ['provider_reference' => 'pay_fake_stale'],
        occurredAt: now()->subMinutes(10)->toIso8601String(),
    );

    postSignedWebhook($event['payload'], $event['signature'])
        ->assertUnauthorized()
        ->assertJsonPath('error.code', 'stale_event');

    expect(Webhook::query()->count())->toBe(0);
});
