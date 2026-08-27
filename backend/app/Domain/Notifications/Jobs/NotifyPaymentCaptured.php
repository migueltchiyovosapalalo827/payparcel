<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Jobs;

use App\Domain\Notifications\Actions\NotifyUser;
use App\Domain\Notifications\Concerns\RetriesOnQueue;
use App\Domain\Notifications\Enums\NotificationType;
use App\Domain\Notifications\Mail\PaymentCapturedMail;
use App\Domain\Payments\Models\Payment;
use App\Domain\Shared\ValueObjects\Money;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

final class NotifyPaymentCaptured implements ShouldQueue
{
    use Queueable, RetriesOnQueue;

    public function __construct(
        public Payment $payment,
    ) {
        $this->afterCommit();
    }

    public function handle(NotifyUser $notifyUser): void
    {
        $payment = $this->payment->loadMissing(['customer.user', 'order', 'installment']);
        $user = $payment->customer?->user;

        if ($user === null) {
            return;
        }

        $amount = Money::fromCents($payment->amount, $payment->currency)->formatted();

        $notifyUser->handle(
            user: $user,
            type: NotificationType::PaymentCaptured,
            title: 'Pagamento confirmado',
            body: "O pagamento de {$amount} foi confirmado.",
            data: [
                'dedupe_key' => "payment.captured:{$payment->uuid}",
                'payment_uuid' => $payment->uuid,
                'order_uuid' => $payment->order?->uuid,
            ],
            mail: new PaymentCapturedMail($payment),
        );
    }
}
