<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Enums;

enum LedgerTransactionType: string
{
    case PaymentCaptured = 'payment_captured';
    case RefundCompleted = 'refund_completed';
    case FeeCharged = 'fee_charged';
    case Adjustment = 'adjustment';
    case Reversal = 'reversal';
}
