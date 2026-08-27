<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Push;

use App\Domain\Auth\Models\User;
use App\Domain\Notifications\Contracts\PushSender;

/**
 * Usado em testes e quando as chaves VAPID não estão configuradas.
 */
final class NullPushSender implements PushSender
{
    /** @param  array<string, mixed>  $payload */
    public function sendToUser(User $user, string $title, string $body, array $payload = []): void
    {
        // Intencionalmente vazio: o envio real exige VAPID (WebPushSender).
    }
}
