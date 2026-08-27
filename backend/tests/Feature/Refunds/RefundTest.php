<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;
use App\Domain\Customers\Models\Customer;
use App\Domain\Ledger\Enums\LedgerTransactionType;
use App\Domain\Merchants\Models\MerchantUser;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\PaymentMethod;
use App\Domain\Payments\Providers\FakePaymentProvider;
use App\Domain\Payments\Providers\PaymentProviderInterface;
use App\Domain\Refunds\Enums\RefundStatus;
use App\Domain\Refunds\Models\Refund;
use Illuminate\Support\Str;

it('rejects a refund greater than the captured amount', function () {
    $customer = Customer::factory()->create();
    $order = approvedOrderWithPlan($customer, 12000);
    $method = PaymentMethod::factory()->for($customer, 'customer')->card('4242')->create();
    $installment = $order->installmentPlan?->installments->firstWhere('number', 1);
    $admin = User::factory()->admin()->create();

    $this->withToken(tokenFor($customer->user))
        ->withHeader('Idempotency-Key', Str::uuid()->toString())
        ->postJson("/api/v1/customer/installments/{$installment?->uuid}/pay", [
            'payment_method_uuid' => $method->uuid,
        ])
        ->assertCreated();

    $payment = Payment::query()->where('status', PaymentStatus::Captured)->firstOrFail();

    $this->withToken(tokenFor($admin))
        ->withHeader('Idempotency-Key', Str::uuid()->toString())
        ->postJson('/api/v1/admin/refunds', [
            'payment_uuid' => $payment->uuid,
            'amount' => $payment->amount + 1,
        ])
        ->assertUnprocessable()
        ->assertJsonPath('error.code', 'refund_exceeds_captured');
});

it('completes a refund via webhook and posts the ledger reversal', function () {
    $customer = Customer::factory()->create();
    $order = approvedOrderWithPlan($customer, 12000);
    $method = PaymentMethod::factory()->for($customer, 'customer')->card('4242')->create();
    $installment = $order->installmentPlan?->installments->firstWhere('number', 1);
    $admin = User::factory()->admin()->create();

    $this->withToken(tokenFor($customer->user))
        ->withHeader('Idempotency-Key', Str::uuid()->toString())
        ->postJson("/api/v1/customer/installments/{$installment?->uuid}/pay", [
            'payment_method_uuid' => $method->uuid,
        ])
        ->assertCreated();

    $payment = Payment::query()->where('status', PaymentStatus::Captured)->firstOrFail();

    $created = $this->withToken(tokenFor($admin))
        ->withHeader('Idempotency-Key', Str::uuid()->toString())
        ->postJson('/api/v1/admin/refunds', [
            'payment_uuid' => $payment->uuid,
            'amount' => $payment->amount,
            'reason' => 'Cliente desistiu',
        ])
        ->assertCreated();

    expect($created->json('data.status'))->toBe('processing');

    $refundUuid = $created->json('data.uuid');
    $refund = Refund::query()->where('uuid', $refundUuid)->firstOrFail();

    /** @var FakePaymentProvider $provider */
    $provider = app(PaymentProviderInterface::class);
    $event = $provider->buildWebhookEvent('refund.succeeded', [
        'provider_reference' => $refund->provider_reference,
        'amount' => $refund->amount,
    ]);

    postSignedWebhook($event['payload'], $event['signature'])->assertOk();

    expect($refund->refresh()->status)->toBe(RefundStatus::Completed)
        ->and($payment->refresh()->status)->toBe(PaymentStatus::Refunded);

    $this->assertDatabaseHas('ledger_transactions', [
        'type' => LedgerTransactionType::RefundCompleted->value,
        'reference_type' => 'refund',
        'reference_id' => $refund->id,
    ]);
});

it('forbids an operator from requesting a refund', function () {
    $operator = MerchantUser::factory()->create();
    $payment = Payment::factory()->captured()->create();

    $this->withToken(tokenFor($operator->user))
        ->withHeader('Idempotency-Key', Str::uuid()->toString())
        ->postJson('/api/v1/merchant/refunds', [
            'payment_uuid' => $payment->uuid,
            'amount' => 100,
        ])
        ->assertForbidden();
});
