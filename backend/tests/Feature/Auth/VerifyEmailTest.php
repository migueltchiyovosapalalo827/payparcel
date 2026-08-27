<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;
use App\Domain\Auth\Notifications\EmailVerificationCodeNotification;
use Illuminate\Support\Facades\Notification;

function registerAndCaptureCode(string $email): string
{
    Notification::fake();

    test()->postJson('/api/v1/auth/register', [
        'name' => 'Cliente Teste',
        'email' => $email,
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertCreated();

    $user = User::query()->where('email', $email)->firstOrFail();
    $code = null;

    Notification::assertSentTo(
        $user,
        EmailVerificationCodeNotification::class,
        function (EmailVerificationCodeNotification $notification) use (&$code): bool {
            $code = $notification->code;

            return true;
        },
    );

    assert($code !== null);

    return $code;
}

it('verifies the email with a valid code and activates the customer', function () {
    $code = registerAndCaptureCode('cliente@example.com');

    $response = $this->postJson('/api/v1/auth/verify-email', [
        'email' => 'cliente@example.com',
        'code' => $code,
    ]);

    $response->assertOk()->assertJsonPath('data.email_verified', true);

    $user = User::query()->where('email', 'cliente@example.com')->firstOrFail();

    expect($user->hasVerifiedEmail())->toBeTrue()
        ->and($user->customer?->status->value)->toBe('active');

    $this->assertDatabaseHas('audit_logs', [
        'user_id' => $user->id,
        'action' => 'EMAIL_VERIFIED',
    ]);
});

it('rejects an invalid verification code', function () {
    registerAndCaptureCode('cliente@example.com');

    $response = $this->postJson('/api/v1/auth/verify-email', [
        'email' => 'cliente@example.com',
        'code' => '000000',
    ]);

    $response->assertUnprocessable()
        ->assertJsonPath('error.code', 'invalid_verification_code');

    $user = User::query()->where('email', 'cliente@example.com')->firstOrFail();

    expect($user->hasVerifiedEmail())->toBeFalse();
});
