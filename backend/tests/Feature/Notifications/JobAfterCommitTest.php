<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Notifications\Jobs\GeneratePaymentReceiptJob;
use App\Domain\Notifications\Jobs\NotifyPaymentCaptured;
use App\Domain\Notifications\Models\Notification;
use App\Domain\Payments\Actions\CapturePayment;
use App\Domain\Payments\Actions\CreatePayment;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\PaymentMethod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

it('does not run notification jobs if the financial transaction rolls back', function () {
    Mail::fake();

    $customer = Customer::factory()->create();
    $order = approvedOrderWithPlan($customer);
    $method = PaymentMethod::factory()->for($customer, 'customer')->card('4242')->create();
    $installment = $order->installmentPlan?->installments->firstWhere('number', 1);
    expect($installment)->not->toBeNull();

    $payment = app(CreatePayment::class)->handle($installment, $method, Str::uuid()->toString());

    try {
        DB::transaction(function () use ($payment): void {
            app(CapturePayment::class)->handle($payment);
            throw new RuntimeException('force rollback');
        });
    } catch (RuntimeException) {
    }

    expect($payment->fresh()?->status)->toBe(PaymentStatus::Pending)
        ->and(Notification::query()->count())->toBe(0);

    Mail::assertNothingSent();
});

it('dispatches notification jobs after a successful capture commit', function () {
    Queue::fake();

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

    Queue::assertPushed(NotifyPaymentCaptured::class);
    Queue::assertPushed(GeneratePaymentReceiptJob::class);
});
