<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Actions;

use App\Domain\Installments\Enums\InstallmentStatus;
use App\Domain\Installments\Models\InstallmentPlan;
use App\Domain\Ledger\Enums\EntryDirection;
use App\Domain\Ledger\Enums\LedgerTransactionType;
use App\Domain\Ledger\Models\LedgerTransaction;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;

final readonly class ReconcileLedger
{
    /**
     * @return array{
     *     balanced: bool,
     *     captured_payments_missing_ledger: list<array{uuid: string, amount: int}>,
     *     unbalanced_transactions: list<array{uuid: string, debits: int, credits: int}>,
     *     installment_payment_mismatches: list<array{order_reference: string, installments_paid: int, payments_captured: int}>
     * }
     */
    public function handle(): array
    {
        $missing = $this->capturedPaymentsMissingLedger();
        $unbalanced = $this->unbalancedTransactions();
        $mismatches = $this->installmentPaymentMismatches();

        return [
            'balanced' => $missing === [] && $unbalanced === [] && $mismatches === [],
            'captured_payments_missing_ledger' => $missing,
            'unbalanced_transactions' => $unbalanced,
            'installment_payment_mismatches' => $mismatches,
        ];
    }

    /**
     * @return list<array{uuid: string, amount: int}>
     */
    private function capturedPaymentsMissingLedger(): array
    {
        $captured = Payment::query()
            ->where('status', PaymentStatus::Captured)
            ->get(['id', 'uuid', 'amount']);

        $postedIds = LedgerTransaction::query()
            ->where('type', LedgerTransactionType::PaymentCaptured)
            ->where('reference_type', 'payment')
            ->pluck('reference_id');

        $missing = [];

        foreach ($captured as $payment) {
            if ($postedIds->contains($payment->id)) {
                continue;
            }

            $missing[] = [
                'uuid' => $payment->uuid,
                'amount' => $payment->amount,
            ];
        }

        return $missing;
    }

    /**
     * @return list<array{uuid: string, debits: int, credits: int}>
     */
    private function unbalancedTransactions(): array
    {
        $unbalanced = [];

        LedgerTransaction::query()->with('entries')->orderBy('id')->each(function (LedgerTransaction $transaction) use (&$unbalanced): void {
            $debits = $transaction->entries
                ->where('direction', EntryDirection::Debit)
                ->sum('amount');
            $credits = $transaction->entries
                ->where('direction', EntryDirection::Credit)
                ->sum('amount');

            if ($debits !== $credits) {
                $unbalanced[] = [
                    'uuid' => $transaction->uuid,
                    'debits' => (int) $debits,
                    'credits' => (int) $credits,
                ];
            }
        });

        return $unbalanced;
    }

    /**
     * @return list<array{order_reference: string, installments_paid: int, payments_captured: int}>
     */
    private function installmentPaymentMismatches(): array
    {
        $mismatches = [];

        InstallmentPlan::query()->with('order', 'installments')->orderBy('id')->each(function (InstallmentPlan $plan) use (&$mismatches): void {
            $paid = (int) $plan->installments
                ->where('status', InstallmentStatus::Paid)
                ->sum('amount');

            $orderId = $plan->order_id;
            $captured = (int) Payment::query()
                ->where('order_id', $orderId)
                ->where('status', PaymentStatus::Captured)
                ->sum('amount');

            if ($paid !== $captured) {
                $order = $plan->order;

                $mismatches[] = [
                    'order_reference' => $order !== null ? $order->reference : (string) $orderId,
                    'installments_paid' => $paid,
                    'payments_captured' => $captured,
                ];
            }
        });

        return $mismatches;
    }
}
