<?php

declare(strict_types=1);

use App\Domain\Merchants\Enums\MerchantUserRole;
use App\Domain\Merchants\Models\MerchantUser;

it('lets a merchant admin list and create users', function () {
    $admin = MerchantUser::factory()->admin()->create();

    $this->withToken(tokenFor($admin->user))
        ->getJson('/api/v1/merchant/users')
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $this->withToken(tokenFor($admin->user))
        ->postJson('/api/v1/merchant/users', [
            'name' => 'Novo operador',
            'email' => 'novo.operador@example.com',
            'password' => 'password12',
            'role' => MerchantUserRole::Operator->value,
        ])
        ->assertCreated()
        ->assertJsonPath('data.email', 'novo.operador@example.com')
        ->assertJsonPath('data.role', MerchantUserRole::Operator->value);
});

it('forbids an operator from managing merchant users', function () {
    $operator = MerchantUser::factory()->create();

    $this->withToken(tokenFor($operator->user))
        ->getJson('/api/v1/merchant/users')
        ->assertForbidden()
        ->assertJsonPath('error.code', 'forbidden');

    $this->withToken(tokenFor($operator->user))
        ->postJson('/api/v1/merchant/users', [
            'name' => 'Intruso',
            'email' => 'intruso@example.com',
            'password' => 'password12',
            'role' => MerchantUserRole::Operator->value,
        ])
        ->assertForbidden();
});

it('forbids a manager from managing merchant users', function () {
    $manager = MerchantUser::factory()->manager()->create();

    $this->withToken(tokenFor($manager->user))
        ->postJson('/api/v1/merchant/users', [
            'name' => 'Intruso',
            'email' => 'intruso-manager@example.com',
            'password' => 'password12',
            'role' => MerchantUserRole::Operator->value,
        ])
        ->assertForbidden();
});
