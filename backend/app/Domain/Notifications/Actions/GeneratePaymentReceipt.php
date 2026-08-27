<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Actions;

use App\Domain\Payments\Models\Payment;
use App\Domain\Shared\ValueObjects\Money;
use Illuminate\Support\Facades\Storage;

final readonly class GeneratePaymentReceipt
{
    public function handle(Payment $payment): string
    {
        $html = $this->render($payment);
        Storage::disk('local')->put($this->path($payment), $html);

        return $html;
    }

    public function path(Payment $payment): string
    {
        return "receipts/{$payment->uuid}.html";
    }

    public function render(Payment $payment): string
    {
        $payment->loadMissing(['customer.user', 'order', 'installment']);

        return view('receipts.payment', [
            'payment' => $payment,
            'amount' => Money::fromCents($payment->amount, $payment->currency)->formatted(),
        ])->render();
    }
}
