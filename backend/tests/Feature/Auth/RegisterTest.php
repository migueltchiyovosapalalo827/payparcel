<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;
use App\Domain\Auth\Notifications\EmailVerificationCodeNotification;
use Illuminate\Support\Facades\Notification;

it('registers a customer and sends a verification code', function () {
    Notification::fake();

    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Miguel Sapalo',
        'email' => 'miguel@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.email', 'miguel@example.com')
        ->assertJsonPath('data.role', 'customer')
        ->assertJsonPath('data.email_verified', false);

    $user = User::query()->where('email', 'miguel@example.com')->firstOrFail();

    expect($user->customer)->not->toBeNull()
        ->and($user->customer?->status->value)->toBe('pending_verification');

    Notification::assertSentTo($user, EmailVerificationCodeNotification::class);

    $this->assertDatabaseHas('audit_logs', [
        'user_id' => $user->id,
        'action' => 'USER_REGISTERED',
    ]);
});

it('rejects registration with a duplicate email', function () {
    User::factory()->create(['email' => 'miguel@example.com']);

    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Outro Miguel',
        'email' => 'miguel@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertUnprocessable()
        ->assertJsonPath('error.code', 'validation_failed');
});

it('rejects registration with a weak password', function () {
    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Miguel',
        'email' => 'miguel@example.com',
        'password' => 'short',
        'password_confirmation' => 'short',
    ]);

    $response->assertUnprocessable()
        ->assertJsonPath('error.code', 'validation_failed');
});
