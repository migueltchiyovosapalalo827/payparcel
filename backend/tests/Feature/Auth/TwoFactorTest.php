<?php

declare(strict_types=1);

use App\Domain\Auth\Enums\UserRole;
use App\Domain\Auth\Models\User;
use App\Domain\Auth\Services\TotpService;
use Illuminate\Support\Facades\DB;

it('requires TOTP setup on the first admin login and issues a token after verification', function () {
    $admin = User::factory()->admin()->create(['email' => 'admin-2fa@example.com']);
    $totp = app(TotpService::class);

    $login = $this->postJson('/api/v1/auth/login', [
        'email' => 'admin-2fa@example.com',
        'password' => 'password',
    ]);

    $login->assertOk()
        ->assertJsonPath('data.two_factor_setup_required', true)
        ->assertJsonMissingPath('data.token');

    $uri = (string) $login->json('data.otpauth_uri');
    parse_str((string) parse_url($uri, PHP_URL_QUERY), $query);
    $secret = (string) ($query['secret'] ?? '');
    expect($secret)->not->toBe('');

    $code = $totp->at($secret, intdiv(time(), 30));

    $this->postJson('/api/v1/auth/two-factor', [
        'challenge_id' => $login->json('data.challenge_id'),
        'code' => $code,
    ])->assertOk()
        ->assertJsonStructure(['data' => ['token', 'user']])
        ->assertJsonPath('data.user.role', UserRole::Admin->value);

    $admin->refresh();
    expect($admin->two_factor_enabled)->toBeTrue();

    $stored = DB::table('users')->where('id', $admin->id)->value('two_factor_secret');
    expect($stored)->not->toBe($secret)
        ->and($stored)->not->toBeNull();
});

it('challenges an admin with 2FA already enabled without returning a token', function () {
    $totp = app(TotpService::class);
    $secret = $totp->generateSecret();

    User::factory()->admin()->create([
        'email' => 'admin-ready@example.com',
        'two_factor_enabled' => true,
        'two_factor_secret' => $secret,
    ]);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'admin-ready@example.com',
        'password' => 'password',
    ])->assertOk()
        ->assertJsonPath('data.two_factor_required', true)
        ->assertJsonPath('data.two_factor_setup_required', false)
        ->assertJsonMissingPath('data.token');
});

it('rejects an invalid TOTP code', function () {
    User::factory()->admin()->create(['email' => 'admin-bad@example.com']);

    $login = $this->postJson('/api/v1/auth/login', [
        'email' => 'admin-bad@example.com',
        'password' => 'password',
    ]);

    $this->postJson('/api/v1/auth/two-factor', [
        'challenge_id' => $login->json('data.challenge_id'),
        'code' => '000000',
    ])->assertUnauthorized()
        ->assertJsonPath('error.code', 'invalid_totp');
});

it('still logs in a customer without a 2FA challenge', function () {
    User::factory()->create(['email' => 'cliente@example.com']);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'cliente@example.com',
        'password' => 'password',
    ])->assertOk()
        ->assertJsonStructure(['data' => ['token', 'user']]);
});
