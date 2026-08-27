<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Actions;

use App\Domain\Ledger\DTOs\LedgerEntryData;
use App\Domain\Ledger\Enums\AccountOwnerType;
use App\Domain\Ledger\Enums\AccountType;
use App\Domain\Ledger\Enums\EntryDirection;
use App\Domain\Ledger\Enums\LedgerTransactionType;
use App\Domain\Ledger\Models\LedgerTransaction;
use App\Domain\Refunds\Models\Refund;
use App\Domain\Shared\Exceptions\BusinessRuleException;

/**
 * Estorno do pagamento (doc 05 §5.2): débito no receivable do cliente,
 * crédito na clearing da plataforma.
 */
final readonly class RecordRefundInLedger
{
    public function __construct(
        private EnsureAccount $ensureAccount,
        private PostLedgerTransaction $postLedgerTransaction,
    ) {}

    public function handle(Refund $refund): LedgerTransaction
    {
        $payment = $refund->payment;
        $customer = $payment?->customer;

        if ($payment === null || $customer === null) {
            throw new BusinessRuleException('refund_accounts_missing', 'O reembolso não tem pagamento ou cliente associados.', 500);
        }

        $currency = $refund->currency;
        $receivable = $this->ensureAccount->handle(AccountOwnerType::Customer, AccountType::Receivable, $customer->id, $currency);
        $clearing = $this->ensureAccount->handle(AccountOwnerType::Platform, AccountType::Clearing, null, $currency);

        return $this->postLedgerTransaction->handle(
            type: LedgerTransactionType::RefundCompleted,
            referenceType: 'refund',
            referenceId: $refund->id,
            entries: [
                new LedgerEntryData($receivable, EntryDirection::Debit, $refund->amount, $currency),
                new LedgerEntryData($clearing, EntryDirection::Credit, $refund->amount, $currency),
            ],
            description: "Reembolso {$refund->uuid}",
        );
    }
}
