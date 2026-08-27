<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Actions;

use App\Domain\Auth\Models\User;
use App\Domain\Notifications\Models\PushSubscription;

final readonly class SubscribeToPush
{
    public function handle(User $user, string $endpoint, string $p256dh, string $auth): PushSubscription
    {
        return PushSubscription::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'endpoint_hash' => hash('sha256', $endpoint),
            ],
            [
                'endpoint' => $endpoint,
                'p256dh' => $p256dh,
                'auth' => $auth,
            ],
        );
    }
}
