<?php

declare(strict_types=1);

namespace App\Domain\Payments\Events;

use App\Domain\Payments\Models\Payment;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class PaymentCaptured
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Payment $payment,
    ) {}
}
