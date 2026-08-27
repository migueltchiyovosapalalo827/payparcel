<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;

it('returns the authenticated user', function () {
    $user = User::factory()->create(['email' => 'miguel@example.com']);
    $token = $user->createToken('api', ['role:customer'])->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/auth/me')
        ->assertOk()
        ->assertJsonPath('data.email', 'miguel@example.com')
        ->assertJsonPath('data.uuid', $user->uuid);
});

it('rejects unauthenticated requests', function () {
    $this->getJson('/api/v1/auth/me')
        ->assertUnauthorized()
        ->assertJsonPath('error.code', 'unauthenticated');
});
