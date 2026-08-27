<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Mail;

use App\Domain\Installments\Models\Installment;
use App\Domain\Shared\ValueObjects\Money;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

final class InstallmentDueSoonMail extends Mailable
{
    public function __construct(
        public Installment $installment,
        public int $days,
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->days === 1
            ? 'PayParcel — Prestação vence amanhã'
            : "PayParcel — Prestação a vencer em {$this->days} dias";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        $this->installment->loadMissing('plan.order');

        return new Content(
            markdown: 'mail.installment-due-soon',
            with: [
                'amount' => Money::fromCents($this->installment->amount, $this->installment->plan?->order->currency ?? 'EUR')->formatted(),
                'days' => $this->days,
                'dueDate' => $this->installment->due_date->toDateString(),
                'number' => $this->installment->number,
                'reference' => $this->installment->plan?->order?->reference,
            ],
        );
    }
}
