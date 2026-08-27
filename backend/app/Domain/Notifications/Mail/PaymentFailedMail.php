<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Mail;

use App\Domain\Payments\Models\Payment;
use App\Domain\Shared\ValueObjects\Money;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

final class PaymentFailedMail extends Mailable
{
    public function __construct(
        public Payment $payment,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'PayParcel — Pagamento falhado');
    }

    public function content(): Content
    {
        $this->payment->loadMissing(['order']);

        return new Content(
            markdown: 'mail.payment-failed',
            with: [
                'amount' => Money::fromCents($this->payment->amount, $this->payment->currency)->formatted(),
                'reference' => $this->payment->order?->reference,
                'reason' => $this->payment->failure_reason ?? 'Cobrança recusada pelo provider.',
            ],
        );
    }
}
