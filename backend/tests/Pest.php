<?php

declare(strict_types=1);

use App\Domain\Auth\Models\User;
use App\Domain\Customers\Models\Customer;
use App\Domain\Installments\Actions\CreateInstallmentPlan;
use App\Domain\Orders\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/**
 * Cria um token Sanctum com a ability do papel do utilizador.
 * Esquece o guard anterior para poder mudar de papel no mesmo teste HTTP.
 */
function tokenFor(User $user): string
{
    app('auth')->forgetGuards();

    return $user->createToken('api', [$user->role->tokenAbility()])->plainTextToken;
}

function approvedOrderWithPlan(Customer $customer, int $total = 40000): Order
{
    $order = Order::factory()->approved()->for($customer, 'customer')->create([
        'subtotal' => $total,
        'discount' => 0,
        'total' => $total,
    ]);

    app(CreateInstallmentPlan::class)->handle($order, 4);

    return $order->load('installmentPlan.installments');
}

/**
 * Envia um webhook com o payload exacto que foi assinado (não re-encoda JSON).
 */
function postSignedWebhook(string $payload, string $signature): TestResponse
{
    return test()->call(
        'POST',
        '/api/v1/webhooks/payment-provider',
        [],
        [],
        [],
        [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_PROVIDER_SIGNATURE' => $signature,
        ],
        $payload,
    );
}
