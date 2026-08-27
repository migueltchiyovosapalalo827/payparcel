<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;
use App\Domain\Auth\Notifications\ResetPasswordTokenNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

it('sends a reset token and resets the password', function () {
    Notification::fake();

    $user = User::factory()->create(['email' => 'miguel@example.com']);
    $user->createToken('api', ['role:customer']);

    $this->postJson('/api/v1/auth/forgot-password', ['email' => 'miguel@example.com'])
        ->assertOk();

    $token = null;

    Notification::assertSentTo(
        $user,
        ResetPasswordTokenNotification::class,
        function (ResetPasswordTokenNotification $notification) use (&$token): bool {
            $token = $notification->token;

            return true;
        },
    );

    $this->postJson('/api/v1/auth/reset-password', [
        'email' => 'miguel@example.com',
        'token' => $token,
        'password' => 'new-password-123',
        'password_confirmation' => 'new-password-123',
    ])->assertOk();

    $user->refresh();

    expect(Hash::check('new-password-123', $user->password))->toBeTrue()
        ->and($user->tokens()->count())->toBe(0);

    $this->assertDatabaseHas('audit_logs', [
        'user_id' => $user->id,
        'action' => 'PASSWORD_RESET',
    ]);
});

it('returns a generic response for unknown emails', function () {
    Notification::fake();

    $this->postJson('/api/v1/auth/forgot-password', ['email' => 'desconhecido@example.com'])
        ->assertOk();

    Notification::assertNothingSent();
});

it('rejects an invalid reset token', function () {
    User::factory()->create(['email' => 'miguel@example.com']);

    $this->postJson('/api/v1/auth/reset-password', [
        'email' => 'miguel@example.com',
        'token' => 'token-invalido',
        'password' => 'new-password-123',
        'password_confirmation' => 'new-password-123',
    ])->assertUnprocessable()
        ->assertJsonPath('error.code', 'validation_failed');
});
