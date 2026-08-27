<?php

declare(strict_types=1);

namespace App\Domain\Payments\Providers;

final readonly class ProviderPaymentResult
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public ProviderPaymentStatus $status,
        public ?string $providerReference = null,
        public ?string $errorCode = null,
        public ?string $errorMessage = null,
        public array $raw = [],
    ) {}
}
