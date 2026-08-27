<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Installments\Actions\CreateInstallmentPlan;
use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Orders\Models\Order;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\PaymentMethod;

it('charges pending installments due today with the default card', function () {
    $customer = Customer::factory()->create();
    $order = Order::factory()->approved()->for($customer, 'customer')->create(['subtotal' => 12000, 'total' => 12000]);
    $plan = app(CreateInstallmentPlan::class)->handle($order, 3, now()->toImmutable()->startOfDay());
    PaymentMethod::factory()->for($customer, 'customer')->card('4242')->create(['is_default' => true]);

    $first = $plan->installments()->where('number', 1)->firstOrFail();
    expect($first->due_date->toDateString())->toBe(today()->toDateString());

    $this->artisan('payparcel:charge-due-installments')
        ->expectsOutputToContain('1 cobrada(s)')
        ->assertSuccessful();

    expect($first->refresh()->status)->toBe(InstallmentStatus::Paid)
        ->and(Payment::query()->where('installment_id', $first->id)->value('status'))->toBe(PaymentStatus::Captured);
});

it('retries a failed payment on D+1 with a new payment', function () {
    $customer = Customer::factory()->create();
    $order = Order::factory()->approved()->for($customer, 'customer')->create(['subtotal' => 12000, 'total' => 12000]);
    $plan = app(CreateInstallmentPlan::class)->handle($order, 3);
    $method = PaymentMethod::factory()->for($customer, 'customer')->card('4242')->create(['is_default' => true]);

    $installment = $plan->installments()->where('number', 1)->firstOrFail();
    $installment->due_date = today()->subDay();
    $installment->status = InstallmentStatus::Overdue;
    $installment->save();

    Payment::factory()
        ->failed()
        ->for($customer, 'customer')
        ->for($order, 'order')
        ->for($installment, 'installment')
        ->for($method, 'paymentMethod')
        ->create();

    $this->artisan('payparcel:retry-failed-payments')
        ->expectsOutputToContain('1 retentada(s)')
        ->assertSuccessful();

    expect($installment->refresh()->status)->toBe(InstallmentStatus::Paid)
        ->and($installment->payments()->count())->toBe(2)
        ->and($installment->payments()->where('status', PaymentStatus::Captured)->exists())->toBeTrue();
});
