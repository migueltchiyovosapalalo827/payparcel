<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;
use App\Domain\Auth\Notifications\EmailVerificationCodeNotification;
use Illuminate\Support\Facades\Notification;

it('completes the full flow: register, verify, login, me', function () {
    Notification::fake();

    // 1. Registo
    $this->postJson('/api/v1/auth/register', [
        'name' => 'Miguel Sapalo',
        'email' => 'fluxo@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertCreated();

    $user = User::query()->where('email', 'fluxo@example.com')->firstOrFail();

    // Login antes da verificação é recusado
    $this->postJson('/api/v1/auth/login', [
        'email' => 'fluxo@example.com',
        'password' => 'password123',
    ])->assertForbidden()->assertJsonPath('error.code', 'email_not_verified');

    // 2. Verificação de email
    $code = null;
    Notification::assertSentTo(
        $user,
        EmailVerificationCodeNotification::class,
        function (EmailVerificationCodeNotification $notification) use (&$code): bool {
            $code = $notification->code;

            return true;
        },
    );

    $this->postJson('/api/v1/auth/verify-email', [
        'email' => 'fluxo@example.com',
        'code' => $code,
    ])->assertOk();

    // 3. Login
    $login = $this->postJson('/api/v1/auth/login', [
        'email' => 'fluxo@example.com',
        'password' => 'password123',
    ])->assertOk();

    $token = $login->json('data.token');

    // 4. Me
    $this->withToken($token)
        ->getJson('/api/v1/auth/me')
        ->assertOk()
        ->assertJsonPath('data.email', 'fluxo@example.com')
        ->assertJsonPath('data.email_verified', true);
});
