<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Jobs;

use App\Domain\Installments\Models\Installment;
use App\Domain\Notifications\Actions\NotifyUser;
use App\Domain\Notifications\Concerns\RetriesOnQueue;
use App\Domain\Notifications\Enums\NotificationType;
use App\Domain\Notifications\Mail\InstallmentDueSoonMail;
use App\Domain\Shared\ValueObjects\Money;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

final class NotifyInstallmentDue implements ShouldQueue
{
    use Queueable, RetriesOnQueue;

    public function __construct(
        public Installment $installment,
        public int $days,
    ) {
        $this->afterCommit();
    }

    public function handle(NotifyUser $notifyUser): void
    {
        $installment = $this->installment->loadMissing(['plan.order.customer.user']);
        $user = $installment->plan?->order?->customer?->user;

        if ($user === null) {
            return;
        }

        $currency = $installment->plan?->order->currency ?? 'EUR';
        $amount = Money::fromCents($installment->amount, $currency)->formatted();
        $title = $this->days === 1
            ? 'Prestação vence amanhã'
            : "Prestação a vencer em {$this->days} dias";

        $notifyUser->handle(
            user: $user,
            type: NotificationType::InstallmentDueSoon,
            title: $title,
            body: "A prestação {$installment->number} de {$amount} vence em {$installment->due_date->toDateString()}.",
            data: [
                'dedupe_key' => "installment.due_soon:{$installment->uuid}:d{$this->days}",
                'installment_uuid' => $installment->uuid,
                'days' => $this->days,
            ],
            mail: new InstallmentDueSoonMail($installment, $this->days),
        );
    }
}
