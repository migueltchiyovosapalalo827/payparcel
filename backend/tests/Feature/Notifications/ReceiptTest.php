<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Notifications\Mail\RefundCompletedMail;
use App\Domain\Notifications\Models\Notification;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\PaymentMethod;
use App\Domain\Refunds\Actions\CompleteRefund;
use App\Domain\Refunds\Enums\RefundStatus;
use App\Domain\Refunds\Models\Refund;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

it('serves an HTML receipt after capture', function () {
    Storage::fake('local');

    $customer = Customer::factory()->create();
    $order = approvedOrderWithPlan($customer);
    $method = PaymentMethod::factory()->for($customer, 'customer')->card('4242')->create();
    $installment = $order->installmentPlan?->installments->firstWhere('number', 1);

    $this->withToken(tokenFor($customer->user))
        ->withHeader('Idempotency-Key', Str::uuid()->toString())
        ->postJson("/api/v1/customer/installments/{$installment?->uuid}/pay", [
            'payment_method_uuid' => $method->uuid,
        ])
        ->assertCreated();

    $payment = Payment::query()->where('status', PaymentStatus::Captured)->firstOrFail();

    $this->withToken(tokenFor($customer->user))
        ->get("/api/v1/customer/payments/{$payment->uuid}/receipt")
        ->assertOk()
        ->assertHeader('Content-Type', 'text/html; charset=UTF-8')
        ->assertSee('Recibo PayParcel', false)
        ->assertSee($order->reference, false);
});

it('hides another customer receipt', function () {
    $owner = Customer::factory()->create();
    $stranger = Customer::factory()->create();
    $payment = Payment::factory()->captured()->for($owner, 'customer')->create();

    $this->withToken(tokenFor($stranger->user))
        ->getJson("/api/v1/customer/payments/{$payment->uuid}/receipt")
        ->assertNotFound();
});

it('notifies the customer when a refund completes', function () {
    Mail::fake();

    $customer = Customer::factory()->create();
    $payment = Payment::factory()->captured()->for($customer, 'customer')->create(['amount' => 5000]);
    $refund = Refund::factory()->for($payment, 'payment')->create([
        'amount' => 5000,
        'status' => RefundStatus::Processing,
    ]);

    app(CompleteRefund::class)->handle($refund);

    expect(Notification::query()
        ->where('user_id', $customer->user_id)
        ->where('type', 'refund.completed')
        ->where('channel', 'in_app')
        ->exists())->toBeTrue();

    Mail::assertSent(RefundCompletedMail::class);
});
