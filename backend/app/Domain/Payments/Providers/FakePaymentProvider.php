<?php

declare(strict_types=1);

namespace App\Domain\Payments\Providers;

use App\Domain\Shared\ValueObjects\Money;
use Illuminate\Support\Str;

/**
 * Provider simulado (05-dominio-financeiro.md §8). Comportamento determinado
 * pelos últimos 4 dígitos do token de teste:
 *
 *   4242 → sucesso imediato (captured)
 *   0002 → recusado (insufficient_funds)
 *   0341 → autoriza mas falha na captura
 *   9995 → fica pending; sucesso chega depois por webhook
 *
 * Webhooks são assinados com HMAC-SHA256 (header X-Provider-Signature).
 */
final readonly class FakePaymentProvider implements PaymentProviderInterface
{
    public const NAME = 'fake';

    public function __construct(
        private string $webhookSecret,
    ) {}

    public function name(): string
    {
        return self::NAME;
    }

    public function authorize(AuthorizePaymentData $data): ProviderPaymentResult
    {
        $lastFour = substr($data->providerToken, -4);
        $reference = sprintf('pay_fake_%s_%s', $lastFour, Str::uuid()->toString());

        return match ($lastFour) {
            '0002' => new ProviderPaymentResult(
                status: ProviderPaymentStatus::Failed,
                providerReference: $reference,
                errorCode: 'insufficient_funds',
                errorMessage: 'O cartão não tem fundos suficientes.',
                raw: ['reference' => $reference, 'card' => $lastFour],
            ),
            '0341' => new ProviderPaymentResult(
                status: ProviderPaymentStatus::Authorized,
                providerReference: $reference,
                raw: ['reference' => $reference, 'card' => $lastFour],
            ),
            '9995' => new ProviderPaymentResult(
                status: ProviderPaymentStatus::Pending,
                providerReference: $reference,
                raw: ['reference' => $reference, 'card' => $lastFour],
            ),
            default => new ProviderPaymentResult(
                status: ProviderPaymentStatus::Captured,
                providerReference: $reference,
                raw: ['reference' => $reference, 'card' => $lastFour],
            ),
        };
    }

    public function capture(string $providerReference, Money $amount): ProviderPaymentResult
    {
        if (str_contains($providerReference, '_0341_')) {
            return new ProviderPaymentResult(
                status: ProviderPaymentStatus::Failed,
                providerReference: $providerReference,
                errorCode: 'capture_failed',
                errorMessage: 'A captura foi recusada pelo emissor.',
            );
        }

        return new ProviderPaymentResult(
            status: ProviderPaymentStatus::Captured,
            providerReference: $providerReference,
        );
    }

    public function refund(string $providerReference, Money $amount): ProviderRefundResult
    {
        return new ProviderRefundResult(
            succeeded: true,
            providerReference: sprintf('re_fake_%s', Str::uuid()->toString()),
        );
    }

    public function getPayment(string $providerReference): ProviderPaymentResult
    {
        $status = str_contains($providerReference, '_0002_')
            ? ProviderPaymentStatus::Failed
            : ProviderPaymentStatus::Captured;

        return new ProviderPaymentResult(status: $status, providerReference: $providerReference);
    }

    public function verifyWebhookSignature(string $payload, string $signature): bool
    {
        return hash_equals($this->sign($payload), $signature);
    }

    public function sign(string $payload): string
    {
        return hash_hmac('sha256', $payload, $this->webhookSecret);
    }

    /**
     * Constrói um evento de webhook assinado (usado pelo simulador e testes).
     *
     * @param  array<string, mixed>  $data
     * @return array{payload: string, signature: string}
     */
    public function buildWebhookEvent(string $eventType, array $data, ?string $eventId = null, ?string $occurredAt = null): array
    {
        $payload = json_encode([
            'event_id' => $eventId ?? 'evt_'.Str::uuid()->toString(),
            'event_type' => $eventType,
            'occurred_at' => $occurredAt ?? now()->toIso8601String(),
            'data' => $data,
        ], JSON_THROW_ON_ERROR);

        return [
            'payload' => $payload,
            'signature' => $this->sign($payload),
        ];
    }
}
