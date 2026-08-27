<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Actions;

use App\Domain\Ledger\DTOs\LedgerEntryData;
use App\Domain\Ledger\Enums\AccountOwnerType;
use App\Domain\Ledger\Enums\AccountType;
use App\Domain\Ledger\Enums\EntryDirection;
use App\Domain\Ledger\Enums\LedgerTransactionType;
use App\Domain\Ledger\Models\LedgerTransaction;
use App\Domain\Payments\Models\Payment;
use App\Domain\Shared\Exceptions\BusinessRuleException;

/**
 * Prestação paga (doc 05 §5.2): débito na clearing da plataforma,
 * crédito no receivable do cliente.
 */
final readonly class RecordPaymentCapturedInLedger
{
    public function __construct(
        private EnsureAccount $ensureAccount,
        private PostLedgerTransaction $postLedgerTransaction,
        private RecordSaleInLedger $recordSaleInLedger,
    ) {}

    public function handle(Payment $payment): LedgerTransaction
    {
        $order = $payment->order;
        $customer = $payment->customer;

        if ($order === null || $customer === null) {
            throw new BusinessRuleException('payment_accounts_missing', 'O pagamento não tem compra ou cliente associados.', 500);
        }

        $this->recordSaleInLedger->handle($order);

        $currency = $payment->currency;
        $clearing = $this->ensureAccount->handle(AccountOwnerType::Platform, AccountType::Clearing, null, $currency);
        $receivable = $this->ensureAccount->handle(AccountOwnerType::Customer, AccountType::Receivable, $customer->id, $currency);

        return $this->postLedgerTransaction->handle(
            type: LedgerTransactionType::PaymentCaptured,
            referenceType: 'payment',
            referenceId: $payment->id,
            entries: [
                new LedgerEntryData($clearing, EntryDirection::Debit, $payment->amount, $currency),
                new LedgerEntryData($receivable, EntryDirection::Credit, $payment->amount, $currency),
            ],
            description: "Captura do pagamento {$payment->uuid}",
        );
    }
}
