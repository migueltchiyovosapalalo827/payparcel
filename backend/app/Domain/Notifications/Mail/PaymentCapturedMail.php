<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Mail;

use App\Domain\Payments\Models\Payment;
use App\Domain\Shared\ValueObjects\Money;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

final class PaymentCapturedMail extends Mailable
{
    public function __construct(
        public Payment $payment,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'PayParcel — Pagamento confirmado');
    }

    public function content(): Content
    {
        $this->payment->loadMissing(['order', 'installment']);

        return new Content(
            markdown: 'mail.payment-captured',
            with: [
                'amount' => Money::fromCents($this->payment->amount, $this->payment->currency)->formatted(),
                'reference' => $this->payment->order?->reference,
                'installmentNumber' => $this->payment->installment?->number,
            ],
        );
    }
}
