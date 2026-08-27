<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Ledger\Enums\EntryDirection;
use App\Domain\Ledger\Enums\LedgerTransactionType;
use App\Domain\Ledger\Models\LedgerEntry;
use App\Domain\Ledger\Models\LedgerTransaction;
use App\Domain\Payments\Models\PaymentMethod;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

it('posts a balanced payment_captured transaction in the same capture', function () {
    $customer = Customer::factory()->create();
    $order = approvedOrderWithPlan($customer, 60000);
    $method = PaymentMethod::factory()->for($customer, 'customer')->card('4242')->create();
    $installment = $order->installmentPlan?->installments->firstWhere('number', 1);

    $this->withToken(tokenFor($customer->user))
        ->withHeader('Idempotency-Key', Str::uuid()->toString())
        ->postJson("/api/v1/customer/installments/{$installment?->uuid}/pay", [
            'payment_method_uuid' => $method->uuid,
        ])
        ->assertCreated();

    $captured = LedgerTransaction::query()
        ->where('type', LedgerTransactionType::PaymentCaptured)
        ->with('entries')
        ->firstOrFail();

    $debits = (int) $captured->entries->where('direction', EntryDirection::Debit)->sum('amount');
    $credits = (int) $captured->entries->where('direction', EntryDirection::Credit)->sum('amount');

    expect($debits)->toBe($credits)->toBe($installment?->amount);

    $sale = LedgerTransaction::query()
        ->where('type', LedgerTransactionType::FeeCharged)
        ->where('reference_type', 'order')
        ->where('reference_id', $order->id)
        ->with('entries')
        ->firstOrFail();

    expect((int) $sale->entries->where('direction', EntryDirection::Debit)->sum('amount'))
        ->toBe((int) $sale->entries->where('direction', EntryDirection::Credit)->sum('amount'))
        ->toBe(60000);
});

it('blocks UPDATE and DELETE on ledger_entries at the database', function () {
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

    $id = LedgerEntry::query()->value('id');

    expect(fn () => DB::table('ledger_entries')->where('id', $id)->update(['amount' => 1]))
        ->toThrow(QueryException::class);

    expect(fn () => DB::table('ledger_entries')->where('id', $id)->delete())
        ->toThrow(QueryException::class);
});
