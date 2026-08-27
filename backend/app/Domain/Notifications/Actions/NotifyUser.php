<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Actions;

use App\Domain\Auth\Models\User;
use App\Domain\Notifications\Contracts\PushSender;
use App\Domain\Notifications\Enums\NotificationChannel;
use App\Domain\Notifications\Enums\NotificationType;
use App\Domain\Notifications\Models\Notification;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Cria o registo in-app e envia o email. Idempotente por (user, type, channel, dedupe_key)
 * para retries de jobs não duplicarem o centro de notificações.
 */
final readonly class NotifyUser
{
    public function __construct(
        private PushSender $pushSender,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(
        User $user,
        NotificationType $type,
        string $title,
        string $body,
        array $data,
        Mailable $mail,
    ): void {
        $this->upsert($user, $type, NotificationChannel::InApp, $title, $body, $data);

        $email = $this->upsert($user, $type, NotificationChannel::Email, $title, $body, $data);

        if ($email->sent_at !== null) {
            return;
        }

        Mail::to($user->email)->send($mail);

        $email->sent_at = now();
        $email->save();

        $this->sendPush($user, $title, $body, $data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function sendPush(User $user, string $title, string $body, array $data): void
    {
        try {
            $this->pushSender->sendToUser($user, $title, $body, $data);
        } catch (Throwable) {
            // Falha de push não bloqueia email nem o job de notificação.
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function upsert(
        User $user,
        NotificationType $type,
        NotificationChannel $channel,
        string $title,
        string $body,
        array $data,
    ): Notification {
        $existing = Notification::query()
            ->where('user_id', $user->id)
            ->where('type', $type)
            ->where('channel', $channel)
            ->where('data->dedupe_key', $data['dedupe_key'] ?? null)
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        return Notification::query()->create([
            'user_id' => $user->id,
            'type' => $type,
            'channel' => $channel,
            'title' => $title,
            'body' => $body,
            'data' => $data,
            'created_at' => now(),
        ]);
    }
}
