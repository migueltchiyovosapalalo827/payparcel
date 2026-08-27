<?php

declare(strict_types=1);

use App\Domain\Ledger\Actions\EnsureAccount;
use App\Domain\Ledger\Actions\PostLedgerTransaction;
use App\Domain\Ledger\DTOs\LedgerEntryData;
use App\Domain\Ledger\Enums\AccountOwnerType;
use App\Domain\Ledger\Enums\AccountType;
use App\Domain\Ledger\Enums\EntryDirection;
use App\Domain\Ledger\Enums\LedgerTransactionType;
use App\Domain\Ledger\Exceptions\UnbalancedLedgerException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('accepts only balanced transactions for many amounts including primes', function (int $amount) {
    $clearing = app(EnsureAccount::class)->handle(AccountOwnerType::Platform, AccountType::Clearing);
    $revenue = app(EnsureAccount::class)->handle(AccountOwnerType::Platform, AccountType::Revenue);

    $transaction = app(PostLedgerTransaction::class)->handle(
        LedgerTransactionType::Adjustment,
        'test',
        $amount,
        [
            new LedgerEntryData($clearing, EntryDirection::Debit, $amount),
            new LedgerEntryData($revenue, EntryDirection::Credit, $amount),
        ],
        'property',
    );

    $debits = (int) $transaction->entries()->where('direction', EntryDirection::Debit)->sum('amount');
    $credits = (int) $transaction->entries()->where('direction', EntryDirection::Credit)->sum('amount');

    expect($debits)->toBe($credits)->toBe($amount);
})->with([1, 97, 101, 3334, 10000, 10007, 60000, 99991]);

it('rejects an unbalanced transaction before commit', function () {
    $clearing = app(EnsureAccount::class)->handle(AccountOwnerType::Platform, AccountType::Clearing);
    $revenue = app(EnsureAccount::class)->handle(AccountOwnerType::Platform, AccountType::Revenue);

    app(PostLedgerTransaction::class)->handle(
        LedgerTransactionType::Adjustment,
        'test',
        1,
        [
            new LedgerEntryData($clearing, EntryDirection::Debit, 100),
            new LedgerEntryData($revenue, EntryDirection::Credit, 90),
        ],
    );
})->throws(UnbalancedLedgerException::class);

it('is idempotent for the same type and reference', function () {
    $clearing = app(EnsureAccount::class)->handle(AccountOwnerType::Platform, AccountType::Clearing);
    $revenue = app(EnsureAccount::class)->handle(AccountOwnerType::Platform, AccountType::Revenue);
    $entries = [
        new LedgerEntryData($clearing, EntryDirection::Debit, 50),
        new LedgerEntryData($revenue, EntryDirection::Credit, 50),
    ];

    $first = app(PostLedgerTransaction::class)->handle(LedgerTransactionType::Adjustment, 'test', 9, $entries);
    $second = app(PostLedgerTransaction::class)->handle(LedgerTransactionType::Adjustment, 'test', 9, $entries);

    expect($second->id)->toBe($first->id)
        ->and($first->entries()->count())->toBe(2);
});
