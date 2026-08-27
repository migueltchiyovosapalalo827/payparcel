<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Listeners;

use App\Domain\Notifications\Jobs\NotifyRefundCompleted;
use App\Domain\Refunds\Events\RefundCompleted;

final class DispatchRefundCompletedSideEffects
{
    public function handle(RefundCompleted $event): void
    {
        NotifyRefundCompleted::dispatch($event->refund);
    }
}
