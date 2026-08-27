<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Contracts;

use App\Domain\Auth\Models\User;

interface PushSender
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function sendToUser(User $user, string $title, string $body, array $payload = []): void;
}
