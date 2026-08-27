<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Jobs;

use App\Domain\Notifications\Actions\NotifyUser;
use App\Domain\Notifications\Concerns\RetriesOnQueue;
use App\Domain\Notifications\Enums\NotificationType;
use App\Domain\Notifications\Mail\RefundCompletedMail;
use App\Domain\Refunds\Models\Refund;
use App\Domain\Shared\ValueObjects\Money;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

final class NotifyRefundCompleted implements ShouldQueue
{
    use Queueable, RetriesOnQueue;

    public function __construct(
        public Refund $refund,
    ) {
        $this->afterCommit();
    }

    public function handle(NotifyUser $notifyUser): void
    {
        $refund = $this->refund->loadMissing(['payment.customer.user', 'payment.order']);
        $user = $refund->payment?->customer?->user;

        if ($user === null) {
            return;
        }

        $amount = Money::fromCents($refund->amount, $refund->currency)->formatted();

        $notifyUser->handle(
            user: $user,
            type: NotificationType::RefundCompleted,
            title: 'Reembolso concluído',
            body: "O reembolso de {$amount} foi concluído.",
            data: [
                'dedupe_key' => "refund.completed:{$refund->uuid}",
                'refund_uuid' => $refund->uuid,
                'payment_uuid' => $refund->payment?->uuid,
            ],
            mail: new RefundCompletedMail($refund),
        );
    }
}
