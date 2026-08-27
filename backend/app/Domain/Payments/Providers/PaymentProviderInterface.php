<?php

declare(strict_types=1);

namespace App\Domain\Payments\Providers;

use App\Domain\Shared\ValueObjects\Money;

interface PaymentProviderInterface
{
    public function name(): string;

    public function authorize(AuthorizePaymentData $data): ProviderPaymentResult;

    public function capture(string $providerReference, Money $amount): ProviderPaymentResult;

    public function refund(string $providerReference, Money $amount): ProviderRefundResult;

    public function getPayment(string $providerReference): ProviderPaymentResult;

    public function verifyWebhookSignature(string $payload, string $signature): bool;
}
