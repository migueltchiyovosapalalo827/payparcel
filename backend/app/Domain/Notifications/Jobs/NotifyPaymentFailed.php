<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Jobs;

use App\Domain\Notifications\Actions\NotifyUser;
use App\Domain\Notifications\Concerns\RetriesOnQueue;
use App\Domain\Notifications\Enums\NotificationType;
use App\Domain\Notifications\Mail\PaymentFailedMail;
use App\Domain\Payments\Models\Payment;
use App\Domain\Shared\ValueObjects\Money;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

final class NotifyPaymentFailed implements ShouldQueue
{
    use Queueable, RetriesOnQueue;

    public function __construct(
        public Payment $payment,
    ) {
        $this->afterCommit();
    }

    public function handle(NotifyUser $notifyUser): void
    {
        $payment = $this->payment->loadMissing(['customer.user', 'order']);
        $user = $payment->customer?->user;

        if ($user === null) {
            return;
        }

        $amount = Money::fromCents($payment->amount, $payment->currency)->formatted();
        $reason = $payment->failure_reason ?? 'Cobrança recusada pelo provider.';

        $notifyUser->handle(
            user: $user,
            type: NotificationType::PaymentFailed,
            title: 'Pagamento falhado',
            body: "Não foi possível cobrar {$amount}. {$reason}",
            data: [
                'dedupe_key' => "payment.failed:{$payment->uuid}",
                'payment_uuid' => $payment->uuid,
                'order_uuid' => $payment->order?->uuid,
            ],
            mail: new PaymentFailedMail($payment),
        );
    }
}
