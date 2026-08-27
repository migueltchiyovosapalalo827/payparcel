<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Listeners;

use App\Domain\Notifications\Jobs\NotifyPaymentFailed;
use App\Domain\Payments\Events\PaymentFailed;

final class DispatchPaymentFailedSideEffects
{
    public function handle(PaymentFailed $event): void
    {
        NotifyPaymentFailed::dispatch($event->payment);
    }
}
