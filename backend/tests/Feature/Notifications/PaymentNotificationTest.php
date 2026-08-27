<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Notifications\Actions\NotifyUser;
use App\Domain\Notifications\Enums\NotificationChannel;
use App\Domain\Notifications\Enums\NotificationType;
use App\Domain\Notifications\Jobs\GeneratePaymentReceiptJob;
use App\Domain\Notifications\Jobs\NotifyPaymentCaptured;
use App\Domain\Notifications\Mail\PaymentCapturedMail;
use App\Domain\Notifications\Models\Notification;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\PaymentMethod;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

it('creates in-app and email notifications after a captured payment', function () {
    Mail::fake();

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

    expect(Notification::query()
        ->where('user_id', $customer->user_id)
        ->where('type', NotificationType::PaymentCaptured)
        ->where('channel', NotificationChannel::InApp)
        ->exists())->toBeTrue();

    Mail::assertSent(PaymentCapturedMail::class);
});

it('notifies the customer when a payment fails without rolling back the failure', function () {
    Mail::fake();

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
        ->assertJsonPath('data.status', 'failed');

    expect(Payment::query()->where('status', 'failed')->exists())->toBeTrue()
        ->and(Notification::query()
            ->where('user_id', $customer->user_id)
            ->where('type', NotificationType::PaymentFailed)
            ->where('channel', NotificationChannel::InApp)
            ->exists())->toBeTrue();
});

it('keeps the captured payment when the notification email fails', function () {
    $customer = Customer::factory()->create();
    $order = approvedOrderWithPlan($customer);
    $method = PaymentMethod::factory()->for($customer, 'customer')->card('4242')->create();
    $installment = $order->installmentPlan?->installments->firstWhere('number', 1);

    Queue::fake();

    $this->withToken(tokenFor($customer->user))
        ->withHeader('Idempotency-Key', Str::uuid()->toString())
        ->postJson("/api/v1/customer/installments/{$installment?->uuid}/pay", [
            'payment_method_uuid' => $method->uuid,
        ])
        ->assertCreated()
        ->assertJsonPath('data.status', 'captured');

    Queue::assertPushed(NotifyPaymentCaptured::class);
    Queue::assertPushed(GeneratePaymentReceiptJob::class);

    $payment = Payment::query()->where('status', 'captured')->firstOrFail();

    Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('smtp down'));

    expect(fn () => (new NotifyPaymentCaptured($payment))->handle(app(NotifyUser::class)))
        ->toThrow(RuntimeException::class);

    expect($payment->fresh()->status->value)->toBe('captured')
        ->and(Notification::query()
            ->where('user_id', $customer->user_id)
            ->where('type', NotificationType::PaymentCaptured)
            ->where('channel', NotificationChannel::InApp)
            ->exists())->toBeTrue();
});
