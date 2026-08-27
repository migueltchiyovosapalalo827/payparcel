<?php

declare(strict_types=1);

namespace App\Domain\Payments\Actions;

use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Enums\WebhookStatus;
use App\Domain\Payments\Exceptions\WebhookRejectedException;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\Webhook;
use App\Domain\Payments\Providers\PaymentProviderInterface;
use App\Domain\Refunds\Actions\CompleteRefund;
use App\Domain\Refunds\Actions\FailRefund;
use App\Domain\Refunds\Enums\RefundStatus;
use App\Domain\Refunds\Models\Refund;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Throwable;

/**
 * Fluxo documentado em 05-dominio-financeiro.md §4.1:
 * assinatura inválida → 401 sem persistir; UNIQUE(provider, event_id)
 * garante 1 só efeito por evento; falha de processamento fica reprocessável.
 */
final readonly class ProcessProviderWebhook
{
    public function __construct(
        private PaymentProviderInterface $provider,
        private CapturePayment $capturePayment,
        private FailPayment $failPayment,
        private CompleteRefund $completeRefund,
        private FailRefund $failRefund,
    ) {}

    /**
     * @return array{duplicate: bool, status: WebhookStatus}
     */
    public function handle(string $rawPayload, ?string $signature): array
    {
        if ($signature === null || ! $this->provider->verifyWebhookSignature($rawPayload, $signature)) {
            throw WebhookRejectedException::invalidSignature();
        }

        $event = $this->decode($rawPayload);

        $toleranceMinutes = (int) config('payparcel.webhook_tolerance_minutes', 5);

        if ($event['occurred_at']->lt(now()->subMinutes($toleranceMinutes))) {
            throw WebhookRejectedException::staleEvent();
        }

        try {
            $webhook = Webhook::create([
                'provider' => $this->provider->name(),
                'event_id' => $event['event_id'],
                'event_type' => $event['event_type'],
                'payload' => $event['data'],
                'signature' => $signature,
                'status' => WebhookStatus::Received,
            ]);
        } catch (UniqueConstraintViolationException) {
            // UNIQUE(provider, event_id): entrega repetida — sem novo efeito.
            return ['duplicate' => true, 'status' => WebhookStatus::Processed];
        }

        try {
            $status = $this->process($webhook);

            $webhook->status = $status;
            $webhook->processed_at = now();
            $webhook->save();
        } catch (Throwable $e) {
            $webhook->status = WebhookStatus::Failed;
            $webhook->error_message = $e->getMessage();
            $webhook->save();
        }

        return ['duplicate' => false, 'status' => $webhook->status];
    }

    public function process(Webhook $webhook): WebhookStatus
    {
        $reference = $webhook->payload['provider_reference']
            ?? $webhook->payload['payment_reference']
            ?? $webhook->payload['refund_reference']
            ?? null;

        if (! is_string($reference) || $reference === '') {
            return WebhookStatus::Ignored;
        }

        if (in_array($webhook->event_type, ['refund.succeeded', 'refund.failed'], true)) {
            return $this->processRefund($webhook, $reference);
        }

        $payment = Payment::query()
            ->where('provider', $webhook->provider)
            ->where('provider_reference', $reference)
            ->first();

        if ($payment === null) {
            return WebhookStatus::Ignored;
        }

        switch ($webhook->event_type) {
            case 'payment.succeeded':
                if ($payment->status === PaymentStatus::Captured) {
                    return WebhookStatus::Processed; // já capturado — sem novo efeito
                }

                $this->capturePayment->handle($payment, $webhook->payload);

                return WebhookStatus::Processed;

            case 'payment.failed':
                if ($payment->status->isFinal() || $payment->status === PaymentStatus::Captured) {
                    return WebhookStatus::Processed;
                }

                $errorCode = $webhook->payload['error_code'] ?? null;
                $errorMessage = $webhook->payload['error_message'] ?? null;

                $this->failPayment->handle(
                    $payment,
                    is_string($errorCode) ? $errorCode : null,
                    is_string($errorMessage) ? $errorMessage : null,
                    $webhook->payload,
                );

                return WebhookStatus::Processed;

            default:
                return WebhookStatus::Ignored;
        }
    }

    private function processRefund(Webhook $webhook, string $reference): WebhookStatus
    {
        $refund = Refund::query()
            ->where('provider_reference', $reference)
            ->first();

        if ($refund === null) {
            return WebhookStatus::Ignored;
        }

        if ($webhook->event_type === 'refund.succeeded') {
            if ($refund->status === RefundStatus::Completed) {
                return WebhookStatus::Processed;
            }

            $this->completeRefund->handle($refund);

            return WebhookStatus::Processed;
        }

        if ($refund->status->isFinal()) {
            return WebhookStatus::Processed;
        }

        $this->failRefund->handle($refund);

        return WebhookStatus::Processed;
    }

    /**
     * @return array{event_id: string, event_type: string, occurred_at: CarbonImmutable, data: array<string, mixed>}
     */
    private function decode(string $rawPayload): array
    {
        try {
            /** @var mixed $decoded */
            $decoded = json_decode($rawPayload, true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            throw WebhookRejectedException::malformedPayload();
        }

        if (! is_array($decoded)
            || ! is_string($decoded['event_id'] ?? null)
            || ! is_string($decoded['event_type'] ?? null)
        ) {
            throw WebhookRejectedException::malformedPayload();
        }

        $occurredAtRaw = $decoded['occurred_at'] ?? $decoded['created_at'] ?? null;

        if (! is_string($occurredAtRaw)) {
            throw WebhookRejectedException::malformedPayload();
        }

        try {
            $occurredAt = CarbonImmutable::parse($occurredAtRaw);
        } catch (Throwable) {
            throw WebhookRejectedException::malformedPayload();
        }

        $data = $decoded['data'] ?? [];

        return [
            'event_id' => $decoded['event_id'],
            'event_type' => $decoded['event_type'],
            'occurred_at' => $occurredAt,
            'data' => is_array($data) ? $data : [],
        ];
    }
}
