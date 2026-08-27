<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Jobs;

use App\Domain\Notifications\Actions\GeneratePaymentReceipt;
use App\Domain\Notifications\Concerns\RetriesOnQueue;
use App\Domain\Payments\Models\Payment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

final class GeneratePaymentReceiptJob implements ShouldQueue
{
    use Queueable, RetriesOnQueue;

    public function __construct(
        public Payment $payment,
    ) {
        $this->afterCommit();
    }

    public function handle(GeneratePaymentReceipt $generatePaymentReceipt): void
    {
        $generatePaymentReceipt->handle($this->payment);
    }
}
