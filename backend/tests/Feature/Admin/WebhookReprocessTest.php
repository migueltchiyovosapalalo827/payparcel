<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;
use App\Domain\Customers\Models\Customer;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Enums\WebhookStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\PaymentMethod;
use App\Domain\Payments\Models\Webhook;

it('lets an admin reprocess a failed webhook', function () {
    $customer = Customer::factory()->create();
    $order = approvedOrderWithPlan($customer, 12000);
    $installment = $order->installmentPlan?->installments->firstWhere('number', 1);
    $method = PaymentMethod::factory()->for($customer, 'customer')->create();

    $payment = Payment::factory()
        ->for($customer, 'customer')
        ->for($order, 'order')
        ->for($installment, 'installment')
        ->for($method, 'paymentMethod')
        ->create([
            'provider_reference' => 'pay_reprocess_ok',
            'status' => PaymentStatus::Pending,
        ]);

    $webhook = Webhook::query()->create([
        'provider' => 'fake',
        'event_id' => 'evt_reprocess_ok',
        'event_type' => 'payment.succeeded',
        'payload' => [
            'provider_reference' => $payment->provider_reference,
            'amount' => $payment->amount,
            'currency' => $payment->currency,
        ],
        'signature' => 'test',
        'status' => WebhookStatus::Failed,
        'error_message' => 'falha simulada',
    ]);

    $admin = User::factory()->admin()->create();

    $this->withToken(tokenFor($admin))
        ->postJson("/api/v1/admin/webhooks/{$webhook->id}/reprocess")
        ->assertOk()
        ->assertJsonPath('data.status', WebhookStatus::Processed->value);

    expect($webhook->refresh()->status)->toBe(WebhookStatus::Processed)
        ->and($payment->refresh()->status)->toBe(PaymentStatus::Captured);
});

it('rejects reprocessing a webhook that is not failed', function () {
    $webhook = Webhook::query()->create([
        'provider' => 'fake',
        'event_id' => 'evt_already_ok',
        'event_type' => 'payment.succeeded',
        'payload' => ['provider_reference' => 'pay_x'],
        'signature' => 'test',
        'status' => WebhookStatus::Processed,
    ]);

    $admin = User::factory()->admin()->create();

    $this->withToken(tokenFor($admin))
        ->postJson("/api/v1/admin/webhooks/{$webhook->id}/reprocess")
        ->assertStatus(409)
        ->assertJsonPath('error.code', 'webhook_not_reprocessable');
});
