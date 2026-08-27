<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;
use App\Domain\Customers\Models\Customer;
use App\Domain\Ledger\Actions\EnsureAccount;
use App\Domain\Ledger\Enums\AccountOwnerType;
use App\Domain\Ledger\Enums\AccountType;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\PaymentMethod;
use Illuminate\Support\Str;

it('detects a captured payment without a ledger transaction', function () {
    Payment::factory()->captured()->create();

    $this->artisan('payparcel:reconciliation-report')->assertFailed();

    $admin = User::factory()->admin()->create();

    $this->withToken(tokenFor($admin))
        ->getJson('/api/v1/admin/ledger/reconciliation')
        ->assertOk()
        ->assertJsonPath('data.balanced', false)
        ->assertJsonCount(1, 'data.captured_payments_missing_ledger');
});

it('reports a healthy ledger after a real capture', function () {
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

    $this->artisan('payparcel:reconciliation-report')
        ->expectsOutputToContain('Reconciliação OK')
        ->assertSuccessful();

    $account = app(EnsureAccount::class)->handle(AccountOwnerType::Platform, AccountType::Clearing);
    $admin = User::factory()->admin()->create();

    $this->withToken(tokenFor($admin))
        ->getJson("/api/v1/admin/ledger/accounts/{$account->uuid}/entries")
        ->assertOk()
        ->assertJsonPath('data.0.direction', 'debit');
});
