<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Mail;

use App\Domain\Refunds\Models\Refund;
use App\Domain\Shared\ValueObjects\Money;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

final class RefundCompletedMail extends Mailable
{
    public function __construct(
        public Refund $refund,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'PayParcel — Reembolso concluído');
    }

    public function content(): Content
    {
        $this->refund->loadMissing('payment.order');

        return new Content(
            markdown: 'mail.refund-completed',
            with: [
                'amount' => Money::fromCents($this->refund->amount, $this->refund->currency)->formatted(),
                'reference' => $this->refund->payment?->order?->reference,
            ],
        );
    }
}
