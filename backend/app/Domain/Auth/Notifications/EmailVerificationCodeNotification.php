<?php

declare(strict_types=1);

namespace App\Domain\Auth\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class EmailVerificationCodeNotification extends Notification
{
    public function __construct(
        public readonly string $code,
    ) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('PayParcel — Verifica o teu email')
            ->greeting('Olá!')
            ->line('Usa o código abaixo para verificar o teu email no PayParcel.')
            ->line("Código de verificação: **{$this->code}**")
            ->line('O código expira em 30 minutos.')
            ->line('Se não criaste esta conta, ignora este email.');
    }
}
