<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Listeners;

use App\Domain\Notifications\Jobs\GeneratePaymentReceiptJob;
use App\Domain\Notifications\Jobs\NotifyPaymentCaptured;
use App\Domain\Payments\Events\PaymentCaptured;

final class DispatchPaymentCapturedSideEffects
{
    public function handle(PaymentCaptured $event): void
    {
        NotifyPaymentCaptured::dispatch($event->payment);
        GeneratePaymentReceiptJob::dispatch($event->payment);
    }
}
