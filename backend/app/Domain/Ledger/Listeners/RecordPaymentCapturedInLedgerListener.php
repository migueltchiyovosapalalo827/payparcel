<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Listeners;

use App\Domain\Ledger\Actions\RecordPaymentCapturedInLedger;
use App\Domain\Payments\Events\PaymentCaptured;

final readonly class RecordPaymentCapturedInLedgerListener
{
    public function __construct(
        private RecordPaymentCapturedInLedger $recordPaymentCapturedInLedger,
    ) {}

    public function handle(PaymentCaptured $event): void
    {
        $this->recordPaymentCapturedInLedger->handle($event->payment);
    }
}
