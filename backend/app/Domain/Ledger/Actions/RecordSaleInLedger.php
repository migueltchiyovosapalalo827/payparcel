<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Actions;

use App\Domain\Ledger\DTOs\LedgerEntryData;
use App\Domain\Ledger\Enums\AccountOwnerType;
use App\Domain\Ledger\Enums\AccountType;
use App\Domain\Ledger\Enums\EntryDirection;
use App\Domain\Ledger\Enums\LedgerTransactionType;
use App\Domain\Ledger\Models\LedgerTransaction;
use App\Domain\Ledger\Services\CommissionCalculator;
use App\Domain\Orders\Models\Order;
use App\Domain\Shared\Exceptions\BusinessRuleException;

/**
 * Reconhecimento da venda (doc 05 §5.2): débito no receivable do cliente,
 * crédito no payable do merchant e na revenue da plataforma (comissão).
 */
final readonly class RecordSaleInLedger
{
    public function __construct(
        private EnsureAccount $ensureAccount,
        private PostLedgerTransaction $postLedgerTransaction,
        private CommissionCalculator $commissionCalculator,
    ) {}

    public function handle(Order $order): LedgerTransaction
    {
        $merchant = $order->merchant;
        $customer = $order->customer;

        if ($merchant === null || $customer === null) {
            throw new BusinessRuleException('order_accounts_missing', 'A compra não tem cliente ou loja associados.', 500);
        }

        $currency = $order->currency;
        $total = $order->total;
        $fee = $this->commissionCalculator->fee($total, (string) $merchant->commission_rate);
        $payable = $total - $fee;

        $receivable = $this->ensureAccount->handle(AccountOwnerType::Customer, AccountType::Receivable, $customer->id, $currency);
        $merchantPayable = $this->ensureAccount->handle(AccountOwnerType::Merchant, AccountType::Payable, $merchant->id, $currency);
        $revenue = $this->ensureAccount->handle(AccountOwnerType::Platform, AccountType::Revenue, null, $currency);

        $entries = [
            new LedgerEntryData($receivable, EntryDirection::Debit, $total, $currency),
        ];

        if ($payable > 0) {
            $entries[] = new LedgerEntryData($merchantPayable, EntryDirection::Credit, $payable, $currency);
        }

        if ($fee > 0) {
            $entries[] = new LedgerEntryData($revenue, EntryDirection::Credit, $fee, $currency);
        }

        return $this->postLedgerTransaction->handle(
            type: LedgerTransactionType::FeeCharged,
            referenceType: 'order',
            referenceId: $order->id,
            entries: $entries,
            description: "Reconhecimento da venda {$order->reference}",
        );
    }
}
