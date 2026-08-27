<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;
use App\Domain\Customers\Enums\CustomerStatus;
use App\Domain\Customers\Models\Customer;
use App\Domain\Merchants\Enums\MerchantStatus;
use App\Domain\Merchants\Models\MerchantUser;

it('covers the role × endpoint authorization matrix', function (string $actor, string $method, string $uri, int $status) {
    $token = tokenFor(match ($actor) {
        'customer' => Customer::factory()->create()->user,
        'operator' => MerchantUser::factory()->create()->user,
        'manager' => MerchantUser::factory()->manager()->create()->user,
        'merchant_admin' => MerchantUser::factory()->admin()->create()->user,
        default => User::factory()->admin()->create(),
    });

    $this->withToken($token)
        ->json($method, $uri)
        ->assertStatus($status);
})->with([
    'customer cannot read merchant dashboard' => ['customer', 'GET', '/api/v1/merchant/dashboard', 403],
    'customer cannot read admin dashboard' => ['customer', 'GET', '/api/v1/admin/dashboard', 403],
    'operator can read merchant dashboard' => ['operator', 'GET', '/api/v1/merchant/dashboard', 200],
    'operator cannot manage users' => ['operator', 'GET', '/api/v1/merchant/users', 403],
    'operator cannot read admin dashboard' => ['operator', 'GET', '/api/v1/admin/dashboard', 403],
    'manager can read sales report params missing' => ['manager', 'GET', '/api/v1/merchant/reports/sales', 422],
    'manager cannot manage users' => ['manager', 'GET', '/api/v1/merchant/users', 403],
    'manager cannot read admin' => ['manager', 'GET', '/api/v1/admin/customers', 403],
    'merchant admin can list users' => ['merchant_admin', 'GET', '/api/v1/merchant/users', 200],
    'merchant admin cannot read admin' => ['merchant_admin', 'GET', '/api/v1/admin/webhooks', 403],
    'admin can read dashboard' => ['admin', 'GET', '/api/v1/admin/dashboard', 200],
    'admin can list customers' => ['admin', 'GET', '/api/v1/admin/customers', 200],
    'admin can list merchants' => ['admin', 'GET', '/api/v1/admin/merchants', 200],
    'admin can list payments' => ['admin', 'GET', '/api/v1/admin/payments', 200],
    'admin can list webhooks' => ['admin', 'GET', '/api/v1/admin/webhooks', 200],
    'admin can list audit logs' => ['admin', 'GET', '/api/v1/admin/audit-logs', 200],
    'admin can list risk assessments' => ['admin', 'GET', '/api/v1/admin/risk-assessments', 200],
    'customer cannot list risk assessments' => ['customer', 'GET', '/api/v1/admin/risk-assessments', 403],
    'customer assistant without question is 422' => ['customer', 'POST', '/api/v1/customer/assistant', 422],
    'admin cannot use customer assistant' => ['admin', 'POST', '/api/v1/customer/assistant', 403],
    'admin cannot use merchant products' => ['admin', 'GET', '/api/v1/merchant/products', 403],
]);

it('lets an admin suspend a customer', function () {
    $customer = Customer::factory()->create();
    $admin = User::factory()->admin()->create();

    $this->withToken(tokenFor($admin))
        ->putJson("/api/v1/admin/customers/{$customer->uuid}", [
            'status' => CustomerStatus::Suspended->value,
        ])
        ->assertOk()
        ->assertJsonPath('data.status', CustomerStatus::Suspended->value);

    expect($customer->refresh()->status)->toBe(CustomerStatus::Suspended)
        ->and($customer->user?->refresh()->status->value)->toBe('suspended');
});

it('lets an admin create a merchant', function () {
    $admin = User::factory()->admin()->create();

    $this->withToken(tokenFor($admin))
        ->postJson('/api/v1/admin/merchants', [
            'name' => 'Nova Loja',
            'legal_name' => 'Nova Loja, Lda.',
            'email' => 'loja@example.com',
            'tax_number' => '510000001',
            'admin_name' => 'Gestor Loja',
            'admin_email' => 'gestor.loja@example.com',
            'admin_password' => 'password12',
        ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Nova Loja')
        ->assertJsonPath('data.status', MerchantStatus::Active->value);
});
