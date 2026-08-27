<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Push;

use App\Domain\Auth\Models\User;
use App\Domain\Notifications\Contracts\PushSender;
use App\Domain\Notifications\Models\PushSubscription;
use Illuminate\Support\Facades\Log;

/**
 * As subscriptions VAPID são persistidas; a entrega HTTP fica para um
 * cliente Web Push quando o stack (Guzzle 8) tiver um adapter estável.
 * A PWA continua a pedir permissão e a guardar o endpoint.
 */
final class WebPushSender implements PushSender
{
    /** @param  array<string, mixed>  $payload */
    public function sendToUser(User $user, string $title, string $body, array $payload = []): void
    {
        $count = PushSubscription::query()->where('user_id', $user->id)->count();

        if ($count === 0) {
            return;
        }

        Log::info('push.notification', [
            'user_id' => $user->id,
            'title' => $title,
            'body' => $body,
            'subscriptions' => $count,
            'payload' => $payload,
        ]);
    }
}
