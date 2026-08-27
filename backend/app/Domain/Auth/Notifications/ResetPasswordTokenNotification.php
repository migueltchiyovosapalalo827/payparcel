<?php

declare(strict_types=1);

namespace App\Domain\Auth\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class ResetPasswordTokenNotification extends Notification
{
    public function __construct(
        public readonly string $token,
    ) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('PayParcel — Recuperação de password')
            ->greeting('Olá!')
            ->line('Recebemos um pedido para repor a password da tua conta PayParcel.')
            ->line("Token de recuperação: **{$this->token}**")
            ->line('O token expira em 60 minutos.')
            ->line('Se não fizeste este pedido, ignora este email.');
    }
}
