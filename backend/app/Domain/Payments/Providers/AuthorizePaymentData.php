<?php

declare(strict_types=1);

namespace App\Domain\Payments\Providers;

use App\Domain\Shared\ValueObjects\Money;

final readonly class AuthorizePaymentData
{
    public function __construct(
        public string $providerToken,
        public Money $amount,
        public string $reference,
    ) {}
}
