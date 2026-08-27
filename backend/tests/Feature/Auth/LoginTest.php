<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;

it('logs in a verified user and returns a token', function () {
    $user = User::factory()->create(['email' => 'miguel@example.com']);

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'miguel@example.com',
        'password' => 'password',
    ]);

    $response->assertOk()
        ->assertJsonStructure(['data' => ['token', 'user']])
        ->assertJsonPath('data.user.email', 'miguel@example.com');

    $this->assertDatabaseHas('audit_logs', [
        'user_id' => $user->id,
        'action' => 'LOGIN_SUCCEEDED',
    ]);
});

it('rejects invalid credentials with a generic error and records the failure', function () {
    $user = User::factory()->create(['email' => 'miguel@example.com']);

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'miguel@example.com',
        'password' => 'wrong-password',
    ]);

    $response->assertUnauthorized()
        ->assertJsonPath('error.code', 'invalid_credentials');

    $this->assertDatabaseHas('audit_logs', [
        'user_id' => $user->id,
        'action' => 'LOGIN_FAILED',
    ]);
});

it('rejects login when the email is not verified', function () {
    User::factory()->unverified()->create(['email' => 'miguel@example.com']);

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'miguel@example.com',
        'password' => 'password',
    ]);

    $response->assertForbidden()
        ->assertJsonPath('error.code', 'email_not_verified');
});

it('rejects login for a suspended account', function () {
    User::factory()->suspended()->create(['email' => 'miguel@example.com']);

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'miguel@example.com',
        'password' => 'password',
    ]);

    $response->assertForbidden()
        ->assertJsonPath('error.code', 'account_not_active');
});

it('rate limits the 6th login attempt within a minute', function () {
    User::factory()->create(['email' => 'miguel@example.com']);

    foreach (range(1, 5) as $attempt) {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'miguel@example.com',
            'password' => 'wrong-password',
        ])->assertUnauthorized();
    }

    $this->postJson('/api/v1/auth/login', [
        'email' => 'miguel@example.com',
        'password' => 'wrong-password',
    ])->assertTooManyRequests()
        ->assertJsonPath('error.code', 'too_many_requests');
});
