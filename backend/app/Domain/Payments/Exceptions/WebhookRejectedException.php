<?php

declare(strict_types=1);

namespace App\Domain\Payments\Exceptions;

use App\Domain\Shared\Exceptions\ApiException;

final class WebhookRejectedException extends ApiException
{
    public static function invalidSignature(): self
    {
        return new self('invalid_webhook_signature', 'Assinatura do webhook inválida.', 401);
    }

    public static function staleEvent(): self
    {
        return new self('stale_event', 'Evento demasiado antigo (anti-replay).', 401);
    }

    public static function malformedPayload(): self
    {
        return new self('invalid_payload', 'Payload do webhook inválido.', 400);
    }
}
