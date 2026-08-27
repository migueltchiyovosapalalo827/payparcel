<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;

it('revokes the current token on logout', function () {
    $user = User::factory()->create();
    $token = $user->createToken('api', ['role:customer'])->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/v1/auth/logout')
        ->assertOk();

    expect($user->tokens()->count())->toBe(0);

    $this->assertDatabaseHas('audit_logs', [
        'user_id' => $user->id,
        'action' => 'LOGGED_OUT',
    ]);
});

it('rejects logout without authentication', function () {
    $this->postJson('/api/v1/auth/logout')
        ->assertUnauthorized()
        ->assertJsonPath('error.code', 'unauthenticated');
});
